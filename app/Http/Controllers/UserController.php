<?php

namespace App\Http\Controllers;

use App\Enums\AnalyticKey;
use App\Http\Requests\LoginUserRequest;
use App\Http\Requests\RegisterUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\User;
use App\Services\AnalyticRecorder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class UserController extends Controller
{
    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(RegisterUserRequest $request, AnalyticRecorder $analytics): RedirectResponse
    {
        $user = User::query()->create($request->safe()->only([
            'name',
            'email',
            'password',
            'phone',
            'address',
            'city',
            'postal_code',
        ]));

        Auth::login($user);
        $request->session()->regenerate();

        $analytics->record(
            key: AnalyticKey::UserRegistered,
            user: $user,
            metadata: ['email' => $user->email],
            request: $request,
        );

        return redirect()->route('products.index')->with('success', 'Cuenta creada correctamente. ¡Bienvenido!');
    }

    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(LoginUserRequest $request, AnalyticRecorder $analytics): RedirectResponse
    {
        $credentials = $request->safe()->only(['email', 'password']);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withErrors(['email' => 'Las credenciales introducidas no son válidas.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        $analytics->record(
            key: AnalyticKey::UserLoggedIn,
            user: $request->user(),
            request: $request,
        );

        return redirect()->intended(route('products.index'))->with('success', 'Has iniciado sesión correctamente.');
    }

    public function logout(Request $request, AnalyticRecorder $analytics): RedirectResponse
    {
        $user = $request->user();

        if ($user !== null) {
            $analytics->record(
                key: AnalyticKey::UserLoggedOut,
                user: $user,
                request: $request,
            );
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('products.index')->with('success', 'Has cerrado sesión.');
    }

    public function edit(Request $request): View
    {
        return view('users.profile', [
            'user' => $request->user(),
        ]);
    }

    public function update(UpdateUserRequest $request, AnalyticRecorder $analytics): RedirectResponse
    {
        $user = $request->user();
        $data = $request->safe()->only(['name', 'email', 'phone', 'address', 'city', 'postal_code']);

        $newPassword = $request->validated('password');
        if (is_string($newPassword) && $newPassword !== '') {
            $data['password'] = $newPassword;
        }

        $user->update($data);

        $analytics->record(
            key: AnalyticKey::UserUpdated,
            user: $user,
            metadata: ['password_changed' => is_string($newPassword) && $newPassword !== ''],
            request: $request,
        );

        return redirect()->route('profile.edit')->with('success', 'Tus datos se han actualizado correctamente.');
    }

    public function destroy(Request $request, AnalyticRecorder $analytics): RedirectResponse
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        $analytics->record(
            key: AnalyticKey::UserDeleted,
            user: $user,
            metadata: [
                'deleted_user_id' => $user->id,
                'deleted_email' => $user->email,
            ],
            request: $request,
        );

        Auth::logout();
        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('products.index')->with('success', 'Tu cuenta ha sido eliminada.');
    }
}
