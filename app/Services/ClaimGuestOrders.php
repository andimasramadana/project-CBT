<?php

namespace App\Services;

use App\Models\CafeOrder;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ClaimGuestOrders
{
    /**
     * Attach guest checkout records from the current browser session and matching email to an account.
     *
     * @param  array<int, int|string>  $reservationIds
     * @param  array<int, int|string>  $cafeOrderIds
     */
    public function claim(User $user, array $reservationIds, array $cafeOrderIds): void
    {
        if ($user->role !== User::ROLE_GUEST) {
            return;
        }

        $reservationIds = collect($reservationIds)->map(fn ($id): int => (int) $id)->unique()->all();
        $cafeOrderIds = collect($cafeOrderIds)->map(fn ($id): int => (int) $id)->unique()->all();

        DB::transaction(function () use ($user, $reservationIds, $cafeOrderIds): void {
            Reservation::query()
                ->whereNull('user_id')
                ->where(function (Builder $query) use ($user, $reservationIds): void {
                    $query->whereHas('guest', fn (Builder $guestQuery) => $guestQuery
                        ->whereRaw('LOWER(email) = ?', [Str::lower($user->email)]));

                    if ($reservationIds !== []) {
                        $query->orWhereIn('id', $reservationIds);
                    }
                })
                ->update(['user_id' => $user->getKey()]);

            if ($cafeOrderIds !== []) {
                CafeOrder::query()
                    ->whereNull('user_id')
                    ->whereIn('id', $cafeOrderIds)
                    ->update(['user_id' => $user->getKey()]);
            }
        });
    }
}
