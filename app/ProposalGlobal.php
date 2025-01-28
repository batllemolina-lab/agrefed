<?php

namespace App;

use Illuminate\Database\Eloquent\Model; 

class ProposalGlobal extends Model
{
    // use SoftDeletes; 
    // protected $fillable = [
    //     'id', 'partida_id', 'project_id', 'total', 'file_url', 'proposal_code', 'supplier_id', 'comment'
    // ];
    protected $table = 'proposals_group_send';




    public function supplier()
    {
        return $this->hasOne(Supplier::class, 'id', 'supplier_id');
    }
    public function project()
    {
        return $this->hasOne(Project::class, 'project_id', 'project_id');
    }
 
}
