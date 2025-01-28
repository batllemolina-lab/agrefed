<?php

namespace App;

use Jenssegers\Date\Date;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Project extends Model
{
    use SoftDeletes;
    protected $primaryKey = 'project_id';
    protected $fillable = [
        'project_id', 'project_code', 'project_name', 'company_name', 'contact_person', 'contact_email', 'division_id', 'status', 'technical_id', 'copy_emails',
    ];

    public function contenidos()
    {
        return $this->hasMany(ProjectContenido::class, 'project_id', 'project_id');
    }

    public function capitulos()
    {
        return $this->hasMany(ProjectContenido::class, 'project_id', 'project_id')->where('tipo_content', 'capitulo');
    }

    public function subcapitulos()
    {
        return $this->hasMany(ProjectContenido::class, 'project_id', 'project_id')->where('tipo_content', 'subcapitulo');
    }

    public function partidas()
    {
        return $this->hasMany(ProjectContenido::class, 'project_id', 'project_id')->with('descripcion')->where('tipo_content', 'partida');
    }
    public function subpartidas()
    {
        return $this->hasMany(ProjectContenido::class, 'project_id', 'project_id')->with('descripcion')->where('tipo_content', 'subpartida');
    }


    public function historico()
    {
        return $this->hasMany(UploadExcel::class, 'project_id', 'project_id')->where('tipo_excel', 'datos')->orderBy('upload_at', 'desc');
    }

    public function historico_descrip()
    {
        return $this->hasMany(UploadExcel::class, 'project_id', 'project_id')->where('tipo_excel', 'descrip')->orderBy('upload_at', 'desc');
    }

    public function fecha_upload_excel()
    {
        return Date::parse($this->historico->first()->upload_at)->format('l, d F Y \a \l\a\s H:i');
    }
    public function fecha_upload_excel_descrip()
    {
        if ($this->historico_descrip->count() > 0)
        {

            return Date::parse($this->historico_descrip->first()->upload_at)->format('l, d F Y \a \l\a\s H:i');
        }
    }

    public function presupuesto_estimado_excel()
    {
        $total_capitulos = $this->capitulos->sum('impobj');
        $total_partidas = $this->partidas->sum('impobj');
        return $total_capitulos + $total_partidas;
    }

    public function balance()
    {
        return $this->hasMany(ProjectBalance::class, 'project_id', 'project_id')->orderBy('id', 'asc');
    }

    public function primera_version()
    {
        return $this->hasMany(ProjectSnapshot::class, 'project_id', 'project_id')->orderBy('id', 'asc');
    }

    public function versiones()
    {
        return $this->hasMany(ProjectSnapshot::class, 'project_id', 'project_id')->orderBy('id', 'desc');
    }


    public function proposals()
    {
        return $this->hasMany(Proposal::class, 'project_id', 'project_id')->with('supplier');
    }

    public function proposals_global()
    {
        return $this->hasMany(ProposalGlobal::class, 'project_id', 'project_id')->orderBy('created_at', 'desc')->with('supplier');
    }

    public function attributes()
    {
        return $this->hasMany(ProjectAttribute::class, 'project_id', 'project_id');
    }
    public function attributes_slug()
    {
        return $this->hasMany(ProjectAttribute::class, 'project_id', 'project_id')->pluck('slug');
    }


    public function suppliers()
    {
         // Filtrar los elementos null
        $suppliers = $this->proposals->pluck('supplier')->groupBy('id');

        // Filtrar los elementos null dentro de cada colección de proveedores
        $suppliers = $suppliers->map(function ($supplierCollection) {
            return $supplierCollection->filter(function ($supplier) {
                return $supplier !== null; // Mantener solo los proveedores que no son null
            });
        });

        // Eliminar las colecciones de proveedores que están vacías
        $suppliers = $suppliers->reject(function ($supplierCollection) {
            return $supplierCollection->isEmpty(); // Eliminar las colecciones que estén vacías
        });
        return $suppliers;
    }

    public function division()
    {
        return $this->hasOne(Division::class, 'id', 'division_id');
    }
}
