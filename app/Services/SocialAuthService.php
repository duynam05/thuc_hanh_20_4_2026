<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Laravel\Socialite\Contracts\User as SocialUser;

class SocialAuthService
{
    public function loginOrCreateUser(SocialUser $socialUser, string $provider): User
    {
        $email = $socialUser->getEmail();

        // Ưu tiên tìm theo email nếu provider trả về email.
        if ($email) {
            $user = User::where('email', $email)->first();
        } else {
            // Facebook có thể không trả email, khi đó dùng provider_id để đối chiếu.
            $user = User::where('provider', $provider)
                ->where('provider_id', $socialUser->getId())
                ->first();
        }

        if (! $user) {
            $user = User::create([
                'name' => $socialUser->getName() ?? $socialUser->getNickname() ?? 'Unknown User',
                'email' => $email,
                'avatar' => $socialUser->getAvatar(),
                'provider' => $provider,
                'provider_id' => $socialUser->getId(),
                'student_id' => '23810310255',
                'password' => bcrypt(Str::random(16)),
            ]);
        } else {
            $user->update([
                'name' => $socialUser->getName() ?? $user->name,
                'avatar' => $socialUser->getAvatar() ?? $user->avatar,
                'provider' => $provider,
                'provider_id' => $socialUser->getId(),
            ]);
        }

        Auth::login($user, true);

        return $user;
    }
}
