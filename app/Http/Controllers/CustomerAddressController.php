<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CustomerAddressController extends Controller
{
    private const MAX_ADDRESSES = 6;

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->addressRules());
        $user = $request->user();

        DB::transaction(function () use ($data, $request, $user): void {
            User::query()->whereKey($user->id)->lockForUpdate()->firstOrFail();
            $addressCount = DB::table('customer_addresses')->where('user_id', $user->id)->count();
            if ($addressCount >= self::MAX_ADDRESSES) {
                throw ValidationException::withMessages(['address_limit' => 'You can save up to 6 addresses.']);
            }

            $isPrimary = $request->boolean('is_primary') || $addressCount === 0;
            if ($isPrimary) {
                DB::table('customer_addresses')->where('user_id', $user->id)->update(['is_primary' => false]);
            }

            DB::table('customer_addresses')->insert([...$data, 'user_id' => $user->id, 'is_primary' => $isPrimary, 'created_at' => now(), 'updated_at' => now()]);
        });

        return $this->addressesRedirect()->with('success', 'Address saved.');
    }

    public function update(Request $request, int $address): RedirectResponse
    {
        $data = $request->validate($this->addressRules());
        $user = $request->user();

        DB::transaction(function () use ($address, $data, $request, $user): void {
            User::query()->whereKey($user->id)->lockForUpdate()->firstOrFail();
            $savedAddress = DB::table('customer_addresses')->where('user_id', $user->id)->where('id', $address)->lockForUpdate()->first();
            abort_if($savedAddress === null, 404);
            $isPrimary = $request->boolean('is_primary') || (bool) $savedAddress->is_primary;
            if ($isPrimary) {
                DB::table('customer_addresses')->where('user_id', $user->id)->update(['is_primary' => false]);
            }

            DB::table('customer_addresses')->where('id', $address)->update([...$data, 'is_primary' => $isPrimary, 'updated_at' => now()]);
        });

        return $this->addressesRedirect()->with('success', 'Address updated.');
    }

    public function destroy(Request $request, int $address): RedirectResponse
    {
        $user = $request->user();

        DB::transaction(function () use ($address, $user): void {
            User::query()->whereKey($user->id)->lockForUpdate()->firstOrFail();
            $savedAddress = DB::table('customer_addresses')->where('user_id', $user->id)->where('id', $address)->lockForUpdate()->first();
            abort_if($savedAddress === null, 404);
            DB::table('customer_addresses')->where('id', $address)->delete();

            if ($savedAddress->is_primary) {
                $nextPrimaryId = DB::table('customer_addresses')->where('user_id', $user->id)->orderBy('id')->value('id');
                if ($nextPrimaryId !== null) {
                    DB::table('customer_addresses')->where('id', $nextPrimaryId)->update(['is_primary' => true, 'updated_at' => now()]);
                }
            }
        });

        return $this->addressesRedirect()->with('success', 'Address deleted.');
    }

    public function makePrimary(Request $request, int $address): RedirectResponse
    {
        $user = $request->user();

        DB::transaction(function () use ($address, $user): void {
            User::query()->whereKey($user->id)->lockForUpdate()->firstOrFail();
            $exists = DB::table('customer_addresses')->where('user_id', $user->id)->where('id', $address)->exists();
            abort_unless($exists, 404);
            DB::table('customer_addresses')->where('user_id', $user->id)->update(['is_primary' => false]);
            DB::table('customer_addresses')->where('id', $address)->update(['is_primary' => true, 'updated_at' => now()]);
        });

        return $this->addressesRedirect()->with('success', 'Primary address updated.');
    }

    /** @return array<string, array<int, string>> */
    private function addressRules(): array
    {
        return [
            'label' => ['required', 'string', 'max:80'],
            'phone' => ['required', 'string', 'min:7', 'max:32'],
            'line1' => ['required', 'string', 'max:255'],
            'line2' => ['nullable', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:120'],
            'state' => ['required', 'string', 'max:120'],
            'postal_code' => ['required', 'string', 'max:20'],
            'is_primary' => ['nullable', 'boolean'],
        ];
    }

    private function addressesRedirect(): RedirectResponse
    {
        return redirect()->route('customer.account', ['tab' => 'addresses']);
    }
}
