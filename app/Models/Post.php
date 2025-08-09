<?php

namespace App\Models;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasFactory,Sluggable;

    protected $fillable = [
        'title',
        'desc',
        'slug',
        'status',
        'user_id',
        'admin_id',
        'category_id',
    ];

    public $timestamps = true;
      public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => 'title',
            ],
        ];
    }
    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function images()
    {
     return $this->hasMany(Image::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', 1);
    }

    public function scopeActiveUser($query)
    {
        return $query->whereHas('user', function ($q) {
            $q->where('status', 1);
        });
    }
      public function scopeActiveCategory($query)
    {
        return $query->whereHas('category', function ($q) {
            $q->where('status', 1);
        });
    }
    public function status()
    {
        return $this->status ? 'Active' : 'Inactive';
    }



}
