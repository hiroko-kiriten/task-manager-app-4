<?php

namespace App\Providers;

use App\Actions\Fortify\CreateNewUser; /**ユーザー登録を担当するクラス */
use App\Actions\Fortify\ResetUserPassword; /** パスワードリセット担当*/
use App\Actions\Fortify\UpdateUserPassword; /**パスワード変更 */
use App\Actions\Fortify\UpdateUserProfileInformation; /**プロフィール変更 */
use Illuminate\Cache\RateLimiting\Limit; /**ログイン回数制限 */
use Illuminate\Http\Request; /**ブラウザから送られてくる情報 */
use Illuminate\Support\Facades\RateLimiter; /**ログイン失敗回数を管理 */
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str; /**文字列操作クラス */
use Laravel\Fortify\Actions\RedirectIfTwoFactorAuthenticatable; /**二段階認証 */
use Laravel\Fortify\Fortify; /**Fortify本体 */

class FortifyServiceProvider extends ServiceProvider /**LarabelのServiceProviderを引継ぐ*/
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

        RateLimiter::for('login', function (Request $request) { /** ログイン用の制限を作ります */
            $throttleKey = Str::transliterate(Str::lower($request->input(Fortify::username())).'|'.$request->ip()); /**throttleは制限するの意　　全部小文字に */

            return Limit::perMinute(5)->by($throttleKey); /** 制限キー*/
        });

        // 認証ビューの設定
        Fortify::loginView(function () {
            return view('auth.login'); /**ログインビューを指定 */
        });

        Fortify::registerView(function () {
            return view('auth.register'); /**登録ビューを指定 */
        });
    }
}
