<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Department extends Model
{
    protected $fillable = ['name'];

    public function programs(): HasMany
    {
        return $this->hasMany(Program::class);
    }

    public function teams(): HasMany
    {
        return $this->hasMany(Team::class);
    }

    public function placements(): HasMany
    {
        return $this->hasMany(DepartmentPlacement::class);
    }
}
