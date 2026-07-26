<?php

use Illuminate\Database\Migrations\Migration; /**migrationテーブルを使う */
use Illuminate\Database\Schema\Blueprint; /**テーブルの設計図を作るクラスを使う */
use Illuminate\Support\Facades\Schema; /**テーブルを作る、削除するクラスを使う */

return new class extends Migration /**Migrationクラスを継承した匿名クラスを作る */
{
    /**
     * Run the migrations.
     */
    public function up(): void/**テーブルを作る処理, 何も返さない*/
    {
        Schema::create('categories', function (Blueprint $table) {/**categoriesという名前のテーブルを作る */
            $table->id(); /**主キー */
            $table->string('name'); /**カテゴリー名を格納するカラム */
            $table->timestamps(); /**created_at, updated_atを自動追加 */
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
