<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use HasFactory;

    protected $fillable = ['category_name', 'is_active', 'created_by_id', 'updated_by_id'];

    public function productDrafts(): HasMany
    {
        return $this->hasMany(ProductDraft::class);
    }

    public function productPublished(): HasMany
    {
        return $this->hasMany(ProductPublished::class);
    }

     public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by_id');
    }

    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by_id');
    }
}
