<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Molecule extends Model
{
    use HasFactory;

    protected $fillable = ['molecule_name', 'is_active', 'created_by_id', 'updated_by_id','delete_at'];

    public function productDrafts(): BelongsToMany
    {
        return $this->belongsToMany(ProductDraft::class, 'product_molecules', 'molecule_id', 'product_id');
    }

    public function productPublished(): BelongsToMany
    {
        return $this->belongsToMany(ProductPublished::class, 'product_molecules', 'molecule_id', 'product_id');
    }
}
