<?php

namespace App;

use App\Project;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Typology extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'id', 'typology_code', 'name', 'tipo'
    ];
    public function suppliers()
    {
        return $this->belongsToMany(Supplier::class, 'typology_supplier')->withPivot('supplier_priority', 'id')->orderBy('supplier_priority', 'asc');
    }


    public function tipologia_aprox($code)
    {
        return '-- ' . $code;
    }


    public function tipo_subpartida()
    {
        return $this->hasOne(TipoContenido::class, 'id', 'tipo');
    }




    public function propuestas_por_typology($project)
    {
        // $propuestas_contenido =  ProjectContenido::where('project_id',$project)->where('typology_code',45)->whereHas('propuestas')->with('propuestas.supplier')->get();
        $propuestas_contenido =  ProjectContenido::where('project_id', $project)->where('typology_code', $this->id)->whereHas('propuestas')->with('propuestas.supplier')->get();
        $project = Project::find($project);
        //return $propuestas_contenido;
        // dd($propuestas_contenido);
        $propuestas_proveedor = [];
        $row_provedor = [];
        foreach ($propuestas_contenido as $partida)
        {
            foreach ($partida->propuestas as $propuesta)
            {
				//HACEMOS VALIDACION QUE SUPPLIER TODAVIA EXISTE, YA QUE SE BORRAN PERO QUEDAN RELACIONADOS CON PROPUESTA
                if($propuesta->supplier)
                {
                	$propuestas_proveedor[$propuesta->supplier_id][] = $propuesta;
                	$row_provedor[$propuesta->supplier_id]['supplier_id'] = $propuesta->supplier->id;
                	$row_provedor[$propuesta->supplier_id]['name'] = $propuesta->supplier->name;
                	$row_provedor[$propuesta->supplier_id]['partida_id'] = $propuesta->partida_id;
                	$row_provedor[$propuesta->supplier_id]['approved'] = $propuesta->approved;
                	$row_provedor[$propuesta->supplier_id]['project_id'] = $propuesta->project_id;
                	$row_provedor[$propuesta->supplier_id]['typology_id'] = $partida->typology_code;
				}
            }
        }

        foreach ($propuestas_proveedor as $key => $proveedor_data)
        {

            foreach ($proveedor_data as $value)
            {
                //  dd($value->partida); 
                $row_provedor[$value->supplier_id]['coste_estudio'][]  = $value->partida->obj * $value->partida->canpres;
                $row_provedor[$value->supplier_id]['importe_oferta'][]  = $value->total * $value->partida->canpres;

                $row_provedor[$value->supplier_id]['coste_maximo_compra'][] = ($value->partida->pres * ($project->kvalue / 100)) * $value->partida->canpres;
                $row_provedor[$value->supplier_id]['venta_pec'][] = ($value->partida->pres * $value->partida->canpres);
                /*  $row_provedor[$value->supplier_id]['importe_solicitado'][]  = $value->partida->impobj;
                $row_provedor[$value->supplier_id]['importe_max_venta'][]  = $value->partida->imppres;
                $row_provedor[$value->supplier_id]['importe_max_compra'][]  = $value->partida->imppres * ($project->kvalue / 100);
                $row_provedor[$value->supplier_id]['importe_total'][]  = $value->total * $value->partida->canpres; */
            }

            $row_provedor[$value->supplier_id]['suma_coste_estudio'][]  =  array_reduce(
                $row_provedor[$value->supplier_id]['coste_estudio'],
                function ($memo, $numero)
                {
                    return $memo + $numero;
                },
                0
            );

            $row_provedor[$value->supplier_id]['suma_importe_oferta'][]  =  array_reduce(
                $row_provedor[$value->supplier_id]['importe_oferta'],
                function ($memo, $numero)
                {
                    return $memo + $numero;
                },
                0
            );

            $row_provedor[$value->supplier_id]['suma_coste_maximo_compra'][]  =  array_reduce(
                $row_provedor[$value->supplier_id]['coste_maximo_compra'],
                function ($memo, $numero)
                {
                    return $memo + $numero;
                },
                0
            );

            $row_provedor[$value->supplier_id]['suma_venta_pec'][]  =  array_reduce(
                $row_provedor[$value->supplier_id]['venta_pec'],
                function ($memo, $numero)
                {
                    return $memo + $numero;
                },
                0
            );

            /*  $row_provedor[$value->supplier_id]['suma_importe_solicitado'][]  =  array_reduce($row_provedor[$value->supplier_id]['importe_solicitado'],  function ($memo, $numero)
            {
                return $memo + $numero;
            }, 0);

            $row_provedor[$value->supplier_id]['suma_importe_total'][]  =  array_reduce($row_provedor[$value->supplier_id]['importe_total'],  function ($memo, $numero)
            {
                return $memo + $numero;
            }, 0);

            $row_provedor[$value->supplier_id]['suma_importe_max_venta'][]  =  array_reduce($row_provedor[$value->supplier_id]['importe_max_venta'],  function ($memo, $numero)
            {
                return $memo + $numero;
            }, 0);

            $row_provedor[$value->supplier_id]['suma_importe_max_compra'][]  =  array_reduce($row_provedor[$value->supplier_id]['importe_max_compra'],  function ($memo, $numero)
            {
                return $memo + $numero;
            }, 0); */

            $suma_importe_oferta = $row_provedor[$value->supplier_id]['suma_importe_oferta'][0];
            $suma_coste_estudio = $row_provedor[$value->supplier_id]['suma_coste_estudio'][0];
            $suma_coste_maximo_compra = $row_provedor[$value->supplier_id]['suma_coste_maximo_compra'][0];
            $suma_venta_pec = $row_provedor[$value->supplier_id]['suma_venta_pec'][0];
            /* $suma_importe_solicitado = $row_provedor[$value->supplier_id]['suma_importe_solicitado'][0];
            $suma_importe_total = $row_provedor[$value->supplier_id]['suma_importe_total'][0];*/
            $dif_respect_estudio = 0;
            $dif_coste_estudio = 0;
            $dif_coste_max_compra = 0;
            $dif_s_venta = 0;
            if ($suma_importe_oferta > 0)
            {
                $dif_coste_estudio = $suma_coste_estudio - $suma_importe_oferta;
            }
            if ($suma_importe_oferta < $suma_coste_estudio) $dif_respect_estudio = 1 - ($suma_importe_oferta / $suma_coste_estudio);
            if ($suma_importe_oferta > $suma_coste_estudio) $dif_respect_estudio = -1 + ($suma_coste_estudio / $suma_importe_oferta);
            if ($suma_importe_oferta > 0)
            {
                $dif_coste_max_compra = $suma_coste_maximo_compra - $suma_importe_oferta;
            }
            if ($suma_importe_oferta < $suma_coste_maximo_compra)
            {
                $dif_porc_coste_max_compra = 1 - ($suma_importe_oferta / $suma_coste_maximo_compra);
            }
            if ($suma_importe_oferta > $suma_coste_maximo_compra)
            {
                $dif_porc_coste_max_compra = 1 - ($suma_importe_oferta / $suma_coste_maximo_compra);
            }
            if ($suma_importe_oferta > 0)
            {

                $dif_s_venta = $suma_venta_pec - $suma_importe_oferta;
            }

            /* $row_provedor[$value->supplier_id]['dif_imp_respect_estudio'][]  =  $suma_importe_total - $suma_importe_solicitado; */
            $row_provedor[$value->supplier_id]['dif_coste_estudio'][]  = $dif_coste_estudio;
            $row_provedor[$value->supplier_id]['dif_porc_respect_estudio'][]  = $dif_respect_estudio * 100;
            $row_provedor[$value->supplier_id]['dif_coste_max_compra'][]  = $dif_coste_max_compra;
            $row_provedor[$value->supplier_id]['dif_porc_coste_max_compra'][]  = $dif_porc_coste_max_compra * 100;
            $row_provedor[$value->supplier_id]['dif_s_venta'][]  = $dif_s_venta;
            $row_provedor[$value->supplier_id]['dif_per_s_venta'][]  = ($dif_s_venta / $suma_venta_pec) * 100;
            $row_provedor[$value->supplier_id]['k_real'][]  = $suma_importe_oferta / $suma_venta_pec;

            /* $row_provedor[$value->supplier_id]['dif_eur_coste_max_compra'][]  = ''; */





            //31865 
            //20599

        }
        //  dd($row_provedor);
        return $row_provedor;


        $propuestas_row = [];
        $total_acum_solicitado = 0;
        $total_acum_total = 0;
        foreach ($propuestas_contenido as $typology_propuesta)
        {

            foreach ($typology_propuesta->propuestas as $propuesta)
            {
                //    dd($typology_propuesta->propuestas ); 
                // $propuestas_row[$propuesta->supplier_id]['name'][]=  $propuesta->supplier->name ;
                // $propuestas_row[$propuesta->supplier_id]['total'][]=  $propuesta->total ?? 0;
                // $propuestas_row[$propuesta->supplier_id]['solicitado'][]= $total_acum_solicitado + $typology_propuesta->impobj ?? 0;

                $total_acum_solicitado += $typology_propuesta->impobj ?? 0;
                $total_acum_total += $propuesta->total ?? 0;
            }

            $propuestas_row[$propuesta->supplier_id]['name'][] =  $propuesta->supplier->name;
            $propuestas_row[$propuesta->supplier_id]['total'][] =  $total_acum_total;
            $propuestas_row[$propuesta->supplier_id]['solicitado'][] = $total_acum_solicitado;
        }
        $total_suma = 0;
        $solicitado_suma = 0;
        foreach ($propuestas_row as $key => $value)
        {
            foreach ($value['total'] as  $total_value)
            {
                $total_suma += $total_value;
            }
            $propuestas_row[$key]['total_sum'][] = $total_suma;
            foreach ($value['solicitado'] as  $solicitado_value)
            {
                $solicitado_suma += $solicitado_value;
            }
            $propuestas_row[$key]['solicitado_sum'][] = $solicitado_suma;
        }



        //  dd($propuestas_row);
        return $propuestas_row;
    }
}
