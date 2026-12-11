<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Faq extends Model
{
    protected $fillable = ['category', 'question', 'answer', 'show_on_home', 'sort_order', 'is_active'];

    protected function casts(): array
    {
        return ['show_on_home' => 'boolean', 'is_active' => 'boolean', 'sort_order' => 'integer'];
    }

    public function scopeActive(Builder $query): void
    {
        $query->where('is_active', true);
    }

    public function scopeOrdered(Builder $query): void
    {
        $query->orderBy('sort_order')->orderBy('id');
    }

    public function categoryLabel(): string
    {
        return config('terra.faq_categories')[$this->category]['title'] ?? $this->category;
    }
}
