<?php

namespace App\Policies;

use App\Models\Task;
use App\Models\User;

class TaskPolicy
{
    /**
     * タスク詳細を表示できるか
     */
    public function view(User $user, Task $task): bool　/**useモデルのuser,taskモデルのtaskを参照して詳細表示 */
    {
        return $user->id === $task->user_id;
    }/**ログインユーザーのIDとタスクの所有者IDが一致すればtrue（許可）、そうでなければfalse（拒否）」を返す */

    /**
     * タスクを更新できるか
     */
    public function update(User $user, Task $task): bool /**useモデルのuser,taskモデルのtaskを参照して更新 */
    {
        return $user->id === $task->user_id;
    }

    /**
     * タスクを削除できるか
     */
    public function delete(User $user, Task $task): bool /**useモデルのuser,taskモデルのtaskを参照して削除 */
    {
        return $user->id === $task->user_id;
    }
}
