<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany; /**HasMany型のインポート */
use Illuminate\Foundation\Auth\User as Authenticatable; /**普通のModelではデータベース操作しかできないがUserはログイン,ログアウト,パスワード認証も必要なためAuthenticatable */
use Illuminate\Notifications\Notifiable; /**通知機能 */
use Laravel\Sanctum\HasApiTokens; /**API認証 */

class User extends Authenticatable /**認証、ログイン、Eloquent全部使える */
{
    use HasApiTokens, HasFactory, Notifiable; /**クラスに便利な機能を後から追加 */

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [/**データ型を自動変換 */
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    /**
     * このユーザーが所有するタスクを取得
     */
    public function tasks(): HasMany/**タスクへのリレーション（1対多） */
    {
        return $this->hasMany(Task::class); /**このユーザーは複数のタスクを持つという宣言 */
    }
}
