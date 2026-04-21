<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Post extends Model
{
    use HasFactory, Notifiable;
    protected $fillable = [
        'title',
        'body',
        'imageUrl',
        'user_id'
    ];
    protected $with = ['user'];
    protected function casts(): array
    {
        return [
            'user_id' => 'integer',
        ];
    }
    public function user()
    {
        return  $this->belongsTo(User::class);
    }
    protected $table  = 'post';
}
