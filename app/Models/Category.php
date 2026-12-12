<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class Category extends Model
{
    use HasFactory;
    protected $fillable = ['name', 'slug'];

    // A category can have many abayas
    public function abayas()
    {
        return $this->hasMany(Abaya::class);
    }
}