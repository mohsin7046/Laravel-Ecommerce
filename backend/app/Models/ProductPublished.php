<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use App\Models\ProductMolecule;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProductPublished extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_name',
        'ws_code',
        'category_id',
        'combination',
        'product_draft_id',
        'is_assured',
        'is_live',
        'is_discontinued',
        'is_active',
        'created_by_id',
        'updated_by_id',
        'deleted_at'
    ];

    protected $casts = [
        'is_assured' => 'boolean',
        'is_live' => 'boolean',
        'is_discontinued' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by_id');
    }

    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by_id');
    }

    public function draft(): BelongsTo
    {
        return $this->belongsTo(ProductDraft::class, 'product_draft_id');
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class, 'product_id', 'product_draft_id');
    }


    public function molecules(): BelongsToMany
    {
        return $this->belongsToMany(
            Molecule::class,
            'product_molecules',
            'product_id',
            'molecule_id'
        );
    }

    public function syncMolecules(array $moleculeIds)
    {

        $this->molecules()->sync($moleculeIds);

        $names = $this->molecules()->pluck('molecule_name')->toArray();

        $combination = implode(', ', $names);

        $this->update(['combination' => $combination]);

        return $this;
    }
}
