<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    protected $fillable = ['user_id', 'category_id', 'title', 'slug', 'excerpt', 'content', 'cover_image', 'status', 'published_at', 'views'];

    protected function casts(): array
    {
        return ['published_at' => 'datetime'];
    }

    public function author() { return $this->belongsTo(User::class, 'user_id'); }
    public function category() { return $this->belongsTo(Category::class); }
    public function comments() { return $this->hasMany(Comment::class); }
    public function tags() { return $this->belongsToMany(Tag::class); }
}
