<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Laravel\Scout\Searchable;

class Molecule extends Model
{
    use HasFactory, Searchable,SoftDeletes;

    protected $fillable = ['molecule_name', 'is_active', 'created_by_id', 'updated_by_id', 'deleted_at'];

    protected $casts = [
        'created_at' => 'datetime:Y-m-d H:i:s',
        'updated_at' => 'datetime:Y-m-d H:i:s',
    ];

    public function searchableAs(): string
    {
        return 'molecule_index';
    }

    public function toSearchableArray(): array
    {
        return [
            'molecule_name' => $this->molecule_name,

        ];
    }

   
    public function productDrafts(): BelongsToMany
    {
        return $this->belongsToMany(ProductDraft::class, 'product_molecules', 'molecule_id', 'product_id');
    }

    public function productPublished(): BelongsToMany
    {
        return $this->belongsToMany(ProductPublished::class, 'product_molecules', 'molecule_id', 'product_id');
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
