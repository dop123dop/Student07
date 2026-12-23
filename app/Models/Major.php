<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Major extends Model
{
    protected $fillable = [
        'majorname_th',
        'majorname_en',
    ];

    public function students(): HasMany
    {
        return $this->hasMany(Student::class);
    }
}
