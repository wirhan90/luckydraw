<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Prize extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'quantity'];

    public function winners()
    {
        return $this->hasMany(Winner::class);
    }

    public function getAvailableQuantityAttribute()
    {
        return $this->quantity - $this->winners()->count();
    }
}
