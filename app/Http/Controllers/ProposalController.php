<?php

namespace App\Http\Controllers;

use App\Project;
use App\Proposal;
use App\Supplier;
use App\Typology;
use App\ProposalGlobal;
use App\ProjectContenido;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProposalController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index_old($code)
    {
        /*  $partida_id = array();
        $proposals = Proposal::where('proposal_code', $code)->whereNull('total')->get();
        
        foreach ($proposals as $proposal) {
            array_push($partida_id, $proposal->partida_id);
        };
        $project_contents = ProjectContenido::whereIn('id', $partida_id)->get();
        $partida_items = ProjectContenido::whereIn('parent_id', $partida_id)->get();

        return view('proposal.index',  compact('proposals', 'project_contents', 'partida_items')); */
        $partida_id = array();
        $proposals = Proposal::where('proposal_code', $code)->whereNull('total')->get();
        $project_id = Proposal::where('proposal_code', $code)->pluck('project_id')->first();

        foreach ($proposals as $proposal)
        {
            array_push($partida_id, $proposal->partida_id);
            $project_id = $proposal->project_id;
        };
        /* $project_contents = ProjectContenido::whereIn('id', $partida_id)->get();
        $partida_items = ProjectContenido::whereIn('parent_id', $partida_id)->get(); */

        $partidas_childs = array();

        $proyecto = Project::where('project_id', $project_id)->first();
        $contenido_proyecto = ProjectContenido::whereIn('id', $partida_id)->get()->toTree();

        $contenido_proyecto_partida = ProjectContenido::whereIn('id', $partida_id)->get();
        foreach ($contenido_proyecto_partida as $cont_part)
        {
            $childs = $cont_part->descendants;
            $partidas_childs[$cont_part->id] = $childs;
        }




        $arr_class_tr = [
            'capitulo' => 'bg-blue-lt',
            'subcapitulo' => 'bg-azure-lt',
            'partida' => 'bg-orange-lt',
            'subpartida' => 'bg-yellow-lt',
            'descrip' => ' text-muted fs-6 lh-sm',
            'material' => ' text-muted fs-6 lh-sm',
            'mano-de-obra' => ' text-muted fs-6 lh-sm',
            'maquinaria' => ' text-muted fs-6 lh-sm',
            'totales' => ' text-success fs-6 lh-sm',
            'altres' => ' text-muted fs-6 lh-sm',
            'otros' => ' text-muted fs-6 lh-sm'
        ];

        $arr_class_badge = [
            'capitulo' => 'bg-blue-lt fs-6 lh-sm',
            'subcapitulo' => 'bg-azure-lt fs-6 lh-sm ',
            'partida' => 'bg-orange-lt  fs-6 lh-sm',
            'subpartida' => 'bg-yellow-lt  fs-6 lh-sm',
            'descrip' => 'bg-cyan-lt fs-6 lh-sm',
            'material' => 'bg-light  text-muted fs-6 lh-sm',
            'mano-obra' => 'bg-light  text-muted fs-6 lh-sm',
            'mano-de-obra' => 'bg-light  text-muted fs-6 lh-sm',
            'maquinaria' => 'bg-light  text-muted fs-6 lh-sm',
            'totales' => 'bg-green-lt fs-6 lh-sm',
            'altres' => 'bg-light  text-muted fs-6 lh-sm',
            'otros' => ' text-muted fs-6 lh-sm'
        ];

        $tipos = ProjectContenido::where('project_id', $project_id)->select('tipo_content')->distinct()->get()->pluck('tipo_content');
        $tipologies = Typology::orderBy('name')->get()->pluck('name', 'id');
        $tipologies->prepend(
            '_____________ Seleccionar _____________',
            ''
        );

        return view('proposal.index', compact('proyecto', 'tipologies', 'contenido_proyecto', 'arr_class_tr', 'arr_class_badge', 'tipos', 'partidas_childs', 'proposals'));
    }



    public function index($code)
    {
        $expl_code = explode('_', $code);
        $supplier_code = $expl_code[0];
        $project_code = $expl_code[1];

        $proyecto = Project::where('codigo', $project_code)->first();
        if (!$proyecto) abort(403);
        if ($proyecto->count() == 0) abort(403);
        $supplier = Supplier::where('code', $supplier_code)->first();
        if ($supplier->count() == 0) abort(403);

        $partida_id = array();
        //->whereNull('total')
        $proposals = Proposal::where('project_id', $proyecto->project_id)->where('supplier_id', $supplier->id)->orderBy('sended_at', 'asc')->get();
        //  if($proposals->count() == 0)abort(403); 
        $proposals_old = Proposal::where('project_id', $proyecto->project_id)->where('supplier_id', $supplier->id)->select('supplier_id', 'total', 'supplier_id')->whereNotNull('total')->count();

        $estatus_proposals = [
            'presupuestos_total' => $proposals->count(),
            'presupuestos_enviadas' => $proposals_old,
            'presupuestos_pendientes' => $proposals->count() - $proposals_old,

        ];

        $arr_class_tr = [
            'capitulo' => 'bg-blue-lt',
            'subcapitulo' => 'bg-azure-lt',
            'partida' => 'bg-orange-lt',
            'subpartida' => 'bg-yellow-lt',
            'descrip' => ' text-muted fs-6 lh-sm',
            'material' => ' text-muted fs-6 lh-sm',
            'mano-de-obra' => ' text-muted fs-6 lh-sm',
            'maquinaria' => ' text-muted fs-6 lh-sm',
            'totales' => ' text-success fs-6 lh-sm',
            'altres' => ' text-muted fs-6 lh-sm',
            'otros' => ' text-muted fs-6 lh-sm'
        ];

        $arr_class_badge = [
            'capitulo' => 'bg-blue-lt fs-6 lh-sm',
            'subcapitulo' => 'bg-azure-lt fs-6 lh-sm ',
            'partida' => 'bg-orange-lt  fs-6 lh-sm',
            'subpartida' => 'bg-yellow-lt  fs-6 lh-sm',
            'descrip' => 'bg-cyan-lt fs-6 lh-sm',
            'material' => 'bg-light  text-muted fs-6 lh-sm',
            'mano-obra' => 'bg-light  text-muted fs-6 lh-sm',
            'mano-de-obra' => 'bg-light  text-muted fs-6 lh-sm',
            'maquinaria' => 'bg-light  text-muted fs-6 lh-sm',
            'totales' => 'bg-green-lt fs-6 lh-sm',
            'altres' => 'bg-light  text-muted fs-6 lh-sm',
            'otros' => ' text-muted fs-6 lh-sm'
        ];


        //  $tipos = ProjectContenido::where('project_id', $project_id)->select('tipo_content')->distinct()->get()->pluck('tipo_content');
        $tipologies = Typology::orderBy('name')->get()->pluck('name', 'id');
        $tipologies->prepend('_____________ Seleccionar _____________', '');

        return view('proposal.index', compact('proyecto', 'supplier', 'tipologies', 'arr_class_tr', 'arr_class_badge', 'proposals', 'proposals_old', 'estatus_proposals'));
    }



    public function update_proposal_supplier(Request $request)
    {
        $proyecto = Project::where('codigo', $request->prjSel)->first();
        $proposal = Proposal::where('project_id', $proyecto->project_id)->where('supplier_id', $request->scode)->where('id', $request->rowSel)->first();

        return view('proposal.partials.form', compact('proposal', 'proyecto'));
    }



    public function update_action(Request $request)
    {

        $proyecto = Project::where('codigo', $request->get('project_code'))->first();
        if (!$proyecto) abort(403);

        $proposal = Proposal::where('project_id', $proyecto->project_id)->where('supplier_id', $request->scode)->where(
            'proposal_code',
            $request->id
        )->first();


        $proposal->total = floatval($request->get('total'));
        $proposal->comment = $request->get('comment');
        $proposal->filled_at = now();
        $proposal->save();

        if ($request->has('file_url_global'))
        {
            $file = $request->file('file_url_global');
            $filename =  'proposals';
            $path = Storage::disk('local')->put($filename, $file);
            $proposal->file_url = $path;
            $proposal->save();
        }


        return redirect()->back()->with('success', 'Propuesta para <b><u>' . $proposal->partida->resumen . '</u></b> modificada con éxito');
    }


    public function store_all(Request $request)
    {



        $proyecto = Project::where('codigo', $request->get('project_code'))->first();
        if (!$proyecto) abort(403);

        $proposal_global = new ProposalGlobal;
        $proposal_global->project_id = $request->get('project_id');
        $proposal_global->supplier_id = $request->get('supplier_id');
        $proposal_global->comment = $request->get('comment');
        $proposal_global->filled_at = now();
        $proposal_global->save();

        if ($request->has('file_url_global'))
        {
            $file = $request->file('file_url_global');
            $filename =  'proposals';
            $path = Storage::disk('local')->put($filename, $file);
            $proposal_global->file_url = $path;
            $proposal_global->save();
        }


        return redirect()->route('proposal.landing', $request->project_send_code)->with('success', 'Propuesta global enviada');
    }













    public function store(Request $request)
    {
        $request->validate([
            'total' => 'required'
        ]);
        $proposal = Proposal::where('id', $request->id)->where('proposal_code', $request->code)->where('project_id', $request->project)->first();
        if (!$proposal) abort(403);
        $proposal->total = floatval($request->get('total'));
        $proposal->comment = $request->get('comment');
        $proposal->filled_at = now();
        $proposal->save();

        if ($request->has('file_url'))
        {
            $file = $request->file('file_url');
            $filename =  'proposals';
            $path = Storage::disk('local')->put($filename, $file);
            $proposal->file_url = $path;
            $proposal->update();
        }
        return redirect()->route('proposal.landing', $request->project_send_code);
    }
}
