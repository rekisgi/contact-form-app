<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Todo extends Model
{
    // どのテーブルを使うか指定（todosテーブルと繋がります）
    protected $table = 'todos';

    // どの項目を保存していいか指定（セキュリティのための設定）
    protected $fillable = [
        'content',
    ];
}