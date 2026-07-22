<nav class="bg-gray-800 shadow-lg">/**背景を濃いグレー、影を入れる */
    <div class="container mx-auto px-4 max-w-4xl">/**画面幅 中央揃え、最大幅限定*/
        <div class="flex justify-between items-center py-4">/**以下のロゴとナビゲーションリンクは横並び */
            {{-- ロゴ --}}
            <a href="{{ route('tasks.index') }}" class="text-white text-xl font-bold hover:text-gray-300"> /**タスク一覧へのリンク生成*/
            </a>
            
            {{-- ナビゲーションリンク --}}
            <div class="flex items-center space-x-4">
                @auth/**ログインしている場合 */
                    <a href="{{ route('categories.index') }}" class="text-gray-300 hover:text-white">/**カテゴリー一覧へのリンク生成 */
                        カテゴリー
                    </a>
                    <span class="text-gray-300">
                        {{ auth()->user()->name }}さん
                    </span>/**認証情報からユーザー名を取得 */
                    <form action="{{ route('logout') }}" method="POST" class="inline">/**リンクではなくフォームで */
                        @csrf /**トークン検証 */
                        <button type="submit" class="text-gray-300 hover:text-white">
                            ログアウト
                        </button>
                    </form>
                @else/**ログインしていない場合 */
                    <a href="{{ route('login') }}" class="text-gray-300 hover:text-white">
                        ログイン
                    </a>
                    <a href="{{ route('register') }}" class="text-gray-300 hover:text-white">
                        新規登録
                    </a>
                @endauth
            </div>
        </div>            
    </div>
</nav>    