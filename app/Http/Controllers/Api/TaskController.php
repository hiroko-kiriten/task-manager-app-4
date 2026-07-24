<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\TaskResource;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;/**TaskResourceをたくさんまとめた型 */

class TaskController extends Controller
{
    /**
     * タスク一覧を取得
     */
    public function index(): AnonymousResourceCollection/**Resourceの一覧取得 */
    {
        $tasks = Task::with(['category', 'user'])/**Task,category,userを一緒に取得 */
            ->orderBy('priority', 'desc')/**優先度順 */
            ->orderBy('created_at', 'desc')/**新しい順 */
            ->get();/**データ取得 */

        return TaskResource::collection($tasks);/**コレクション（複数件）をリソースに変換 */
    }

    /**
     * タスク詳細を取得
     */
    public function show(Task $task): TaskResource/**1件取得 */
    {
        $task->load(['category', 'user']);/**Task取得後にCategoryUserを追加で読み込む Eager Loading*/

        return new TaskResource($task);
    }
}
