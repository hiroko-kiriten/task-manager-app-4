<x-app-layout>
    <x-slot name="title">{{ $task->title }}</x-slot>

    <div class="bg-white rounded-lg shadow-md p-6">
        {{-- ヘッダー --}}
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800">{{ $task->title }}</h1>
            <a href="{{ route('tasks.index') }}" class="text-blue-500 hover:text-blue-600">
                ← 一覧に戻る
            </a>
        </div>
        
        {{-- タスク情報 --}}
        <div class="space-y-4">
            <div>
                <span class="text-gray-500 text-sm">カテゴリー</span>
                <p class="text-gray-800">{{ $task->category->name ?? '未分類' }}</p>
            </div>

            <div>
                <span class="text-gray-500 text-sm">優先度</span>
                <div class="flex items-center">
                    <span class="px-2 py-1 text-sm rounded bg-red-100 text-red-800">
                        中
                    </span>
                </div>
            </div>
            
            <div>
                <span class="text-gray-500 text-sm">説明</span>
                <p class="text-gray-800 whiresoace-pre-wrap">説明はありません</p>
            </div>

            <div>
                <span class="text-gray-500 ext-sm">登録日</span>
                <p class="text-gray-800">2026年7月18日</p>
            </div>
        </div>

        {{-- アクションボタン --}}
        <div class="flex space-x-4 mt-8 pt-6 border-t border-gray-200">
            <a href="{{ route('tasks.edit',$task) }}" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">
                編集
            </a>
            <form action="{{ route('tasks.destroy',$task) }}" method="POST" onsubmit="return confirm('本当に削除しますか？');">
                @csrf 
                @method('DELETE')
                <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded">
                    削除
                </button>
            </form>
        </div>
    </div>