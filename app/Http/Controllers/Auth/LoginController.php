<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\LoginHistory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function show(): View
    {
        return view('auth.login');
    }

    public function store(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email'    => ['required','email'],
            'password' => ['required','string'],
        ]);

        if (Auth::attempt(array_merge($credentials, ['status' => 'active']), $request->boolean('remember'))) {
            $request->session()->regenerate();

            LoginHistory::create([
                'user_id'    => Auth::id(),
                'login_at'   => now(),
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'status'     => 'success',
            ]);

            return redirect()->intended(route('admin.dashboard'));
        }

        LoginHistory::create([
            'user_id'    => optional(\App\Models\User::where('email', $credentials['email'])->first())->id ?? 0,
            'login_at'   => now(),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'status'     => 'failed',
        ])->id ?? null;

        return back()->withErrors([
            'email' => __('admin.invalid_credentials'),
        ])->onlyInput('email');
    }

    public function destroy(Request $request): RedirectResponse
    {
        if ($user = Auth::user()) {
            LoginHistory::where('user_id', $user->id)
                ->whereNull('logout_at')
                ->latest('id')
                ->limit(1)
                ->update(['logout_at' => now()]);
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
