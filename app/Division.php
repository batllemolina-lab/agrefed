<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Division extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'id', 'division_name', 'mb'
    ];
    public function projects()
    {
        return $this->hasMany(Project::class);
    }
}
