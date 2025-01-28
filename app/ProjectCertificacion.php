<?php

namespace App;

use Illuminate\Database\Eloquent\Model;


class ProjectCertificacion extends Model
{

    protected $table = 'project_certificados';
    protected $fillable = [
        'id', 'project_id', 'mes_cert', 'ventas', 'gastos', 'total'
    ];
}
