<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Laravel\Sanctum\HasApiTokens;

class Book extends Model
{
    use HasFactory, HasApiTokens;

    protected $fillable = [
        "designation",
        "description",
        "prix",
        "auteur",
        "cover",
        "type",
        "langue",
        "editeur",
        "categorie",
    ];
}
