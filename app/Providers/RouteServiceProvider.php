<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit; /**アクセス制限設定 */
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Http\Request; /**HTTPリクエストを扱う */
use Illuminate\Support\Facades\RateLimiter; /**アクセス制限を設定する */
use Illuminate\Support\Facades\Route; /**Routeクラス */

class RouteServiceProvider extends ServiceProvider /**Laravelのルーティング機能を利用 */
{
    /**
     * The path to your application's "home" route.
     *
     * Typically, users are redirected here after authentication.
     *
     * @var string
     */
    public const HOME = '/tasks'; /**ログイン成功後 http://localhost/tasksへ移動*/

    /**
     * Define your route model bindings, pattern filters, and other route configuration.
     */
    public function boot(): void/**Laravelが起動するときに最初に呼ばれるメソッド */
    {
        RateLimiter::for('api', function (Request $request) { /**API用のアクセス制限を設定 */
            return Limit::perMinute(60)->by($request->user()?->id ?: $request->ip()); /**1分間に60回までアクセスできる、制限する相手を決める、userでなければipアドレスで判断 */
        });

        $this->routes(function () {
            Route::middleware('api')/**API用ルート */
                ->prefix('api')
                ->group(base_path('routes/api.php')); /**APIルート登録 */

            Route::middleware('web')/**Web画面用 */
                ->group(base_path('routes/web.php')); /**routes/web.phpを読み込みます */
        });
    }
}
