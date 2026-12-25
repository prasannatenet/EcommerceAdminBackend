<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DeliveryPartner;
use App\Support\AdminPagination;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DeliveryPartnerController extends Controller
{
    public function index(): View
    {
        return view('admin.delivery-partners.index', ['partners' => DeliveryPartner::query()->orderBy('name')->paginate(AdminPagination::perPage(15))]);
    }

    public function create(): View
    {
        return view('admin.delivery-partners.form', ['partner' => new DeliveryPartner]);
    }

    public function edit(DeliveryPartner $deliveryPartner): View
    {
        return view('admin.delivery-partners.form', ['partner' => $deliveryPartner]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);
        DB::transaction(function () use ($data): void {
            if ($data['is_default']) {
                DeliveryPartner::query()->update(['is_default' => false]);
            }
            DeliveryPartner::query()->create($data);
        });

        return redirect()->route('admin.delivery-partners.index')->with('success', 'Delivery partner added.');
    }

    public function update(Request $request, DeliveryPartner $deliveryPartner): RedirectResponse
    {
        $data = $this->validatedData($request, $deliveryPartner);
        DB::transaction(function () use ($deliveryPartner, $data): void {
            if ($data['is_default']) {
                DeliveryPartner::query()->where('id', '!=', $deliveryPartner->id)->update(['is_default' => false]);
            }
            $deliveryPartner->update($data);
        });

        return redirect()->route('admin.delivery-partners.index')->with('success', 'Delivery partner updated.');
    }

    /** @return array<string, mixed> */
    private function validatedData(Request $request, ?DeliveryPartner $partner = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:255', 'regex:/^[A-Za-z0-9_-]+$/', Rule::unique('delivery_partners', 'code')->ignore($partner)],
            'contact_email' => ['nullable', 'email', 'max:255'],
            'contact_phone' => ['nullable', 'string', 'max:30'],
            'tracking_url_template' => ['nullable', 'url', 'max:255'],
            'is_active' => ['required', 'boolean'],
            'is_default' => ['required', 'boolean'],
        ]);
        $data['driver'] = 'manual';

        return $data;
    }
}
