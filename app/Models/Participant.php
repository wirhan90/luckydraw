<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Participant extends Model
{
    use HasFactory;

    protected $fillable = [
        'nip',
        'name',
        'phone',
        'department',
        'branch',
        'position',
        'is_winner',
    ];

    public function winner()
    {
        return $this->hasOne(Winner::class);
    }
}
