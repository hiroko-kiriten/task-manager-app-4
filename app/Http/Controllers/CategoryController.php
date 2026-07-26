<?php

namespace App\Http\Controllers;

use App\Http\Requests\CategoryRequest;
use App\Models\Category;

class CategoryController extends Controller
{
    /**
     * カテゴリー一覧を表示
     */
    public function index()
    {
        $categories = Category::withCount('tasks')->orderBy('created_at', 'desc')->get(); /**各カテゴリーのタスク数を取得、作成の新しいものから */

        return view('categories.index', compact('categories')); /**変数をビューに渡す（['categories' => $categories]と同等） */
    }

    /**
     * カテゴリー作成フォームを表示
     */
    public function create()
    {
        return view('categories.create');
    }

    /**
     * カテゴリーを新規作成
     */
    public function store(CategoryRequest $request)/**FormRequestによる自動バリデーション */
    {
        Category::create($request->validated()); /**バリデーション済みデータを取得 */

        return redirect()->route('categories.index')
            ->with('success', 'カテゴリーを作成しました。');
    }

    /**
     * カテゴリー詳細を表示
     */
    public function show(Category $category)/**IDから自動的にモデルを取得 */
    {
        $category->load('tasks'); /**リレーションを遅延ロード */

        return view('categories.show', compact('category')); /**変数をビューに渡す（['categories' => $categories]と同等） */
    }

    /**
     * カテゴリー編集フォームを表示
     */
    public function edit(Category $category)/**IDから自動的にモデルを取得 */
    {
        return view('categories.edit', compact('category')); /**変数をビューに渡す（['categories' => $categories]と同等） */
    }

    /**
     * カテゴリーを更新
     */
    public function update(CategoryRequest $request, Category $category)/**IDから自動的にモデルを取得 */
    {
        $category->update($request->validated());

        return redirect()->route('categories.index')
            ->with('success', 'カテゴリーを更新しました。');
    }

    /**
     * カテゴリーを削除
     */
    public function destroy(Category $category)/**削除処理を行う場所（メソッド） */
    {
        // カテゴリーに紐づくタスクがある場合は削除不可
        if ($category->tasks()->count() > 0) {
            return redirect()->route('categories.index')
                ->with('error', 'タスクが紐づいているカテゴリーは削除できません。');
        }

        $category->delete(); /**実際にデータを削除する命令*/

        return redirect()->route('categories.index')
            ->with('success', 'カテゴリーを削除しました。');
    }
}
