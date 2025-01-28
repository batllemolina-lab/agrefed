<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Technical extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'id', 'email', 'name'
    ];
    public function projects()
    {
        return $this->hasMany(Project::class);
    }
}
