<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ServiceProvider extends Model
{
    /** @use HasFactory<\Database\Factories\ServiceProviderFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'short_description',
        'logo',
        'category_id',
    ];


    public $sortable = [
        'id',
        'name',
        'category_id',
        'created_at',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

}
