<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\ClaimGuestOrders;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(Request $request, ClaimGuestOrders $claimGuestOrders): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withErrors(['email' => 'Email atau kata sandi tidak cocok.'])
                ->onlyInput('email');
        }

        $claimGuestOrders->claim(
            User::query()->findOrFail(Auth::id()),
            $request->session()->get('reservation_history', []),
            $request->session()->get('cafe_order_history', []),
        );

        $request->session()->regenerate();

        return match ($request->user()->role) {
            User::ROLE_ADMIN => to_route('admin.dashboard'),
            User::ROLE_CAFE_STAFF => to_route('cafe-manager.menu-items.index'),
            default => to_route('home'),
        };
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return to_route('home');
    }
}
