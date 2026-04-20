<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\SocialAuthService;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;

class SocialAuthController extends Controller
{
    protected SocialAuthService $socialAuthService;

    public function __construct(SocialAuthService $socialAuthService)
    {
        $this->socialAuthService = $socialAuthService;
    }

    public function redirectToProvider(string $provider): RedirectResponse
    {
        if (! in_array($provider, ['google', 'facebook'])) {
            abort(404);
        }

        if ($provider === 'facebook') {
            return Socialite::driver('facebook')
                ->setScopes([])
                ->fields(['name', 'picture.width(1920)'])
                ->redirect();
        }

        return Socialite::driver($provider)->redirect();
    }

    public function handleProviderCallback(string $provider): RedirectResponse
    {
        try {
            if (! in_array($provider, ['google', 'facebook'])) {
                abort(404);
            }

            $driver = Socialite::driver($provider);

            if ($provider === 'facebook') {
                $driver->setScopes([])
                    ->fields(['name', 'picture.width(1920)']);
            }

            $socialUser = $driver->user();

            $this->socialAuthService->loginOrCreateUser($socialUser, $provider);

            return redirect()->route('dashboard')->with('success', 'Đăng nhập thành công!');
        } catch (Exception $e) {
            return redirect()->route('login')->with('error', 'Đăng nhập thất bại hoặc bạn đã từ chối quyền truy cập.');
        }
    }

    public function logout(): RedirectResponse
    {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Đăng xuất thành công!');
    }
}
