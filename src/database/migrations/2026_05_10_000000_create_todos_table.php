<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTodosTable extends Migration
{
    public function up()
    {
        Schema::create('todos', function (Blueprint $table) {
            $table->id();                    // 番号（自動で増える）
            $table->string('content', 20);   // 内容（20文字まで）
            $table->timestamps();            // 作成日・更新日（自動）
        });
    }

    public function down()
    {
        Schema::dropIfExists('todos');
    }
}