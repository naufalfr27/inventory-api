<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Item extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'description',
        'image_path',
        'total_stock',
        'available_stock',
    ];

    public function loans()
    {
        return $this->hasMany(Loan::class);
    }
}
