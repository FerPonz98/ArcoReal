<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserFeedback extends Model
{
    use HasFactory;

    protected $table = 'experiencias';

    protected $fillable = [
        'user_id',
        'module',
        'rating',
        'comment',
        'page_url',
        'ip',
    ];

   
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

   
    public static function getAverageByModule(string $module): float
    {
        return self::where('module', $module)->avg('rating') ?? 0;
    }

   
    public static function getOverallAverage(): float
    {
        return self::avg('rating') ?? 0;
    }
}