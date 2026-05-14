<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    use HasFactory;

    // 「ここにある項目だけは、一気に保存していいよ！」という許可リスト
    protected $fillable = [
        'name',
        'email',
        'tel',
        'content'
    ];
}