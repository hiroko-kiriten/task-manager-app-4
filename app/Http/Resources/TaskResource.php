<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TaskResource extends JsonResource /**JSONリソースの基底クラスを継承 */
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array/**(Request $request)はHTTPリクエストの情報を受け取る */
    {
        return [
            'id' => $this->id, /**モデルのプロパティに直接アクセス（$this->resource->idと同等） */
            'title' => $this->title, /**現在のTaskのタイトル */
            'description' => $this->description, /**タスクの説明 */
            'priority' => $this->priority, /**優先度 */
            'priority_label' => $this->priority_label, /**アクセサも使用可能 、高中低など*/
            'category' => [
                'id' => $this->category->id, /**リレーション先のデータ、カテゴリーidも含められる */
                'name' => $this->category->name,
            ],
            'user' => [
                'id' => $this->user->id,
                'name' => $this->user->name,
            ],
            'created_at' => $this->created_at->toIso8601String(), /**ISO 8601形式の日時文字列に変換 */
            'updated_at' => $this->updated_at->toIso8601String(),
        ];
    }
}
