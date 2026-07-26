<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory; /**ダミーデータ作成機能 */
use Illuminate\Database\Eloquent\Model; /**Modelの機能をすべて使える */
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Task extends Model /**Taskクラスを作っている */
{
    use HasFactory; /**Factory機能をTaskモデルへ追加 */

    /**
     * 複数代入可能な属性
     *
     * @var array<int, string>
     */
    protected $fillable = [/**以下一括代入できる */
        'user_id',
        'category_id',
        'title',
        'description',
        'priority',
    ];

    /**
     * このタスクを所有するユーザーを取得
     */
    public function user(): BelongsTo/**このタスクを持っているユーザーを取得するメソッド */
    {
        return $this->belongsTo(User::class); /**このTaskはUserに属す */
    }

    /**
     * このタスクが属するカテゴリーを取得
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * 優先度のラベルを取得
     */
    public function getPriorityLabelAttribute(): string    /** アクセサ（Accessor）,数値を日本語表記に表示する*/
    {
        return match ($this->priority) {
            1 => '低',
            2 => '中',
            default => '高',
        };
    }
}
