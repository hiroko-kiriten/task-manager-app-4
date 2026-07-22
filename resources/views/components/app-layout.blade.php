<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charaset="UTF-8">
    <meta name="viewport"content="width=device-width,initial-scale=1.0">/**スマホ対応 */
    <meta name="csrf-token"content="{{csrf_token() }}">/**csrfトークンを使う */
    <title>{{ $title ?? 'タスク管理アプリ' }}</title>/**タイトルがなければ「タスク管理アプリ」と表示 */
    @vite(['resources/css/app.css','resources/js/app.js'])/**CSSとJavaScriptを読み込んでいる */
</head>
<body class="bg-gray-100 min-h-screen">/**最低でも画面いっぱいの高さ */
    <x-navigation />/**ナビゲーションバー表示 */
    
    <main class="container mx-auto px-4 py-8 max-w-4xl">/**本文を中央に配置 */
        {{--成功メッセージ  --}}
        @if(session('success'))/**コントローラーから渡された一時的なメッセージを表示 */
            <div class="bg-green-100 border border-red-400 text-green-700 px-4 py-3 rounded mb-6">
                {{ session('success') }}
            </div>
        @endif
        
        {{-- エラーメッセージ --}}
        @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 x-4 py-3 rounded mb-6">
                {{ session('error') }}
            </div>
        @endif

        {{ $slot }} /**子コンポーネント（ページ毎）の内容を表示*/
    </main>
</body>
</html>

