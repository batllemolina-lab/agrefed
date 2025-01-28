<?php

namespace App;

use App\Project;
use App\Supplier;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Kalnoy\Nestedset\NodeTrait;


class ProjectContenido extends Model
{
    use NodeTrait;


    protected $table = 'project_content';
    protected $guarded = ['id'];
    protected $fillable = ['project_id', 'parent_id', 'historico_upload', 'codeproyect', 'codigo', 'nat', 'unidad_type', 'resumen', 'impobj', 'canpres', 'pres', 'imppres', 'canobj', 'obj'];
    protected $dates = [
        'created_at',
        'updated_at',
        'deleted_at'
    ];


    public function proyecto()
    {
        return $this->hasOne(Project::class, 'project_id', 'project_id');
    }



    public function tipo()
    {
        return $this->hasOne(TipoContenido::class, 'id', 'tipo_id');
    }



    public function parents()
    {
        return $this->hasMany(ProjectContenido::class, 'parent_id', 'id')->orderBy('orden', 'asc');
    }


    public function childs()
    {
        return $this->hasMany(ProjectContenido::class, 'parent_id', 'id')->where('tipo_content', 'descrip')->orderBy('orden', 'asc');
    }


    public function subparents()
    {
        return $this->hasMany(ProjectContenido::class, 'parent_id', 'id')->orderBy('orden', 'asc');
    }

    public function typology()
    {
        return $this->hasOne(Typology::class, 'id', 'typology_code');
    }


    public function descripcion()
    {
        return $this->hasOne(ProjectContenidoDescrip::class, 'content_id', 'id');
    }




    /////partidas

    public function propuestas()
    {
        return $this->hasMany(Proposal::class, 'partida_id', 'id')->with('supplier');
    }


    public function propuestas_enviadas()
    {
        dd($this->proyecto->codigo);
        return $this->hasMany(Proposal::class, 'proposal_code', $this->proyecto->codigo)->with('supplier');
    }




    public function proveedores()
    {
        return $this->typology->suppliers;
    }






    public function insertSuppliersPartida($partida_id, $project_id, $supplier_id)
    {
        DB::statement('INSERT INTO supplier_proposal (partida_id, project_id,supplier_id,created_at) VALUES (?,?,?,?)', [$partida_id, $project_id, $supplier_id, Carbon::now()]);
    }

    public function deleteSuppliersPartida($partida_id, $project_id, $supplier_id)
    {
        DB::statement('DELETE from supplier_proposal where partida_id=? AND supplier_id=? AND project_id=?', [$partida_id, $supplier_id, $project_id]);
    }

    public function deleteAllSuppliersPartida($partida_id, $project_id)
    {
        DB::statement('DELETE from supplier_proposal where partida_id=? AND project_id=?', [$partida_id, $project_id]);
    }

    public function isChecked($project_id, $partida_id)
    {
        $array_checked = DB::select('SELECT supplier_id from supplier_proposal WHERE partida_id=? and project_id=?', [$partida_id, $project_id]);
        return $array_checked;
    }

    public function isSended($project_id, $partida_id, $supplier_id)
    {
        $result = DB::select('SELECT proposal_code from supplier_proposal WHERE partida_id=? and project_id=? and supplier_id=? and proposal_code IS NOT NULL', [$partida_id, $project_id, $supplier_id]);
        if (count($result) > 0)
        {
            return $result;
        }
        return true;
    }

    public function getTotal($project_id, $partida_id, $supplier_id)
    {
        $total = DB::select('SELECT total,filled_at from supplier_proposal WHERE partida_id=? and project_id=? and supplier_id=? and total IS NOT NULL', [$partida_id, $project_id, $supplier_id]);

        if (count($total) > 0)
        {
            return "Respuesta " . $total[0]->total . "€" . " el " . $total[0]->filled_at;
        }
        else
        {
            return "Sin Respuesta";
        }
    }

    public function sendedAt($project_id, $partida_id, $supplier_id)
    {
        $sended = DB::select('SELECT sended_at from supplier_proposal WHERE partida_id=? and project_id=? and supplier_id=?', [$partida_id, $project_id, $supplier_id]);

        return "Enviado el " .
            date('d-m-Y', strtotime($sended[0]->sended_at));
    }
}
