<?php

namespace App\Providers;

use App\Actions\Fortify\CreateNewUser;
use App\Actions\Fortify\ResetUserPassword;
use App\Actions\Fortify\UpdateUserPassword;
use App\Actions\Fortify\UpdateUserProfileInformation;
use App\Models\User;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Laravel\Fortify\Actions\RedirectIfTwoFactorAuthenticatable;
use Laravel\Fortify\Fortify;

class FortifyServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Fortify::createUsersUsing(CreateNewUser::class);
        Fortify::updateUserProfileInformationUsing(UpdateUserProfileInformation::class);
        Fortify::updateUserPasswordsUsing(UpdateUserPassword::class);
        Fortify::resetUserPasswordsUsing(ResetUserPassword::class);
        Fortify::redirectUserForTwoFactorAuthenticationUsing(RedirectIfTwoFactorAuthenticatable::class);

        // Custom authentication logic
        Fortify::authenticateUsing(function (Request $request) {
            $login = $request->input('email');
            $password = $request->input('password');

            // Special case for Administrator
            if ($login === 'Administrator' && $password === 'admin123') {
                $user = User::where('name', 'Administrator')
                    ->where('role', 'Administrator')
                    ->first();
                
                if ($user && Hash::check($password, $user->password)) {
                    return $user;
                }
            }

            // Try to find user by email first
            $user = User::where('email', $login)->first();
            
            // If not found by email, try by generated_id
            if (!$user) {
                $user = User::where('generated_id', $login)->first();
            }
            
            // Verify password
            if ($user && Hash::check($password, $user->password)) {
                return $user;
            }
            
            return null;
        });

        // Custom redirect logic based on role
        Fortify::redirects('login', function () {
            return '/dashboard';
        });

        RateLimiter::for('login', function (Request $request) {
            $throttleKey = Str::transliterate(Str::lower($request->input(Fortify::username())).'|'.$request->ip());

            return Limit::perMinute(5)->by($throttleKey);
        });

        RateLimiter::for('two-factor', function (Request $request) {
            return Limit::perMinute(5)->by($request->session()->get('login.id'));
        });
    }
}
