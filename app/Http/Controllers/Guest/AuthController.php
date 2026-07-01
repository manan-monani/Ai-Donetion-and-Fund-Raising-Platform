<?php

namespace App\Http\Controllers\Guest;

use App\Enums\UserType;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Inertia\Inertia;

class AuthController extends Controller
{
    public function __construct(protected \App\Services\UserService $userService) {}

    public function showLogin()
    {
        return Inertia::render('Guest/Pages/Login', [
            'defaultTab' => 'login',
        ]);
    }

    public function storeLogin(\App\Http\Requests\Auth\LoginRequest $request)
    {
        if (Auth::attempt($request->only('email', 'password'), $request->boolean('remember'))) {
            $request->session()->regenerate();

            /** @var \App\Models\User $user */
            $user = Auth::user();
            if ($user->isAdmin() || $user->isSuperAdmin()) {
                Auth::logout();

                return redirect()->back()->with('error', __('Admins must login via the Admin Portal.'));
            }

            // If a donor tries to access an admin page and then logs in,
            // intended() would take them to the admin page resulting in 403.
            // We clear it if they are a donor and the intended URL is an admin URL.
            $intended = session()->get('url.intended');
            if ($user->isDonor() && $intended && Str::contains($intended, '/admin')) {
                session()->forget('url.intended');
            }

            return redirect()->intended(route('donor.dashboard'));
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ]);
    }

    public function showRegister()
    {
        return Inertia::render('Guest/Pages/Login', [
            'defaultTab' => 'register',
        ]);
    }

    public function storeRegister(\App\Http\Requests\Auth\RegisterRequest $request)
    {
        $validated = $request->validated();

        $validated['type'] = UserType::DONOR;

        $user = $this->userService->create($validated);

        Auth::login($user);

        return redirect(route('donor.dashboard'));
    }

    public function destroy(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
