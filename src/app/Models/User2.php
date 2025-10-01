<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class User2 extends Authenticatable
{
    use HasFactory;

    protected $table = 'users2'; // 使用するテーブル名

    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
    ];

    // ① weight_logs テーブルとのリレーション
    public function weightLogs()
    {
        return $this->hasMany(WeightLog::class, 'user_id'); // 外部キーは user_id
    }

    // ② weight_targets テーブルとのリレーション
    public function weightTarget()
    {
        return $this->hasOne(WeightTarget::class, 'user_id'); // 外部キーは user_id
    }

}