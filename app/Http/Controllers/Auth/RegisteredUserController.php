<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\ClaimGuestOrders;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(Request $request, ClaimGuestOrders $claimGuestOrders): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', 'string', 'min:8'],
        ]);

        $user = User::query()->create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'role' => User::ROLE_GUEST,
        ]);

        event(new Registered($user));
        Auth::login($user);
        $claimGuestOrders->claim(
            $user,
            $request->session()->get('reservation_history', []),
            $request->session()->get('cafe_order_history', []),
        );
        $request->session()->regenerate();

        return to_route('home')->with('status', 'Akun berhasil dibuat. Selamat datang!');
    }
}
