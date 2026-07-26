<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tasks', function (Blueprint $table) {/**タスク登録テーブルを作る */
            $table->id(); /**主キー */
            $table->foreignId('user_id')->constrained()->cascadeOnDelete(); /**usersテーブルへの外部キーカラムを作成,外部キー制約を自動設定,親レコード削除時に子レコードも削除 */
            $table->foreignId('category_id')->constrained()->cascadeOnDelete(); /**categoriesテーブルへの外部キーカラムを作成 */
            $table->string('title'); /**タスクのタイトル（VARCHAR(255)) */
            $table->text('description')->nullable(); /** タスクの説明（NULL許可）*/
            $table->unsignedTinyInteger('priority')->default(2); /**優先度（1:低、2:中、3:高）,デフォルト値は2 */
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void/**戻る場合 */
    {
        Schema::dropIfExists('tasks');
    }
};
