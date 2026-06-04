<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;
    protected $fillable = ['title', 'description', 'link', 'tags', 'sort_order', 'is_active'];
    protected $casts    = ['is_active' => 'boolean'];

    public function getTagsArrayAttribute()
    {
        return $this->tags ? array_map('trim', explode(',', $this->tags)) : [];
    }

    public function scopeActive($q) { return $q->where('is_active', true)->orderBy('sort_order'); }
}
