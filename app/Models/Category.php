<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory; /**ファクトリ機能を使用可能にする */
use Illuminate\Database\Eloquent\Model; /**CategoryはModelの機能を全部引き継ぐ */
use Illuminate\Database\Eloquent\Relations\HasMany; /**対多の関係 */

class Category extends Model /**Modelに連携するCategoryクラス */
{
    use HasFactory; /**ダミーデータを大量につくる機能 */

    /**
     * 複数代入可能な属性
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
    ]; /**名前だけ一括代入できる */

    /**
     * このカテゴリーに属するタスクを取得
     */
    public function tasks(): HasMany    /** このカテゴリーに属するタスク 1対多の関係*/
    {
        return $this->hasMany(Task::class); /**LaravelはTask::classから、tasks テーブルとのリレーションだと判断 */
    }
}
