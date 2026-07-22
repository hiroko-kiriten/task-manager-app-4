<x-app-layout>/**共通レイアウト表示 */
    <x-slot name="title">タスク登録</x-slot>/**ブラウザのタブのタイトル設定 */
    
    <div class="bg-white rounded-lg shadow-md p-6">/**背景白。角丸く、影、余白 */
        <h1 class="text-2xl font-bold text-gray-800 mb-6">タスク登録</h1>/**ページの見出し表示、大文字太字濃いグレー、下に余白 */
        
        <form action="{{ route('tasks.store') }}" method="POST">/**動作ルート、コントローラーのtask.storeが実行 */
            @csrf/**トークン検証、フォームには必須 */
            
            {{-- タイトル --}}
            <div class="mb-4">/**下に余白 */
                <label for="title" class="block text-gray-700 font-medium mb-2">タイトル</label>/**inputタグの前にはlabelタグ。 */
                <input type="text" name="title" id="title" value="{{ old('title') }}"
                    class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-blue-500">/**エラー時に前回入力したものが表示 */
                @error('title')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            {{-- カテゴリー --}}
            <div class="mb-4">
                <label for="category_id" class="block text-gray-700 font-medium mb-2">カテゴリー</label>/**selectタグの前には必ずlabelタグ。 */
                <select name="category_id" id="category_id"
                    class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-blue-500">/** */
                    <option value="">選択してください</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>/**データベースから取得したカテゴリー一覧をプルダウンに表示し、入力エラーで画面が戻ってきたときは、ユーザーが前回選んだカテゴリーを自動で選択した状態にする */
                            {{ $category->name }}/**カテゴリー名で表示 */
                        </option>
                    @endforeach
                </select>
                @error('category_id')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>/**エラー時のメッセージ */
                @enderror
            </div>
            
            {{-- 優先度 --}}
            <div class="mb-4">/**下に余白 */
                <label for="priority" class="block text-gray-700 font-medium mb-2">優先度</label>
                <select name="priority" id="priority"
                    class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-blue-500">/**幅いっぱい、枠線グレー、クリック時のデフォルト枠を消す、クリック時に青い枠になる */
                    <option value="1" {{ old('priority') == 1 ? 'selected' : '' }}>低</option>/**以前の選択が低ならそれが反映 */
                    <option value="2" {{ old('priority') == 2 ? 'selected' : '' }}>中</option>/**以前の選択が中ならそれが反映 */
                    <option value="3" {{ old('priority') == 3 ? 'selected' : '' }}>高</option>/**以前の選択が高ならそれが反映 */
                </select>
                @error('priority')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>/**エラー時のメッセージ */
                @enderror
            </div>
            
            {{-- 説明 --}}
            <div class="mb-6">
                <label for="description" class="block text-gray-700 font-medium mb-2">説明</label>/**textareaタグの前は必ずlabelタグ */
                <textarea name="description" id="description" rows="5"
                    class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-blue-500">{{ old('description') }}</textarea>/**説明テキスト5行まで 幅いっぱい、境界線グレー、角丸、上下左右余白、罫線青最後はなし。エラー時最後の文が残る**/
                @error('description')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            {{-- ボタン --}}
            <div class="flex space-x-4">/**登録とキャンセルのボタンが横並び */
                <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">
                    登録
                </button>
                <a href="{{ route('tasks.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded">/**キャンセルするためのルート生成 */
                    キャンセル
                </a>
            </div>
        </form>
    </div>
</x-app-layout>
