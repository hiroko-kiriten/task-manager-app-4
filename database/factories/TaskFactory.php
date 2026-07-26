<?php

namespace Database\Factories;

use App\Models\Category; /** Categoryモデルを使う*/
use App\Models\Task; /**Taskモデルを使う */
use App\Models\User; /** Userモデルを使う*/
use Illuminate\Database\Eloquent\Factories\Factory; /**Factoryクラスを読み込む */

/**
 * @extends Factory<Task>
 */
class TaskFactory extends Factory /**TaskFactoryクラスはFactoryクラスを継承 */
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array/**Taskを1件作るときの初期データ */
    {
        return [
            'title' => fake()->sentence(), /**ランダムな文章を作る */
            'description' => fake()->paragraph(), /**長めの文章を作る */
            'priority' => fake()->randomElement([1, 2, 3]), /**配列の中からランダムに1つ選ぶ */
            'user_id' => User::factory(), /**Taskを作る前にUserも自動で作ってくれる */
            'category_id' => Category::factory(), /** Taskを作る前にCategpryも自動で作ってくれる*/
        ];
    }

    /**
     * 優先度を高にする
     */
    public function highPriority(): static/**高優先度専用Factory */
    {
        return $this->state(fn (array $attributes) => [/**アロー関数　fnはfunctionの略 */
            'priority' => 3, /** このstateを使うと必ず3になる*/
        ]);
    }

    /**
     * 優先度を低にする
     */
    public function lowPriority(): static
    {
        return $this->state(fn (array $attributes) => [
            'priority' => 1,
        ]);
    }
}
