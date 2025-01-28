<?php

namespace App\Http\Controllers;

use App\Project;

use App\Proposal;
use App\Typology;
use Carbon\Carbon;
use App\ExportExcel;
use App\ProjectContenido;
use Illuminate\Http\Request;
use App\Exports\InvoicesExport;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;


class ExcelController extends Controller
{
    /**
     * @return \Illuminate\Support\Collection
     */
    public function export($code, $typology_id)
    {

        $filename = time() . '.xlsx';

        $proyecto = Project::where('codigo', $code)->first();
        $division = $proyecto->division;
        $typology = Typology::where('id', $typology_id)->first();

        $suppliers_data = $typology->propuestas_por_typology($proyecto->project_id);

        $optimal_ofert = INF;
        foreach ($suppliers_data as $supplier_data)
        {
            $total = 0;

            foreach ($supplier_data["importe_oferta"] as $aux)
            {
                $total = $total + $aux;
            }
            if ($total < $optimal_ofert)
            {
                $optimal_ofert = $total;
            }
        }

        $propuestas_contenido =  ProjectContenido::where('project_id', $proyecto->project_id)->where('typology_code', $typology_id)->whereHas('propuestas')->with('propuestas.supplier')->get();

        foreach ($propuestas_contenido as $propuestas_contenido)
        {
            $row_typology['coste_maximo_compra'][] = ($propuestas_contenido->pres * ($proyecto->kvalue / 100)) *
                $propuestas_contenido->canpres;
            $row_typology['venta_pec'][] = ($propuestas_contenido->pres * $propuestas_contenido->canpres);
        }
        $row_typology['suma_coste_maximo_compra'][]  =  array_reduce(
            $row_typology['coste_maximo_compra'],
            function ($memo, $numero)
            {
                return $memo + $numero;
            },
            0
        );

        $row_typology['suma_venta_pec'][]  =  array_reduce(
            $row_typology['venta_pec'],
            function ($memo, $numero)
            {
                return $memo + $numero;
            },
            0
        );

        $maximal_diferential = $row_typology["suma_coste_maximo_compra"][0] - $optimal_ofert;

        $approved_supplier = Proposal::leftjoin('project_content', 'supplier_proposal.partida_id', '=', 'project_content.id')->where('supplier_proposal.project_id', $proyecto->project_id)->where('project_content.typology_code', $typology->id)->where('supplier_proposal.approved', 1)->first();
        if ($approved_supplier == null)
        {
            return redirect()->back()->with('error', 'No hay proveedor aprovado por la tipologia seleccionada');
        }

        $exportAction = new ExportExcel;
        $exportAction->project_id = $proyecto->project_id;
        $exportAction->filename = "export_excel/" . $filename;
        $exportAction->upload_by = Auth::id();
        $exportAction->upload_at = Carbon::now();
        $exportAction->save();

        $percentage_mb = (((($division->mb / 100) * $row_typology["suma_coste_maximo_compra"][0])  + ($row_typology["suma_coste_maximo_compra"][0] - $suppliers_data[$approved_supplier->supplier_id]['suma_importe_oferta'][0])) / $row_typology["suma_coste_maximo_compra"][0]) * 100;

        $data = [
            'filename' => $filename,
            'nom_proyecto' => $proyecto->project_name,
            'project_code' => $proyecto->project_code,
            'suppliers_data' => $suppliers_data,
            'typology' => $typology,
            'maximal_purchase' => $row_typology["suma_coste_maximo_compra"][0],
            'venta_pec' => $row_typology["suma_venta_pec"][0],
            'optimal_ofert' => $optimal_ofert,
            'maximal_diferential' => $maximal_diferential,
            'supplier_approved_id' => $approved_supplier->supplier_id,
            'division' => $division,
            'percentage_mb' => $percentage_mb,
            'kobj' => ($proyecto->kvalue / 100),
        ];

        /* Excel::store(new InvoicesExport($data), $filename, 'export_excel'); */
        return Excel::download(new InvoicesExport($data), $filename);
        //return redirect()->route('projects.gestion_proyecto_partidas_tree', $code);
    }
}
