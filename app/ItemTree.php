<?php
namespace App;

use Illuminate\Database\Eloquent\Model;

class ItemTree extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name', 'slug', 'parent_id'
    ];
    
    /**
     * A Category has many child categories
     *
     * @return void
     */
    public function childs()
    {
        return $this->hasMany(ItemTree::class, 'parent_id', 'id');
    }
}