<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index()
    {
        $payments = Payment::query()->with(['reservation.guest', 'reservation.items'])->latest()->paginate(20);

        return view('admin.payments.index', compact('payments'));
    }

    public function update(Request $request, Payment $payment)
    {
        if ($payment->isGatewayManaged()) {
            return to_route('admin.payments.index')
                ->withErrors(['status' => 'Pembayaran ini dikelola otomatis oleh Midtrans dan tidak dapat diubah manual.']);
        }

        $data = $request->validate([
            'status' => ['required', 'in:paid,rejected'],
            'reference' => ['nullable', 'string', 'max:150'],
        ]);

        $payment->update([
            'status' => $data['status'],
            'reference' => $data['reference'] ?? $payment->reference,
            'verified_at' => $data['status'] === 'paid' ? now() : null,
        ]);

        return to_route('admin.payments.index')->with('status', 'Status pembayaran diperbarui.');
    }
}
