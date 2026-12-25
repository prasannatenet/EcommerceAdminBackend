<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ReturnRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ReturnRequestController extends Controller
{
    public function update(Request $request, ReturnRequest $returnRequest): RedirectResponse
    {
        $data = $request->validate(['status' => ['required', Rule::in(['approved', 'rejected'])]]);
        if ($returnRequest->status !== 'requested') {
            throw ValidationException::withMessages(['status' => 'This return request has already been reviewed.']);
        }
        $returnRequest->update(['status' => $data['status']]);

        return redirect()->route('admin.orders.show', $returnRequest->order_id)->with('success', 'Return request updated.');
    }
}
