<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Category extends Model
{
    /** @use HasFactory<\Database\Factories\CategoryFactory> */
    use HasFactory;

    protected $fillable = [
        'title',
    ];


    public $sortable = [
        'id',
        'title',
        'created_at',
    ];


    public function serviceProviders()
    {
        return $this->hasMany(ServiceProvider::class);
    }

}
