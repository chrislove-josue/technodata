<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Achievement extends Model
{
    protected $fillable = ['title', 'category', 'image', 'client'];

    public const CATEGORIES = ['app-web' => 'App/Web', 'hosting' => 'Hosting', 'reseaux' => 'Réseaux'];

    public function getImageUrlAttribute(): string
    {
        return asset('img/achievements/' . $this->image);
    }
}
