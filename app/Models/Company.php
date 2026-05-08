<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Company extends Model
{
    protected $fillable = [
        'name',
        'edrpou',
        'address',
    ];

    public function versions(): MorphMany
    {
        return $this->morphMany(CompanyVersion::class, 'versionable');
    }
}
