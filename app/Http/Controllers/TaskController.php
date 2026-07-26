<?php

namespace App\Http\Controllers;

use App\Http\Requests\TaskRequest;
use App\Models\Category; /**カテゴリーのモデルを使う */
use App\Models\Task; /**タスクのモデルを使う */

class TaskController extends Controller
{
    /**
     * タスク一覧を表示
     */
    public function index()
    {
        $tasks = auth()->user()->tasks()
            ->with('category')
            ->orderBy('priority', 'desc')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('tasks.index', compact('tasks')); /**コントローラーの $tasks をBladeへ渡す */
    }

    /**
     * タスク作成フォームを表示
     */
    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('tasks.create', compact('categories'));
    }

    /**
     * タスクを新規作成
     */
    public function store(TaskRequest $request)/**バリデーション済みのリクエスト */
    {
        $validated = $request->validated(); /**リクエストがバリデーション済であること */
        $validated['user_id'] = auth()->id(); /**ユーザーIDと紐づいている（ログインしている）こと */

        Task::create($validated);

        return redirect()->route('tasks.index')
            ->with('success', 'タスクを作成しました。');
    }

    /**
     * タスク詳細を表示
     */
    public function show(Task $task)
    {
        // Policyによる認可チェック
        $this->authorize('view', $task); /**この人はこのタスクを見ていいか */

        $task->load('category'); /**Eager Loading。taskとCategoryを一緒に取得します。 */

        return view('tasks.show', compact('task')); /**resources/views/tasks/show.blade.phpへ$taskを渡している */
    }

    /**
     * タスク編集フォームを表示
     */
    public function edit(Task $task) /**Taskモデルからtaskの変数をもらう */
    {
        // Policyによる認可チェック
        $this->authorize('update', $task); /**編集権限があるかチェック */

        $categories = Category::orderBy('name')->get(); /**カテゴリー一覧を取得 */

        return view('tasks.edit', compact('task', 'categories'));
    }

    /**
     * タスクを更新
     */
    public function update(TaskRequest $request, Task $task)/**Requests/TaskRequest.phpからrequest変数をもらい、Taskモデルからtask変数をもらって更新処理をする */
    {
        // Policyによる認可チェック
        $this->authorize('update', $task); /**更新権限があるか */

        $task->update($request->validated()); /** バリデーションチェック*/

        return redirect()->route('tasks.index')/**タスク一覧にリダイレクト */
            ->with('success', 'タスクを更新しました。');
    }

    /**
     * タスクを削除
     */
    public function destroy(Task $task)/**削除処理 */
    {
        // Policyによる認可チェック
        $this->authorize('delete', $task);

        $task->delete();

        return redirect()->route('tasks.index')
            ->with('success', 'タスクを削除しました。');
    }
}
