<x-app-layout>/**レイアウトパッケージを使う */
    <x-slot name="title">{{ $task->title }}</x-slot>/**タスクモデルのタイトルを使う */
    
    <div class="bg-white rounded-lg shadow-md p-6">/**全体の表示 */

        {{-- ヘッダー --}}
        <div class="flex justify-between items-center mb-6">/**ヘッダーの表示 */
            <h1 class="text-2xl font-bold text-gray-800">{{ $task->title }}</h1>/**タスクタイトルの表示 */
            <a href="{{ route('tasks.index') }}" class="text-blue-500 hover:text-blue-600">/**タスク一覧からの取得 */
                ← 一覧に戻る
            </a>
        </div>
        
        {{-- タスク情報 --}}
        <div class="space-y-4">/**タスク一覧の表示 */
            <div>
                <span class="text-gray-500 text-sm">カテゴリー</span>/**カテゴリーの文字だけ薄いグレーに */
                <p class="text-gray-800">{{ $task->category->name ?? '未分類' }}</p>/**未分類の文字だけ濃いグレーに */
            </div>

            <div>
                <span class="text-gray-500 text-sm">優先度</span>/**優先度の文字だけ薄いぐれーに */
                <div class="flex items-center">/**各アイテムを中央揃えに */
                    <span class="px-2 py-1 text-sm rounded
                        @if($task->priority === 3) bg-red-100 text-red-800
                        @elseif($task->priority === 2) bg-yellow-100 text-yellow-800
                        @else bg-green-100 text-green-800
                        @endif">/**余白の設定と文字の大きさと色設定、角を丸く囲む */
                            @if($task->priority === 3) 高
                            @elseif($task->priority === 2) 中
                            @else 低
                            @endif
                    </span>
                </div>
            </div>
            
            <div>
                <span class="text-gray-500 text-sm">説明</span>/**説明の文字だけグレーに */
                <p class="text-gray-800 whitespace-pre-wrap">{{ $task->description ?? '説明はありません' }}</p>/**タスクに説明がない場合 */
            </div>

            <div>
                <span class="text-gray-500 ext-sm">登録日</span>/**登録日の文字だけグレーに */
                <p class="text-gray-800">{{ $task->created_at->format('Y年m月d日') }}</p>/**タスクの中の登録日を年月日のフォーマットで表示 */
            </div>
        </div>

        {{-- アクションボタン --}}
        <div class="flex space-x-4 mt-8 pt-6 border-t border-gray-200">
            @can('update',$task)/**認可チェック、TaskPolicyのupdateメソッドがtrueを返す場合のみ表示 */
            <a href="{{ route('tasks.edit',$task) }}" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">
                編集
            </a>/**編集ボタンの表示とルート */
            @endcan
            @can('delete',$task)
            <form action="{{ route('tasks.destroy',$task) }}" method="POST" onsubmit="return confirm('本当に削除しますか？');">/**確認の表示とルート */
                @csrf /**トークン検証 */
                @method('DELETE')
                <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded">/**削除ボタンの表示 */
                    削除
                </button>
            </form>
            @endcan
        </div>
    </div>
</x-app-layout>