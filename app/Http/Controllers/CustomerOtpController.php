<?php

namespace App\Http\Controllers;

use App\Models\CartSession;
use App\Models\CustomerEvent;
use App\Models\User;
use App\Services\CustomerEmailOtpSender;
use App\Services\MergeCustomerGuestShopping;
use App\Services\WhatsAppOtpSender;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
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

        return $this->issue($request, 'whatsapp', $phone, null, $countryCode, $data['name'] ?? null, $sender);
    }

    public function requestEmail(Request $request, CustomerEmailOtpSender $sender): JsonResponse
    {
        $request->merge(['email' => Str::lower(trim((string) $request->input('email')))]);
        $data = $request->validate([
            'email' => ['required', 'email', 'max:255'],
            'name' => ['nullable', 'string', 'max:255'],
        ]);

        return $this->issue($request, 'email', null, $data['email'], null, $data['name'] ?? null, $sender);
    }

    public function resend(Request $request, WhatsAppOtpSender $whatsAppSender, CustomerEmailOtpSender $emailSender): JsonResponse
    {
        $data = $request->validate(['challenge_token' => ['required', 'string', 'size:64']]);
        $challenge = DB::table('customer_otp_challenges')->where('token_hash', hash('sha256', $data['challenge_token']))->whereNull('consumed_at')->where('expires_at', '>', now())->first();
        if (! $challenge) {
            return response()->json(['message' => 'Challenge expired. Request a new code.'], 422);
        }

        if (($challenge->channel ?? 'whatsapp') === 'email' && filled($challenge->email)) {
            return $this->issue($request, 'email', null, $challenge->email, null, $challenge->name, $emailSender);
        }

        return $this->issue($request, 'whatsapp', $challenge->phone, null, $challenge->country_code, $challenge->name, $whatsAppSender);
    }

    private function issue(Request $request, string $channel, ?string $phone, ?string $email, ?string $countryCode, ?string $name, WhatsAppOtpSender|CustomerEmailOtpSender $sender): JsonResponse
    {
        $identityColumn = $channel === 'email' ? 'email' : 'phone';
        $identity = $email ?? $phone;
        if (DB::table('customer_otp_challenges')->where('channel', $channel)->where($identityColumn, $identity)->where('created_at', '>', now()->subMinutes(10))->count() >= 3) {
            return response()->json(['message' => 'Code request limit reached. Try again later.'], 429);
        }
        $last = DB::table('customer_otp_challenges')->where('channel', $channel)->where($identityColumn, $identity)->orderByDesc('id')->first();
        if ($last && $last->created_at >= now()->subSeconds(60)) {
            return response()->json(['message' => 'Wait 60 seconds before requesting another code.'], 429);
        }

        $code = (string) random_int(100000, 999999);
        try {
            if ($channel === 'email' && $sender instanceof CustomerEmailOtpSender) {
                $sender->send((string) $email, $code);
            } elseif ($channel === 'whatsapp' && $sender instanceof WhatsAppOtpSender) {
                $sender->send((string) $phone, $code);
            }
        } catch (Throwable $exception) {
            Log::warning('Customer OTP delivery failed.', [
                'channel' => $channel,
                'reason' => $exception->getMessage(),
            ]);

            return response()->json(['message' => $channel === 'email' ? 'Could not send the email code. Check the email settings and try again.' : 'Could not send the WhatsApp code. Check the integration and try again.'], 502);
        }

        $token = bin2hex(random_bytes(32));
        DB::table('customer_otp_challenges')->where('channel', $channel)->where($identityColumn, $identity)->whereNull('consumed_at')->update(['consumed_at' => now()]);
        DB::table('customer_otp_challenges')->insert([
            'channel' => $channel, 'phone' => $phone, 'email' => $email, 'country_code' => $countryCode,
            'name' => $name, 'token_hash' => hash('sha256', $token), 'code_hash' => Hash::make($code),
            'attempts' => 0, 'expires_at' => now()->addMinutes(5), 'created_at' => now(), 'updated_at' => now(),
        ]);

        $maskedDestination = $channel === 'email'
            ? preg_replace('/(^.).*(@.*$)/', '$1***$2', (string) $email)
            : substr((string) $phone, 0, 3).str_repeat('*', max(0, strlen((string) $phone) - 7)).substr((string) $phone, -4);

        return response()->json(['masked_destination' => $maskedDestination, 'channel' => $channel, 'challenge_token' => $token]);
    }

    public function verify(Request $request, MergeCustomerGuestShopping $mergeShopping): JsonResponse
    {
        $data = $request->validate(['challenge_token' => ['required', 'string', 'size:64'], 'code' => ['required', 'digits:6'], 'remember' => ['sometimes', 'boolean']]);
        $challenge = DB::table('customer_otp_challenges')->where('token_hash', hash('sha256', $data['challenge_token']))->whereNull('consumed_at')->where('expires_at', '>', now())->first();
        if (! $challenge) {
            return response()->json(['message' => 'Challenge expired or already used.'], 422);
        }
        if ($challenge->attempts >= 5 || ! Hash::check($data['code'], $challenge->code_hash)) {
            DB::table('customer_otp_challenges')->where('id', $challenge->id)->update(['attempts' => $challenge->attempts + 1, 'consumed_at' => $challenge->attempts >= 4 ? now() : null]);

            return response()->json(['message' => 'Invalid code.'], 422);
        }

        DB::table('customer_otp_challenges')->where('id', $challenge->id)->update(['consumed_at' => now()]);
        $isEmailChallenge = ($challenge->channel ?? 'whatsapp') === 'email';
        $user = $isEmailChallenge
            ? User::query()->where('email', $challenge->email)->first()
            : User::query()->where('phone', $challenge->phone)->first()
                ?? User::query()->where('phone', ltrim((string) $challenge->phone, '+'))->first();
        if ($user && (! $user->is_active || $user->customer_role !== 'Customer')) {
            return response()->json(['message' => 'This account cannot use customer login.'], 403);
        }
        $isNewCustomer = ! $user;
        if (! $user) {
            $user = User::create([
                'name' => $challenge->name ?: ($isEmailChallenge ? Str::before((string) $challenge->email, '@') : 'Customer'),
                'email' => $isEmailChallenge ? $challenge->email : 'customer-'.Str::uuid().'@placeholder.invalid',
                'email_verified_at' => $isEmailChallenge ? now() : null,
                'phone' => $isEmailChallenge ? null : $challenge->phone,
                'country_code' => $isEmailChallenge ? null : $challenge->country_code,
                'password' => Str::random(48), 'phone_verified_at' => $isEmailChallenge ? null : now(),
                'customer_role' => 'Customer', 'registration_source' => $isEmailChallenge ? 'email' : 'whatsapp', 'is_active' => true,
            ]);
        } else {
            $user->update($isEmailChallenge
                ? ['email_verified_at' => now()]
                : ['phone_verified_at' => now(), 'country_code' => $challenge->country_code ?: $user->country_code]);
        }
        if ($isNewCustomer) {
            event(new Registered($user));
        }
        $guestSessionId = $request->session()->getId();
        $guard = Auth::guard('web');
        $guard->setRememberDuration(60 * 24 * 30);
        $guard->login($user, $request->boolean('remember'));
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
            'profile_complete' => $user->hasCompleteCustomerProfile(),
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
