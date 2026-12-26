<?php

namespace App\Http\Controllers;

use App\Models\CartSession;
use App\Models\CustomerEvent;
use App\Models\User;
use App\Services\MergeCustomerGuestShopping;
use App\Services\WhatsAppOtpSender;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Throwable;

class CustomerOtpController extends Controller
{
    public function csrfToken(): JsonResponse
    {
        return response()->json(['csrf_token' => csrf_token()]);
    }

    public function request(Request $request, WhatsAppOtpSender $sender): JsonResponse
    {
        $countryCodeInput = $request->input('country_code');
        $phoneInput = $request->input('phone');
        $request->merge([
            'country_code' => is_string($countryCodeInput) ? preg_replace('/[\s\-()]+/', '', $countryCodeInput) : $countryCodeInput,
            'phone' => is_string($phoneInput) ? preg_replace('/[\s\-()]+/', '', $phoneInput) : $phoneInput,
        ]);
        $data = $request->validate([
            'country_code' => ['required', 'string', 'regex:/^\+?[1-9][0-9]{0,3}$/'],
            'phone' => ['required', 'string', 'regex:/^[0-9]{6,14}$/'],
            'name' => ['nullable', 'string', 'max:255'],
        ]);
        $countryCode = '+'.ltrim($data['country_code'], '+');
        $phone = $countryCode.$data['phone'];
        if (strlen($phone) > 16) {
            return response()->json(['message' => 'Invalid phone number.'], 422);
        }

        return $this->issue($request, $phone, $countryCode, $data['name'] ?? null, $sender);
    }

    public function resend(Request $request, WhatsAppOtpSender $sender): JsonResponse
    {
        $data = $request->validate(['challenge_token' => ['required', 'string', 'size:64']]);
        $challenge = DB::table('customer_otp_challenges')->where('token_hash', hash('sha256', $data['challenge_token']))->whereNull('consumed_at')->where('expires_at', '>', now())->first();
        if (! $challenge) {
            return response()->json(['message' => 'Challenge expired. Request a new code.'], 422);
        }

        return $this->issue($request, $challenge->phone, $challenge->country_code, $challenge->name, $sender);
    }

    private function issue(Request $request, string $phone, ?string $countryCode, ?string $name, WhatsAppOtpSender $sender): JsonResponse
    {
        if (DB::table('customer_otp_challenges')->where('phone', $phone)->where('created_at', '>', now()->subMinutes(10))->count() >= 3) {
            return response()->json(['message' => 'Code request limit reached. Try again later.'], 429);
        }
        $last = DB::table('customer_otp_challenges')->where('phone', $phone)->orderByDesc('id')->first();
        if ($last && $last->created_at >= now()->subSeconds(60)) {
            return response()->json(['message' => 'Wait 60 seconds before requesting another code.'], 429);
        }

        $code = (string) random_int(100000, 999999);
        try {
            $sender->send($phone, $code);
        } catch (Throwable $exception) {
            report($exception);

            return response()->json(['message' => 'Could not send the WhatsApp code. Check the integration and try again.'], 502);
        }

        $token = bin2hex(random_bytes(32));
        DB::table('customer_otp_challenges')->where('phone', $phone)->whereNull('consumed_at')->update(['consumed_at' => now()]);
        DB::table('customer_otp_challenges')->insert([
            'phone' => $phone, 'country_code' => $countryCode,
            'name' => $name, 'token_hash' => hash('sha256', $token), 'code_hash' => Hash::make($code),
            'attempts' => 0, 'expires_at' => now()->addMinutes(5), 'created_at' => now(), 'updated_at' => now(),
        ]);

        return response()->json(['masked_number' => substr($phone, 0, 3).str_repeat('*', max(0, strlen($phone) - 7)).substr($phone, -4), 'challenge_token' => $token]);
    }

    public function verify(Request $request, MergeCustomerGuestShopping $mergeShopping): JsonResponse
    {
        $data = $request->validate(['challenge_token' => ['required', 'string', 'size:64'], 'code' => ['required', 'digits:6']]);
        $challenge = DB::table('customer_otp_challenges')->where('token_hash', hash('sha256', $data['challenge_token']))->whereNull('consumed_at')->where('expires_at', '>', now())->first();
        if (! $challenge) {
            return response()->json(['message' => 'Challenge expired or already used.'], 422);
        }
        if ($challenge->attempts >= 5 || ! Hash::check($data['code'], $challenge->code_hash)) {
            DB::table('customer_otp_challenges')->where('id', $challenge->id)->update(['attempts' => $challenge->attempts + 1, 'consumed_at' => $challenge->attempts >= 4 ? now() : null]);

            return response()->json(['message' => 'Invalid code.'], 422);
        }

        DB::table('customer_otp_challenges')->where('id', $challenge->id)->update(['consumed_at' => now()]);
        $user = User::query()->where('phone', $challenge->phone)->first()
            ?? User::query()->where('phone', ltrim($challenge->phone, '+'))->first();
        if ($user && (! $user->is_active || $user->customer_role !== 'Customer')) {
            return response()->json(['message' => 'This account cannot use customer login.'], 403);
        }
        $isNewCustomer = ! $user;
        if (! $user) {
            $user = User::create([
                'name' => $challenge->name ?: 'Customer', 'email' => 'customer-'.Str::uuid().'@placeholder.invalid',
                'phone' => $challenge->phone, 'country_code' => $challenge->country_code, 'password' => Str::random(48), 'phone_verified_at' => now(),
                'customer_role' => 'Customer', 'registration_source' => 'whatsapp', 'is_active' => true,
            ]);
        } else {
            $user->update(['phone_verified_at' => now(), 'country_code' => $challenge->country_code ?: $user->country_code]);
        }
        if ($isNewCustomer) {
            event(new Registered($user));
        }
        $guestSessionId = $request->session()->getId();
        Auth::guard('web')->login($user);
        $request->session()->regenerate();
        $user->update(['last_login_at' => now()]);
        CartSession::query()->where('session_id', $guestSessionId)->whereNull('user_id')->update(['user_id' => $user->id]);
        $mergeShopping->handle($request, $user);
        CustomerEvent::record($request, $user, 'login', ['registration' => $isNewCustomer]);

        return response()->json(['customer' => $this->customerDetails($user), 'redirect' => route('customer.account'), 'csrf_token' => csrf_token()]);
    }

    public function me(Request $request): JsonResponse
    {
        return response()->json(['customer' => $this->customerDetails($request->user('web'))]);
    }

    public function updateMe(Request $request): JsonResponse
    {
        $user = $request->user('web');
        $data = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'email' => ['sometimes', 'required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'country' => ['sometimes', 'nullable', 'string', 'max:100'],
            'phone' => ['sometimes', Rule::in([$user->phone])],
            'country_code' => ['sometimes', Rule::in([$user->country_code])],
        ]);
        unset($data['phone'], $data['country_code']);
        $user->update($data);

        return $this->me($request);
    }

    public function account(Request $request): JsonResponse
    {
        $user = $request->user('web');

        return response()->json(['customer' => $this->customerDetails($user), 'bookings' => DB::table('orders')->where('user_id', $user->id)->latest()->get()]);
    }

    /** @return array<string, mixed> */
    private function customerDetails(User $user): array
    {
        $name = $user->registration_source === 'whatsapp' && $user->name === 'Customer' ? null : $user->name;
        $email = Str::endsWith($user->email, '@placeholder.invalid') ? null : $user->email;

        return [
            'id' => $user->id,
            'name' => $name,
            'email' => $email,
            'phone' => $user->phone,
            'country' => $user->country,
            'country_code' => $user->country_code,
            'phone_verified_at' => $user->phone_verified_at,
            'profile_complete' => filled($name) && filled($email) && filled($user->country) && filled($user->phone) && filled($user->country_code),
        ];
    }

    public function logout(Request $request): JsonResponse
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return response()->json(['message' => 'Signed out.']);
    }
}
