<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ReservationController extends Controller
{
    public function index()
    {
        $reservations = Reservation::query()->with(['guest', 'items', 'payments'])->latest()->paginate(20);

        return view('admin.reservations.index', compact('reservations'));
    }

    public function update(Request $request, Reservation $reservation): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:confirmed,checked_in,completed,cancelled'],
        ]);

        DB::transaction(function () use ($data, $reservation): void {
            $reservation = Reservation::query()->lockForUpdate()->findOrFail($reservation->id);
            $allowedTransitions = [
                'pending' => ['confirmed', 'cancelled'],
                'confirmed' => ['checked_in', 'completed', 'cancelled'],
                'checked_in' => ['completed'],
                'completed' => [],
                'cancelled' => [],
            ];

            if (! in_array($data['status'], $allowedTransitions[$reservation->status] ?? [], true)) {
                throw ValidationException::withMessages([
                    'status' => 'Perubahan status reservasi tersebut tidak diizinkan.',
                ]);
            }

            if (in_array($data['status'], ['confirmed', 'completed'], true)
                && ! $reservation->payments()->where('status', 'paid')->exists()) {
                throw ValidationException::withMessages([
                    'status' => 'Verifikasi pembayaran sebelum mengonfirmasi atau menyelesaikan reservasi.',
                ]);
            }

            $reservation->update(['status' => $data['status']]);
        });

        return to_route('admin.reservations.index')->with('status', 'Status reservasi diperbarui.');
    }
}
