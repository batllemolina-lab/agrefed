<?php

namespace App\Http\Controllers;

use DataTables;
use App\Project;
use App\Division;
use App\ItemTree;
use App\Proposal;
use App\Supplier;
use App\Typology;
use App\Technical;
use Carbon\Carbon;
use App\UploadExcel;
use Ramsey\Uuid\Uuid;
use App\ProjectBalance;
use App\ProposalGlobal;
use App\Jobs\ParseExcel;
use App\ProjectSnapshot;
use Carbon\CarbonPeriod;
use App\ProjectAttribute;
use App\ProjectContenido;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\ProjectCertificacion;
use App\ProjectContenidoDescrip;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Spatie\SimpleExcel\SimpleExcelReader;

class ProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index($estado = 1, Request $request)
    {
        $proyectos = Project::get();
        return view('projects.index',  compact('proyectos'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $divisions = Division::all()->pluck('division_name', 'id');
        $technical = Technical::all()->pluck('name', 'id');
        return view('projects.create', compact('divisions', 'technical'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {

        set_time_limit(300);

        //Validacion de los datos del formulario
        $request->validate([
            'project_code' => 'required',
            'project_name' => 'required',
            'kvalue' => 'required|integer|between:0,100',
            'copy_emails' => [
                'nullable',
                'regex:/^([a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,6})(;([a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,6}))*$/',
                'max:490',
            ],
        ], [
            'kvalue.between' => "El valor de kvalue debe estar entre 0 y 100",
            'copy_emails.regex' => 'El formato de los correos electrónicos no es válido (asegúrese de que estén separados por punto y coma y que cada correo tenga un formato correcto)',
            'copy_emails.max' => 'El campo de correos electrónicos no puede exceder los 490 caracteres',
        ]);

        ///guarda archivo excel 
        if ($request->has('excelpresto'))
        {
            $file = $request->file('excelpresto');
            $filename =  'excels';
            $pathxls = Storage::disk('local')->put($filename, $file);
            $file_xls = storage_path() . '/app/' . $pathxls;
        }
        else
        {

            return redirect()->back()->with('error', 'No se ha cargado el contenido en el archivo excel');
        }

        ///guarda archivo excel completo
        if ($request->has('excelcompleto'))
        {
            $file_excelcompleto = $request->file('excelcompleto');
            $filename_excelcompleto =  'excels_desc';
            $pathxls_excelcompleto = Storage::disk('local')->put($filename_excelcompleto, $file_excelcompleto);
            $file_xls_excelcompleto = storage_path() . '/app/' . $pathxls_excelcompleto;
        }

        ///creamos lamada a collection
        $rows = SimpleExcelReader::create($file_xls);

        //extraemos cabecera para nombre y código interno
        $elements = $rows->noHeaderRow()->getRows()->all(); //->take(3)
        $number = count($elements);

        //creamos proyecto y guardamos nombre y codigo interno
        $newProject = new Project; //::create($request->all());
        // $newProject->project_code = Str::slug($header_excel[0][0]) ?? '';
        // $newProject->project_name = ($header_excel[0][0]) ?? '';
        $newProject->project_code = $request->project_code;
        $newProject->project_name = $request->project_name;
        $newProject->company_name = $request->company_name ?? '';
        $newProject->division_id = $request->division_id;
        $newProject->project_starts = $request->project_starts;
        $newProject->project_ends = $request->project_ends;
        $newProject->offer_expiration_date = $request->offer_expiration_date;
        $newProject->budget = $request->budget;
        $newProject->contact_person = $request->contact_person;
        $newProject->contact_email = $request->contact_email;
        $newProject->technical_id = $request->technical_id;
        $newProject->kvalue = $request->kvalue;
        $newProject->copy_emails = $request->copy_emails;



        $uuid = Uuid::uuid4();
        $newProject->codigo = $uuid->toString();
        $newProject->save();

        //id del proyecto que usaremos en adelante
        $projectID = $newProject->project_id;

        if ($request->tipo_contrato)
        {
            $reset_attr = ProjectAttribute::where('grupo', 'tipo_contrato')->where('project_id', $newProject->id)->delete();
            foreach ($request->tipo_contrato as $tipo_contrato)
            {
                $add_attr = new ProjectAttribute;
                $add_attr->grupo = 'tipo_contrato';
                $add_attr->slug = Str::slug($tipo_contrato);
                $add_attr->name = $tipo_contrato;
                $add_attr->project_id = $newProject->id;
                $add_attr->save();
            }
        }

        if ($request->tipo_obra)
        {
            $reset_attr = ProjectAttribute::where('grupo', 'tipo_obra')->where('project_id', $newProject->id)->delete();
            foreach ($request->tipo_obra as $tipo_obra)
            {
                $add_attr = new ProjectAttribute;
                $add_attr->grupo = 'tipo_obra';
                $add_attr->slug = Str::slug($tipo_obra);
                $add_attr->name = $tipo_obra;
                $add_attr->project_id = $newProject->id;
                $add_attr->save();
            }
        }

        if ($request->caracteristicas)
        {
            $reset_attr = ProjectAttribute::where('grupo', 'caracteristicas')->where('project_id', $newProject->id)->delete();
            foreach ($request->caracteristicas as $caracteristicas)
            {
                $add_attr = new ProjectAttribute;
                $add_attr->grupo = 'caracteristicas';
                $add_attr->slug = Str::slug($caracteristicas);
                $add_attr->name = $caracteristicas;
                $add_attr->project_id = $newProject->id;
                $add_attr->save();
            }
        }

        $content = '';
         //guarda histórico del upload
         if (isset($file_xls))
         {
             $uploadAction = new UploadExcel;
             $uploadAction->project_id = $projectID;
             $uploadAction->filename = $pathxls;
             $uploadAction->upload_by = Auth::id();
             $uploadAction->upload_at = Carbon::now();
             $uploadAction->tipo_excel = 'datos';
             $uploadAction->save();
             $uploadActionID = $uploadAction->id;
 
             $content = 'ok';
             //$this->revision_contenido_proyecto($newProject->codigo);
         }
 
         //guarda histórico del upload
         if (isset($file_xls_excelcompleto))
         {
             $uploadAction = new UploadExcel;
             $uploadAction->project_id = $projectID;
             $uploadAction->filename = $pathxls_excelcompleto;
             $uploadAction->upload_by = Auth::id();
             $uploadAction->upload_at = Carbon::now();
             $uploadAction->tipo_excel = 'descrip';
             $uploadAction->save();
             $uploadActionID = $uploadAction->id;
 
            $this->revision_descripciones_proyecto($newProject->codigo);
         }
 
        $message = 'Proyecto ' . $newProject->project_name . ' creado correctamente';
    
        $number_a_mostrar = $number - 13;

        if ($request->hasFile('excelpresto') && $request->file('excelpresto')->isValid()) {
           $message .= ', archivos adjuntos, cargando ' .$number_a_mostrar . ' objetos .... No cerrar ventana hasta que termine la descarga';
        }
    
        $code = $newProject->codigo;
      
        return redirect()->route('projects.index', ['estado' => 1])->with('success', $message)->with('content', $content)->with('code', $code)->with('number', $number);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * 
     * @return \Illuminate\Http\Response
     */
    public function edit($code)
    {
        $divisions = Division::all()->pluck('division_name', 'id');
        $technical = Technical::all()->pluck('name', 'id');
        $project = Project::where('codigo', $code)->first();



        return view('projects.edit', compact('project', 'divisions', 'technical'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $project_id)
    {
        //Validacion de los datos del formulario
        $request->validate([
            'project_code' => 'required',
            'project_name' => 'required',
            'kvalue' => 'required|integer|between:0,100',
            'copy_emails' => [
                'nullable',
                'regex:/^([a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,6})(;([a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,6}))*$/',
                'max:490',
            ],
        ], [
            'kvalue.between' => "El valor de kvalue debe estar entre 0 y 100",
            'copy_emails.regex' => 'El formato de los correos electrónicos no es válido (asegúrese de que estén separados por punto y coma y que cada correo tenga un formato correcto)',
            'copy_emails.max' => 'El campo de correos electrónicos no puede exceder los 490 caracteres',
        ]);

        /* $kvalue = $request->get('kvalue'); */

        $project = Project::where('project_id', $project_id)->first();
        $project->project_code = $request->get('project_code');
        $project->project_name = $request->get('project_name');
        $project->budget = $request->get('budget');
        $project->company_name = $request->get('company_name');
        $project->contact_person = $request->get('contact_person');
        $project->contact_email = $request->get('contact_email');
        $project->division_id = $request->get('division_id');
        $project->technical_id = $request->get('technical_id');
        $project->project_starts = $request->get('project_starts');
        $project->kvalue = $request->get('kvalue');
        $project->project_ends = $request->get('project_ends');
        $project->offer_expiration_date = $request->get('offer_expiration_date');
        $project->copy_emails = $request->get('copy_emails');
        $project->save();

        if ($request->tipo_contrato)
        {
            $reset_attr = ProjectAttribute::where('grupo', 'tipo_contrato')->where('project_id', $project->project_id)->delete();
            foreach ($request->tipo_contrato as $tipo_contrato)
            {
                $add_attr = new ProjectAttribute;
                $add_attr->grupo = 'tipo_contrato';
                $add_attr->slug = Str::slug($tipo_contrato);
                $add_attr->name = $tipo_contrato;
                $add_attr->project_id = $project->project_id;
                $add_attr->save();
            }
        }

        if ($request->tipo_obra)
        {
            $reset_attr = ProjectAttribute::where('grupo', 'tipo_obra')->where('project_id', $project->project_id)->delete();
            foreach ($request->tipo_obra as $tipo_obra)
            {
                $add_attr = new ProjectAttribute;
                $add_attr->grupo = 'tipo_obra';
                $add_attr->slug = Str::slug($tipo_obra);
                $add_attr->name = $tipo_obra;
                $add_attr->project_id = $project->project_id;
                $add_attr->save();
            }
        }

        if ($request->caracteristicas)
        {
            $reset_attr = ProjectAttribute::where('grupo', 'caracteristicas')->where('project_id', $project->project_id)->delete();
            foreach ($request->caracteristicas as $caracteristicas)
            {
                $add_attr = new ProjectAttribute;
                $add_attr->grupo = 'caracteristicas';
                $add_attr->slug = Str::slug($caracteristicas);
                $add_attr->name = $caracteristicas;
                $add_attr->project_id = $project->project_id;
                $add_attr->save();
            }
        }




        ///guarda archivo excel
        if ($request->file('excelpresto'))
        {
            $file = $request->file('excelpresto');
            $filename =  'excels';
            $pathxls = Storage::disk('local')->put($filename, $file);
            $file_xls = storage_path() . '/app/' . $pathxls;

            //guarda histórico del upload
            $uploadAction = new UploadExcel;
            $uploadAction->project_id = $project->project_id;
            $uploadAction->filename = $pathxls;
            $uploadAction->upload_by = Auth::id();
            $uploadAction->upload_at = Carbon::now();
            $uploadAction->tipo_excel = 'datos';
            $uploadAction->save();
            $this->revision_contenido_proyecto($project->codigo);
        }

        ///guarda archivo excel completo
        if ($request->file('excelcompleto'))
        {
            $file_excelcompleto = $request->file('excelcompleto');
            $filename_excelcompleto =  'excels_desc';
            $pathxls_excelcompleto = Storage::disk('local')->put($filename_excelcompleto, $file_excelcompleto);
            $file_xls_excelcompleto = storage_path() . '/app/' . $pathxls_excelcompleto;

            //guarda histórico del upload
            $uploadAction = new UploadExcel;
            $uploadAction->project_id = $project->project_id;
            $uploadAction->filename = $pathxls_excelcompleto;
            $uploadAction->upload_by = Auth::id();
            $uploadAction->upload_at = Carbon::now();
            $uploadAction->tipo_excel = 'descrip';
            $uploadAction->save();
            $this->revision_descripciones_proyecto($project->codigo);
        }



        $message = 'Proyecto ' . $project->project_name . ' actualizado correctamente';
    
        if ($request->hasFile('excelcompleto') && $request->file('excelcompleto')->isValid()) {
            $message .= ', archivos adjuntos cargados';
        }
    
        return redirect()->route('projects.index', ['estado' => 1])->with('success', $message);


        
    }




    public function revision_descripciones_proyecto($code)
    {
        $project = Project::where('codigo', $code)->first();

        $uploaded_action = $project->historico_descrip->first();
        $file_xls = storage_path() . '/app/' . $uploaded_action->filename;

        $rows = SimpleExcelReader::create($file_xls);
        // dd($partidas_proyectos);
        ///saltamos 3 rows de la collection del excel para obtener todo el contenido
        $content_rows = $rows->noHeaderRow()->getRows()->skip(3)->all();
        $cont_key = 3;
        foreach ($content_rows as $key => $value)
        {
            if ($value[1] == 'Partida')
            {
                $cont_key_Add = $cont_key + 1;
                $arr_datos_partida[$value[0]] = $content_rows[$cont_key_Add][3];
            }
            $cont_key++;
        }

        foreach ($project->partidas as  $partida)
        {

            if (isset($arr_datos_partida[$partida->codeproyect]))
            {

                $datos_descrip = ProjectContenidoDescrip::where('project_id', $project->project_id)->where('content_id', $partida->id)->first();

                if (!isset($datos_descrip) || $datos_descrip->count() == 0) $datos_descrip = new ProjectContenidoDescrip;

                $datos_descrip->project_id = $project->project_id;
                $datos_descrip->content_id = $partida->id;
                $datos_descrip->descripcion = $arr_datos_partida[$partida->codeproyect];
                $datos_descrip->save();
            }
        }



        foreach ($project->subpartidas as  $subpartida)
        {
            if (isset($arr_datos_partida[$subpartida->codeproyect]))
            {

                $datos_descrip = ProjectContenidoDescrip::where('project_id', $project->project_id)->where('content_id', $subpartida->id)->first();

                if (!isset($datos_descrip) || $datos_descrip->count() == 0) $datos_descrip = new ProjectContenidoDescrip;

                $datos_descrip->project_id = $project->project_id;
                $datos_descrip->content_id = $subpartida->id;
                $datos_descrip->descripcion = $arr_datos_partida[$subpartida->codeproyect];
                $datos_descrip->save();
            }
        }
    }



    public function revision_contenido_proyecto($code)
    {

        $project = Project::where('codigo', $code)->first();

        $uploaded_action = $project->historico->first();
        $file_xls = storage_path() . '/app/' . $uploaded_action->filename;
        $rows = SimpleExcelReader::create($file_xls);


        ///saltamos 12 rows de la collection del excel para obtener todo el contenido
        // $content_rows_raw = $rows->noHeaderRow()->getRows()->all();

        $content_rows = $rows->noHeaderRow()->getRows()->skip(0)->all();


        ///variables iniciales para itinerar
        $rowCont = 0;
        $parent = null;
        $parent_old = null;
        $tipo_acum = null;
        $capitulo_acum = null;
        $capitulo_id_acum = null;
        $subcapitulo_id_acum = null;
        $partida_id_acum = null;
        $id_anterior = null;
        $tipo_content_old = null;
        $anterior = null;
        $espero_capitulo = null;

        //id del proyecto que usaremos en adelante
        $projectID = $project->project_id;


        $project_content = ProjectContenido::where('project_id', $projectID)->get();


        foreach ($content_rows as  $i => $rowProperties)
        {

            $insertRow_check = $project_content->where('codeproyect', $rowProperties[0])
                ->where('nat', $rowProperties[1])
                ->where('orden', $rowCont)
                ->where('resumen', $rowProperties[3])
                // ->where('canobj',  number_format(floatval($rowProperties[4]),2))
                // ->where('obj',  number_format(floatval($rowProperties[5]),2))
                // ->where('impobj',  number_format(floatval($rowProperties[6]),2))
                // ->where('canpres',  number_format(floatval($rowProperties[7]),2))
                // ->where('pres',  number_format(floatval($rowProperties[8]),2))
                // ->where('imppres', floatval($rowProperties[9]))
                ->where('historico_upload',  $uploaded_action->id)
                ->first();

            if ($insertRow_check)
            {
            }
            else
            {

                // echo '<li>ADD : '. $rowCont.' '.$rowProperties[0].' - '.$rowProperties[1].' - '.$rowProperties[2].' - '.$rowProperties[3].' - '.$rowProperties[4].'   histup'.$uploaded_action->id.' </li> '; 

                $insertRow = new ProjectContenido;
                $insertRow->project_id = $projectID;
                $insertRow->parent_id = $parent;
                $insertRow->historico_upload = $uploaded_action->id;
                $insertRow->codeproyect = $rowProperties[0];
                $insertRow->nat = $rowProperties[1]; //nat
                $insertRow->unidad_type = $rowProperties[2]; //codigo
                $insertRow->resumen = $rowProperties[3]; //resumen
                $insertRow->canobj =  floatval($rowProperties[4] ?? 0); //canobj',
                $insertRow->obj =  floatval($rowProperties[5] ?? 0); //'obj', 
                $insertRow->impobj =  floatval($rowProperties[6] ?? 0); //'impobj',

                // $insertRow->canpres =  floatval($rowProperties[7] ?? 0); //'canpres',
                // $insertRow->pres =  floatval($rowProperties[8] ?? 0); //'pres',
                // $insertRow->imppres =  floatval($rowProperties[9] ?? 0); //'imppres','

                $insertRow->canpres =  floatval($rowProperties[13] ?? 0); //'canpres',
                $insertRow->pres =  floatval($rowProperties[14] ?? 0); //'pres',
                $insertRow->imppres =  floatval($rowProperties[15] ?? 0); //'imppres','

                $insertRow->orden = $rowCont;
                $insertRow->save();


                switch ($rowProperties[1])
                {
                    case 'Capítol':
                    case 'Capítulo':

                        if ($content_rows[$i + 1][1] == 'Capítulo' or $content_rows[$i + 1][1] == 'Capítol')
                        {

                            $tipo_acum = 'capitulo';
                            // $parent_old = $insertRow->id;
                            $insertRow->tipo_content = $tipo_acum;
                            $insertRow->parent_id = null;
                            $insertRow->save();

                            $capitulo_id_acum = $insertRow->id;

                            //nested
                            $insertRow->makeRoot()->save();
                        }
                        else
                        {
                            $tipo_acum = 'subcapitulo';
                            $insertRow->tipo_content = $tipo_acum;
                            $insertRow->parent_id = $capitulo_id_acum;
                            $insertRow->save();

                            $subcapitulo_id_acum = $insertRow->id;
                        }
                        break;


                    case 'Partida':
                        
                        if ($content_rows[$i - 1][1] == '' and $content_rows[$i - 2][1] == 'Partida') $tipo_acum = 'subpartida';
                        else $tipo_acum = 'partida';
                           
                        
                        $indice_test1 = $i -1;
                        $indice_test2 = $i-2;

                        $typology_subpartida_subcontrata = null;

                        $insertRow->tipo_content = $tipo_acum;
                        $insertRow->parent_id = $subcapitulo_id_acum;
                        $insertRow->save();
                        $partida_id_acum = $insertRow->id;

                        $code_search_arr[] = substr($rowProperties[0], 0, 5);
                        $code_search_arr[] = substr($rowProperties[0], 0, 4);
                        $code_search_arr[] = substr($rowProperties[0], 0, 3);
                        $code_search_arr[] = substr($rowProperties[0], 0, 2);
                        foreach ($code_search_arr as $code_search)
                        {
                            //Check codigos tipologías 
                            $typologies = Typology::where('tipo', 1)->where('typology_code', 'LIKE', '%' . $code_search . '%')->get();
                            if ($typologies->count() > 0)
                            {
                                $insertRow->typology_code = $typologies[0]->id;
                                $insertRow->save();
                            }

                             //Check codigos tipologías 
                             $typologies = Typology::where('tipo', 6)->where('typology_code', 'LIKE', '%' . $code_search . '%')->get();
                             if ($typologies->count() > 0) $typology_subpartida_subcontrata  = $typologies[0]->id ?? null; 
                        }


                        $typology_subpartida = $insertRow->typology_code ?? null;


                        ///Material 
                        if (isset($rowProperties[7]) && ($rowProperties[7] !== '' || floatval($rowProperties[7]) > 0))
                        {
                            if (floatval($rowProperties[7]) > 0)
                            {
                                $insertRow_rel = new ProjectContenido;
                                $insertRow_rel->project_id = $projectID;
                                $insertRow_rel->parent_id = $parent;
                                $insertRow_rel->historico_upload = $uploaded_action->id;
                                $insertRow_rel->codeproyect = $rowProperties[0];
                                $insertRow_rel->nat = $rowProperties[1]; //nat
                                $insertRow_rel->unidad_type = $rowProperties[2]; //codigo
                                $insertRow_rel->resumen = ' Material - ' . $rowProperties[3]; //resumen
                                $insertRow_rel->tipo_id = 1;

                                $insertRow_rel->canobj = $rowProperties[4] ?? 1; //canobj',
                                $insertRow_rel->canpres = $rowProperties[4] ?? 1; //'canpres',
                                $insertRow_rel->unidad_type = $rowProperties[2] ?? 'u'; //'canpres',

                                $insertRow_rel->obj =  floatval($rowProperties[16] ?? 0); //'obj', 
                                $insertRow_rel->impobj =  floatval($rowProperties[16] ?? 0); //'impobj', 
                                $insertRow_rel->pres = floatval($rowProperties[7] ?? 0); //'pres', 
                                $insertRow_rel->imppres = floatval($rowProperties[7] ?? 0);  //'imppres','

                                $insertRow_rel->typology_code = $typology_subpartida;

                                $insertRow_rel->tipo_content = 'subpartida';
                                $insertRow_rel->parent_id = $insertRow->id;


                                $insertRow_rel->orden = $rowCont;
                                $insertRow_rel->save();
                            }
                        }

                        ///Accesorios 
                        if (isset($rowProperties[8]) && ($rowProperties[8] !== '' || floatval($rowProperties[8]) > 0))
                        {
                            if (floatval($rowProperties[8]) > 0)
                            {
                                $insertRow_rel = new ProjectContenido;
                                $insertRow_rel->project_id = $projectID;
                                $insertRow_rel->parent_id = $parent;
                                $insertRow_rel->historico_upload = $uploaded_action->id;
                                $insertRow_rel->codeproyect = $rowProperties[0];
                                $insertRow_rel->nat = $rowProperties[1]; //nat
                                $insertRow_rel->unidad_type = $rowProperties[2]; //codigo
                                $insertRow_rel->resumen = ' Accesorios - ' . $rowProperties[3]; //resumen
                                $insertRow_rel->tipo_id = 2;

                                $insertRow_rel->canobj = $rowProperties[4] ?? 1; //canobj',
                                $insertRow_rel->canpres = $rowProperties[4] ?? 1; //'canpres',
                                $insertRow_rel->unidad_type = $rowProperties[2] ?? 'u'; //'canpres',

                                $insertRow_rel->obj =  floatval($rowProperties[17] ?? 0); //'obj', 
                                $insertRow_rel->impobj =  floatval($rowProperties[17] ?? 0); //'impobj', 
                                $insertRow_rel->pres = floatval($rowProperties[8] ?? 0); //'pres', 
                                $insertRow_rel->imppres = floatval($rowProperties[8] ?? 0);  //'imppres','


                                $insertRow_rel->tipo_content = 'subpartida';
                                $insertRow_rel->parent_id = $insertRow->id;

                                $insertRow_rel->typology_code = $typology_subpartida;

                                $insertRow_rel->orden = $rowCont;
                                $insertRow_rel->save();
                            }
                        }

                        ///Transporte - Grua 
                        if (isset($rowProperties[9]) && ($rowProperties[9] !== '' || floatval($rowProperties[9]) > 0))
                        {
                            if (floatval($rowProperties[9]) > 0)
                            {
                                $insertRow_rel = new ProjectContenido;
                                $insertRow_rel->project_id = $projectID;
                                $insertRow_rel->parent_id = $parent;
                                $insertRow_rel->historico_upload = $uploaded_action->id;
                                $insertRow_rel->codeproyect = $rowProperties[0];
                                $insertRow_rel->nat = $rowProperties[1]; //nat
                                $insertRow_rel->unidad_type = $rowProperties[2]; //codigo
                                $insertRow_rel->resumen = ' Transporte/Grua - ' . $rowProperties[3]; //resumen
                                $insertRow_rel->tipo_id = 3;

                                $insertRow_rel->canobj = $rowProperties[4] ?? 1; //canobj',
                                $insertRow_rel->canpres = $rowProperties[4] ?? 1; //'canpres',
                                $insertRow_rel->unidad_type = $rowProperties[2] ?? 'u'; //'canpres',

                                $insertRow_rel->obj =  floatval($rowProperties[18] ?? 0); //'obj', 
                                $insertRow_rel->impobj =  floatval($rowProperties[18] ?? 0); //'impobj', 
                                $insertRow_rel->pres = floatval($rowProperties[9] ?? 0); //'pres', 
                                $insertRow_rel->imppres = floatval($rowProperties[9] ?? 0);  //'imppres','


                                $insertRow_rel->tipo_content = 'subpartida';
                                $insertRow_rel->parent_id = $insertRow->id;

                                $insertRow_rel->typology_code = $typology_subpartida;

                                $insertRow_rel->orden = $rowCont;
                                $insertRow_rel->save();
                            }
                        }

                        //Mano de obra 
                        if (isset($rowProperties[10]) && ($rowProperties[10] !== '' || floatval($rowProperties[10]) > 0))
                        {

                            if (floatval($rowProperties[10]) > 0)
                            {
                                $insertRow_rel = new ProjectContenido;
                                $insertRow_rel->project_id = $projectID;
                                $insertRow_rel->parent_id = $parent;
                                $insertRow_rel->historico_upload = $uploaded_action->id;
                                $insertRow_rel->codeproyect = $rowProperties[0];
                                $insertRow_rel->nat = $rowProperties[1]; //nat
                                $insertRow_rel->unidad_type = $rowProperties[2]; //codigo
                                $insertRow_rel->resumen = ' Mano de obra - ' . $rowProperties[3]; //resumen
                                $insertRow_rel->tipo_id = 4;

                                $insertRow_rel->canobj = $rowProperties[4] ?? 1; //canobj',
                                $insertRow_rel->canpres = $rowProperties[4] ?? 1; //'canpres',
                                $insertRow_rel->unidad_type = $rowProperties[2] ?? 'u'; //'canpres',

                                $insertRow_rel->obj =  floatval($rowProperties[19] ?? 0); //'obj', 
                                $insertRow_rel->impobj =  floatval($rowProperties[19] ?? 0); //'impobj', 
                                $insertRow_rel->pres = floatval($rowProperties[10] ?? 0); //'pres', 
                                $insertRow_rel->imppres = floatval($rowProperties[10] ?? 0);  //'imppres','


                                $insertRow_rel->tipo_content = 'subpartida';
                                $insertRow_rel->parent_id = $insertRow->id;

                                $insertRow_rel->typology_code = $typology_subpartida;

                                $insertRow_rel->orden = $rowCont;
                                $insertRow_rel->save();
                            }
                        }

                        //Puesta en marcha 
                        if (isset($rowProperties[11]) && ($rowProperties[11] !== '' || floatval($rowProperties[11]) > 0))
                        {

                            if (floatval($rowProperties[11]) > 0)
                            {
                                $insertRow_rel = new ProjectContenido;
                                $insertRow_rel->project_id = $projectID;
                                $insertRow_rel->parent_id = $parent;
                                $insertRow_rel->historico_upload = $uploaded_action->id;
                                $insertRow_rel->codeproyect = $rowProperties[0];
                                $insertRow_rel->nat = $rowProperties[1]; //nat
                                $insertRow_rel->unidad_type = $rowProperties[2]; //codigo
                                $insertRow_rel->resumen = ' Puesta en marcha - ' . $rowProperties[3]; //resumen
                                $insertRow_rel->tipo_id = 5;

                                $insertRow_rel->canobj = $rowProperties[4] ?? 1; //canobj',
                                $insertRow_rel->canpres = $rowProperties[4] ?? 1; //'canpres',
                                $insertRow_rel->unidad_type = $rowProperties[2] ?? 'u'; //'canpres',

                                $insertRow_rel->obj =  floatval($rowProperties[20] ?? 0); //'obj', 
                                $insertRow_rel->impobj =  floatval($rowProperties[20] ?? 0); //'impobj', 
                                $insertRow_rel->pres = floatval($rowProperties[11] ?? 0); //'pres', 
                                $insertRow_rel->imppres = floatval($rowProperties[11] ?? 0);  //'imppres','


                                $insertRow_rel->tipo_content = 'subpartida';
                                $insertRow_rel->parent_id = $insertRow->id;
                                $insertRow_rel->typology_code = $typology_subpartida;


                                $insertRow_rel->orden = $rowCont;
                                $insertRow_rel->save();
                            }
                        }

                        //Subcontrata
                        if (isset($rowProperties[12]) && ($rowProperties[12] !== '' || floatval($rowProperties[12]) > 0))
                        {

                            if (floatval($rowProperties[12]) > 0)
                            {
                                $insertRow_rel = new ProjectContenido;
                                $insertRow_rel->project_id = $projectID;
                                $insertRow_rel->parent_id = $parent;
                                $insertRow_rel->historico_upload = $uploaded_action->id;
                                $insertRow_rel->codeproyect = $rowProperties[0];
                                $insertRow_rel->nat = $rowProperties[1]; //nat
                                $insertRow_rel->unidad_type = $rowProperties[2]; //codigo
                                $insertRow_rel->resumen = ' Subcontrata - ' . $rowProperties[3]; //resumen
                                $insertRow_rel->tipo_id = 6;

                                $insertRow_rel->canobj = $rowProperties[4] ?? 1; //canobj',
                                $insertRow_rel->canpres = $rowProperties[4] ?? 1; //'canpres',
                                $insertRow_rel->unidad_type = $rowProperties[2] ?? 'u'; //'canpres',

                                $insertRow_rel->obj =  floatval($rowProperties[21] ?? 0); //'obj', 
                                $insertRow_rel->impobj =  floatval($rowProperties[21] ?? 0); //'impobj', 
                                $insertRow_rel->pres = floatval($rowProperties[12] ?? 0); //'pres', 
                                $insertRow_rel->imppres = floatval($rowProperties[12] ?? 0);  //'imppres','


                                $insertRow_rel->tipo_content = 'subpartida';
                                $insertRow_rel->parent_id = $insertRow->id;

                                $insertRow_rel->typology_code = $typology_subpartida_subcontrata;

                                $insertRow_rel->orden = $rowCont;
                                $insertRow_rel->save();
                            }
                        }

                        // }

                        break;
                }   //// END ///   ********  SWITCH  *********

                $anterior = $tipo_acum;
                $id_anterior = $insertRow->id;
            }
            $rowCont++;

        }

        return redirect()->back();
    }


    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request)
    {
        $project = Project::where('codigo', $request->project_id)->first();
        $proyecto_contenido = ProjectContenido::where('project_id', $project->project_id)->delete();
        $proyecto_historico = UploadExcel::where('project_id', $project->project_id)->delete();

        $project->delete();
        return redirect()->route('projects.index')->with('success', 'Proyecto ' . $project->project_name . ' eliminado con éxito');
    }


    public function gestion_proyecto_tree($code)
    {

        $proyecto = Project::where('codigo', $code)->first();
        $contenido_proyecto = ProjectContenido::where('project_id', $proyecto->project_id)->get()->toTree();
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

        $tipos = ProjectContenido::where('project_id', $proyecto->project_id)->select('tipo_content')->distinct()->get()->pluck('tipo_content');

        $tipologies = Typology::where('tipo', 1)->orderBy('name')->get()->pluck('name', 'id');
        $tipologies->prepend('_____________ Seleccionar _____________', '');


        $tipologies_subcontrata = Typology::where('tipo', 6)->orderBy('name')->get()->pluck('name', 'id');
        $tipologies_subcontrata->prepend('_____________ Seleccionar _____________', '');

        return view('projects.contenido_proyecto_tree', compact('proyecto', 'tipologies', 'tipologies_subcontrata', 'contenido_proyecto', 'arr_class_tr', 'arr_class_badge', 'tipos'));
    }


    public function create_row_contenido(Request $request)
    {
        $proyecto = Project::where('codigo', $request->id_proyecto)->first();
        $arr_class_tipos = [
            'capitulo',
            'subcapitulo',
            'partida',
            'subpartida',
            'descrip',
            'material',
            'mano-obra',
            'maquinaria',
            'totales',
            'altres',
            'otros',
        ];
        $tipologies = Typology::orderBy('name')->get()->pluck('name', 'id');
        return view('projects/partials/form_create_row_content', compact('proyecto', 'arr_class_tipos', 'tipologies'));
    }


    public function update_row_contenido(Request $request)
    {
        $proyecto = Project::where('codigo', $request->id_proyecto)->first();
        $proyecto_contenido = ProjectContenido::where('id', $request->id_contenido)->where('project_id', $proyecto->project_id)->first();

        if ($proyecto_contenido->tipo_content == 'capitulo' || $proyecto_contenido->tipo_content == 'subcapitulo')
        {
            $arr_select = ['capitulo' => 'capitulo', 'subcapitulo' => 'subcapitulo'];
        }

        if ($proyecto_contenido->tipo_content == 'partida' || $proyecto_contenido->tipo_content == 'subpartida')
        {
            $arr_select = ['partida' => 'partida', 'subpartida' => 'subpartida'];
        }

        return view('projects/partials/form_update_row', compact('proyecto_contenido', 'proyecto', 'arr_select'));
    }


    public function update_row_contenido_action(Request $request)
    {
        $proyecto = Project::where('codigo', $request->proyectocontentcode)->first();
        $proyecto_contenido = ProjectContenido::where('id', $request->proyectocontent)->where('project_id', $proyecto->project_id)->first();
        $proyecto_contenido->tipo_content = $request->tipo_contenido_sel;
        $proyecto_contenido->save();
        return redirect()->back();
    }



    public function attach_file(Request $request)
    {
        $proyecto = Project::where('codigo', $request->id_proyecto)->first();
        $proyecto_contenido = ProjectContenido::where('id', $request->id_contenido)->where('project_id', $proyecto->project_id)->first();

        return view('projects.partials.form_attach_file', compact('proyecto_contenido', 'proyecto'));
    }


    public function attach_file_action(Request $request)
    {
        $proyecto = Project::where('codigo', $request->proyectocontentcode)->first();
        $proyecto_contenido = ProjectContenido::where('id', $request->proyectocontent)->where('project_id', $proyecto->project_id)->first();

        if ($request->has('file_url_attach'))
        {
            $file = $request->file('file_url_attach');
            $filename =  'content';
            $path = Storage::disk('local')->put($filename, $file);
            $proyecto_contenido->file_attach = $path;
            $proyecto_contenido->save();
        }



        $proyecto_contenido->save();
        return redirect()->back();
    }


    public function  update_row_type(Request $request)
    {
        $proyecto = Project::where('codigo', $request->prjSel)->first();
        $proyecto_contenido = ProjectContenido::where('id', $request->rowSel)->where('project_id', $proyecto->project_id)->first();

        $proyecto_contenido->typology_code = $request->typeSel;
        $proyecto_contenido->save();

        foreach ($proyecto_contenido->parents as  $proyecto)
        {

            $proyecto->typology_code = $request->typeSel;
            $proyecto->save();
            $proyecto->deleteAllSuppliersPartida($request->rowSel, $proyecto->project_id);

            if ($proyecto->tipo_content == 'subcapitulo')
            {
                foreach ($proyecto->parents as  $subproyecto)
                {
                    $subproyecto->typology_code = $request->typeSel;
                    $subproyecto->save();
                }
            }

            if ($proyecto->tipo_content == 'partida')
            {
                foreach ($proyecto->subparents as  $subproyecto)
                {
                    $subproyecto->typology_code = $request->typeSel;
                    $subproyecto->save();
                }
            }
        }
    }


    public function  update_suppliers(Request $request)
    {

        $busca_propuesta = Proposal::where('supplier_id', $request->supplier_id)->where('partida_id', $request->partida_id)->where('proposal_code', $request->prjSel)->first();

        $proyecto = Project::where('codigo', $request->prjSel)->first();

        if ($busca_propuesta == null)
        {

            $add_proposal = new Proposal;
            $add_proposal->supplier_id = $request->supplier_id;
            $add_proposal->partida_id = $request->partida_id;
            $add_proposal->project_id = $proyecto->project_id;
            $add_proposal->proposal_code = $proyecto->codigo;
            $add_proposal->save();

            return 'ok';
        }

        if ($request->checked == 0)
        {
            $proposal_supp = Proposal::where('supplier_id', $request->supplier_id)->where('partida_id', $request->partida_id)->first();

            $proposal_supp->delete();
            return 'borrado';
        }
    }




    public function  update_row_propuesta(Request $request)
    {

        $proyecto = Project::where('codigo', $request->prjSel)->first();
        if (!$proyecto) abort(403);
        $propuesta = Proposal::where('id', $request->id_prop)->where('project_id', $proyecto->project_id)->first();
        if (!$propuesta) abort(403);

        return view('projects.partials.form_update_row_propuesta', compact('propuesta', 'proyecto'));
    }


    public function  update_row_propuesta_action(Request $request)
    {

        $proyecto = Project::where('codigo', $request->proyectocontent)->first();
        if (!$proyecto) abort(403);
        $proposal = Proposal::where('id', $request->proposal_id)->where('project_id', $proyecto->project_id)->first();
        if (!$proposal) abort(403);

        $importe = str_replace(',', '.', $request->get('total') ?? 0);

        $proposal->total = floatval($importe);
        $proposal->comment = $request->get('comment');
        $proposal->filled_at = $request->get('filled_at');
        $proposal->sended_at = $request->get('sended_at');
        $proposal->forced = $request->has('forced');
        $proposal->save();
        if ($request->has('file_url'))
        {
            $file = $request->file('file_url');
            $filename =  'proposals';
            $path = Storage::disk('local')->put($filename, $file);
            $proposal->file_url = $path;
            $proposal->update();
        }
        return redirect()->to(route('projects.gestion_proyecto_partidas_tree', $request->proyectocontent) . '#' . $proposal->partida->codeproyect);
    }


    public function inf_venta_gastos($code)
    {

        $proyecto = Project::where('codigo', $code)->first();
        if (!$proyecto) abort(403);

        /* if ($proyecto->primera_version->count() <= 0) return redirect()->back()->with('error', 'No existen datos'); */

        if ($proyecto->balance->count() == 0)
        {

            $snap = new ProjectSnapshot;
            $snap->project_id = $proyecto->project_id;
            $snap->comentarios = 'Primer informe';
            $snap->save();
            foreach ($proyecto->subcapitulos as $subcapitulos)
            {
                $balance = new ProjectBalance;
                $balance->project_id = $subcapitulos->project_id;
                $balance->project_contenido_id = $subcapitulos->id;
                $balance->num_capitulo = substr($subcapitulos->codeproyect, 0, 80);
                $balance->txt_capitulo = substr($subcapitulos->resumen, 0, 120);
                $balance->imp_ini_ventas = $subcapitulos->obj;
                $balance->imp_ini_gastos = $subcapitulos->imppres;
                /* $balance->imp_ventas = $subcapitulos->obj;
                $balance->imp_gastos = $subcapitulos->imppres; */
                $balance->snapshot = $snap->id;
                $balance->save();
            }
        }

        //reseteamos la fecha de inicio a 1 del mes-año correspondiente para que cuente todo el mes en la diffInMonths
        $fecha_inicio_proyecto_forzada = Carbon::parse($proyecto->project_starts)->format('Y-m') . '-1';

        $result = CarbonPeriod::create($proyecto->project_starts, '1 month', $proyecto->project_ends);

        $arr_meses_actividad = [];
        $cont = 1;
        foreach ($result as $dt)
        {
            $arr_meses_actividad[$cont] = $dt->format("M Y");
            $arr_meses_actividad_small[$cont] = $dt->format("M y");
            if ($dt->format("M") == "Dec")
            {
                $arr_meses_actividad["total_year"] = "Total " . $dt->format("Y");
            }
            $cont++;
        }

        $num_meses = count($result);

        $lista_versiones =   $proyecto->versiones->pluck('comentarios', 'id');
        $lista_versiones->prepend('Histórico', '');

        $arr_meses_cert = DB::table('project_certificados')->where('project_id', $proyecto->project_id)->pluck('mes_cert');

        $total_cert = DB::table ('project_certificados')-> select('total')->where('project_id', $proyecto->project_id)->pluck('total');

        $total_gastos_cert = DB::table ('project_certificados')-> select('ventas')->where('project_id', $proyecto->project_id)->pluck('ventas');
        

        /* Si no se han introducido datos no se puede acceder */
        if ($proyecto->balance->count() == 0)
        {
            return redirect()->back()->with('error', 'No se puede acceder al informe de Ventas/Gastos sin haver rellenando el contenido del proyecto');
        }
        /* dd($proyecto, $num_meses, $arr_meses_actividad, $arr_meses_actividad_small, $lista_versiones, $arr_meses_cert); */
        return view('projects.informe_venta_gastos_proyecto', compact('proyecto', 'num_meses', 'arr_meses_actividad', 'arr_meses_actividad_small', 'lista_versiones', 'arr_meses_cert', 'total_cert', 'total_gastos_cert'));
    }


    public function  inf_venta_gastos_update_action(Request $request)
    {

        if ($request->has('certificar'))
        {
            $project_certification = ProjectSnapshot::where('comentarios', 'Certificado mes ' . $request->mes_sel)->where('project_id', $request->proyecto_id)->first();
            if ($project_certification != null)
            {
                $project_certification->delete();
            }


            $snap = new ProjectSnapshot;
            $snap->project_id = $request->proyecto_id;
            $snap->comentarios = 'Certificado mes ' . $request->mes_sel;
            $snap->save();

            $project_certification = ProjectCertificacion::where('project_id', $request->proyecto_id)->where('mes_cert', $request->mes_sel)->first();
            if ($project_certification != null)
            {
                $project_certification->project_id = $request->proyecto_id;
                $project_certification->mes_cert = $request->mes_sel;
                $project_certification->ventas = str_replace(".", "", $request->total_ventas_cert);
                $project_certification->gastos = str_replace(".", "", $request->total_gastos_cert);
                $project_certification->total = str_replace(".", "", $request->total_cert);
                $project_certification->save();
            }
            else
            {
                $project_certification = new ProjectCertificacion;
                $project_certification->project_id = $request->proyecto_id;
                $project_certification->mes_cert = $request->mes_sel;
                $project_certification->ventas = str_replace(".", "", $request->total_ventas_cert);
                $project_certification->gastos = str_replace(".", "", $request->total_gastos_cert);
                $project_certification->total = str_replace(".", "", $request->total_cert);
                $project_certification->save();
            }
        }

        if ($request->has('guarda_version'))
        {
            $snap = new ProjectSnapshot;
            $snap->project_id = $request->proyecto_id;
            $snap->comentarios = $request->nombre_version;
            $snap->save();
        }
        foreach ($request->proyecto_contenido_ids as $row_balance)
        {

            if ($request->has('guarda_version') ||  $request->has('certificar'))
            {
                return redirect()->back();
                $proyecto_contenido = new ProjectBalance;
                $proyecto_contenido->snapshot = $snap->id;
                $proyecto_contenido->project_id = $request->proyecto_id;
                $proyecto_contenido->project_contenido_id = $request->proyecto_ids_balance_content[$row_balance];
            }
            else
            {

                $proyecto_contenido = ProjectBalance::where('id', $row_balance)->where('project_id', $request->proyecto_id)->first();
            }



            for ($i = 1; $i <= $request->num_meses; $i++)
            {
                $val_ser_requ = 'in_' . $i . '_' . $row_balance;
                $arr_serie['in_' . $i] = $request->$val_ser_requ;
            }



            $var_gastos = 'imp_tot_gastos_' . $row_balance;
            $var_ventas = 'imp_tot_ventas_' . $row_balance;
            $var_ini_gastos = 'imp_ini_tot_gastos_' . $row_balance;
            $var_ini_ventas = 'imp_ini_tot_ventas_' . $row_balance;

            $proyecto_contenido->imp_gastos = str_replace(".", "", $request->$var_gastos);
            $proyecto_contenido->imp_ini_gastos = str_replace(".", "", $request->$var_ini_gastos);
            $proyecto_contenido->imp_ini_ventas = str_replace(".", "", $request->$var_ini_ventas);
            $proyecto_contenido->imp_ventas = str_replace(".", "", $request->$var_ventas);
            $proyecto_contenido->num_campos = str_replace(".", "", $request->num_meses);
            $proyecto_contenido->serialize_data = json_encode($arr_serie);
            $proyecto_contenido->save();
        }

        return redirect()->route('projects.inf_venta_gastos', $proyecto_contenido->proyecto->codigo)->with('success', 'Datos actualizados');
    }

    public function gestion_proyecto_partidas_tree($code)
    {
        $proyecto = Project::where('codigo', $code)->first();

        $contenido_proyecto = ProjectContenido::select('typologies.name as typology_name','project_content.id','project_content.project_id','project_content.typology_code','project_content.codeproyect','project_content.tipo_content','project_content.resumen','project_content.impobj','project_content.canpres','project_content.unidad_type','project_content.file_attach','project_content.obj')->where('project_id', $proyecto->project_id)->where('tipo_content', 'subpartida')->leftJoin('typologies','typologies.id','=','project_content.typology_code')->get();
        /* dd($contenido_proyecto[0]); */
        foreach ($contenido_proyecto as $subpartida)
        {
            $array_suppliers = DB::table('typology_supplier')->select('suppliers.id', 'suppliers.name')->where('typology_id', $subpartida['typology_code'])->leftJoin('suppliers', 'suppliers.id', '=', 'typology_supplier.supplier_id')->get()->toArray();
            $subpartida['suppliers'] = $array_suppliers;
            $array_proposals = Proposal::select('supplier_proposal.id', 'supplier_id','partida_id','project_id','total','sended_at','filled_at','forced','comment','file_url','proposal_code', 'suppliers.name')->where('partida_id', $subpartida->id)->leftjoin('suppliers','suppliers.id','=','supplier_proposal.supplier_id')->get()->toArray();
            $subpartida['proposals'] = $array_proposals;
           /*  dd($array_proposals); */
        }
               
        $tipos = [];
        foreach ($contenido_proyecto->groupBy('typology_code') as $filter_one)
        {
            $tipos[] = $filter_one[0]->typology_code;
        }
        $tipos_arr = Typology::whereIn('id', $tipos)->get();


        
        /* $tipologies = Typology::orderBy('name')->get()->pluck('name', 'id'); */
        

        $proveedores =  $proyecto->suppliers();

        
        return view('projects.contenido_proyecto_partidas_tree', compact('proyecto', /* 'tipologies', */ 'contenido_proyecto', 'tipos_arr', 'proveedores'));
    }


    public function gestion_proyecto_tipologias_tree($code)
    {
        $proyecto = Project::where('codigo', $code)->first();
        $contenido_proyecto = ProjectContenido::where('project_id', $proyecto->project_id)->where('tipo_content', 'subpartida')->whereHas('propuestas')->with('typology')->get();

        $tipos = [];
        foreach ($contenido_proyecto->groupBy('typology_code') as $filter_one)
        {
            $tipos[] = $filter_one[0]->typology_code;
        }
        $tipos_arr = Typology::whereIn('id', $tipos)->get();

        $arr_tipologias = array_unique($contenido_proyecto->pluck('typology_code')->toArray());
        $lista_tipologias = Typology::whereIn('id', $arr_tipologias)->orderBy('name', 'asc')->get();

        $tipos = ProjectContenido::where('project_id', $proyecto->project_id)->select('tipo_content')->distinct()->get()->pluck('tipo_content');
        $tipologies = Typology::orderBy('name')->get()->pluck('name', 'id');
        $tipologies->prepend('_____________ Seleccionar _____________', '');

        $proveedores =  $proyecto->suppliers();

        return view('projects.contenido_proyecto_tipologias_tree', compact('proyecto', 'tipologies', 'contenido_proyecto',  'tipos', 'lista_tipologias', 'tipos_arr', 'proveedores'));
    }


    public function gestion_proyecto_proveedores_tree($code)
    {
        $proyecto = Project::where('codigo', $code)->first();
        $contenido_proyecto = ProjectContenido::where('project_id', $proyecto->project_id)->get()->toTree();


        $partidas =  ProjectContenido::where('project_id', $proyecto->project_id)->where('tipo_content', 'subpartida')->with('propuestas')->get();

        $tipos = [];
        foreach ($partidas->groupBy('typology_code') as $filter_one)
        {
            $tipos[] = $filter_one[0]->typology_code;
        }
        $tipos_arr = Typology::whereIn('id', $tipos)->get();

        $tipos = ProjectContenido::where('project_id', $proyecto->project_id)->select('tipo_content')->distinct()->get()->pluck('tipo_content');
        $tipologies = Typology::orderBy('name')->get()->pluck('name', 'id');
        $tipologies->prepend('_____________ Seleccionar _____________', '0');

        $arr_propuestas = [];

        foreach ($proyecto->proposals as $propuesta)
        {
            if ($propuesta->total !== null) $arr_propuestas[$propuesta->partida_id][$propuesta->supplier_id] = ['importe' => $propuesta->total,];
            // if($propuesta->total!==null)$arr_propuestas[$propuesta->partida_id][] = ['importe'=>$propuesta->total ];
        }


        $proveedores =  $proyecto->suppliers();

        return view('projects.contenido_proyecto_proveedores_horiz', compact('proyecto', 'proveedores', 'tipologies', 'contenido_proyecto', 'tipos', 'partidas', 'tipos_arr', 'arr_propuestas', 'tipos_arr'));
    }


    public function  certifica_modal(Request $request)
    {
        $proyecto = Project::where('codigo', $request->prjSel)->first();
        if (!$proyecto) abort(403);
        dd($proyecto, $request->all());
    }


    public function  view_proposal_global(Request $request)
    {

        $proyecto = Project::where('codigo', $request->id_proyecto)->first();
        if (!$proyecto) abort(500);
        $gproposals = $proyecto->proposals_global;
        return view('projects.partials.modal_porposals_global', compact('gproposals', 'proyecto'));
    }


    public function  view_proposal_global_action(Request $request)
    {

        $proyecto = Project::where('codigo', $request->prjSel)->first();
        if (!$proyecto) abort(500);


        $proposal_g = ProposalGlobal::where('id', $request->id_prop)->first();
        if ($proposal_g->completed_by == null)
        {
            $proposal_g->completed_by = Auth::id();
            $proposal_g->completed_at = now();
        }
        else
        {
            $proposal_g->completed_by = null;
            $proposal_g->completed_at = null;
        }
        $proposal_g->save();

        return 'ok';
    }


    public function parse_excel_step01(Request $request)
    {
        ///guarda archivo excel
        $file = $request->file('excel_modificado');
        $filename =  'excels';
        $pathxls = Storage::disk('local')->put($filename, $file);

        $file_xls = storage_path() . '/app/' . $pathxls;

        //         ///variables iniciales para itinerar
        //         $rowCont = 0;
        //         $parent = null;
        //         $parent_old = null;
        //         $tipo_acum = null;
        //         $capitulo_acum = null;
        //         $capitulo_id_acum = null;
        //         $tipo_content_old = null;
        //         $anterior = null;

        // $espero_capitulo = null;


        ///creamos lamada a collection
        $rows = SimpleExcelReader::create($file_xls);

        //extraemos cabecera para nombre y código interno
        $header_excel = $rows->noHeaderRow()->getRows()->skip(12)->all(); //


        //creamos proyecto y guardamos nombre y codigo interno
        $newProject = new Project; //::create($request->all());
        $newProject->project_code = Str::slug($header_excel[0][0]);
        $newProject->project_name = ($header_excel[0][0]);

        $uuid = Uuid::uuid4();
        $newProject->codigo = $uuid->toString();

        $newProject->save();
        //id del proyecto que usaremos en adelante
        $projectID = $newProject->project_id;


        //guarda histórico del upload
        $uploadAction = new UploadExcel;
        $uploadAction->project_id = $projectID;
        $uploadAction->filename = $pathxls;
        $uploadAction->upload_by = Auth::id();
        $uploadAction->upload_at = Carbon::now();
        $uploadAction->save();
        $uploadActionID = $uploadAction->id;



        $jobExcel = ParseExcel::dispatch($newProject->codigo);


        if ($request->tipo_contrato)
        {
            $reset_attr = ProjectAttribute::where('grupo', 'tipo_contrato')->where('project_id', $newProject->id)->delete();
            foreach ($request->tipo_contrato as $tipo_contrato)
            {
                $add_attr = new ProjectAttribute;
                $add_attr->grupo = 'tipo_contrato';
                $add_attr->slug = Str::slug($tipo_contrato);
                $add_attr->name = $tipo_contrato;
                $add_attr->project_id = $newProject->id;
                $add_attr->save();
            }
        }

        if ($request->tipo_obra)
        {
            $reset_attr = ProjectAttribute::where('grupo', 'tipo_obra')->where('project_id', $newProject->id)->delete();
            foreach ($request->tipo_obra as $tipo_obra)
            {
                $add_attr = new ProjectAttribute;
                $add_attr->grupo = 'tipo_obra';
                $add_attr->slug = Str::slug($tipo_obra);
                $add_attr->name = $tipo_obra;
                $add_attr->project_id = $newProject->id;
                $add_attr->save();
            }
        }

        if ($request->caracteristicas)
        {
            $reset_attr = ProjectAttribute::where('grupo', 'caracteristicas')->where('project_id', $newProject->id)->delete();
            foreach ($request->caracteristicas as $caracteristicas)
            {
                $add_attr = new ProjectAttribute;
                $add_attr->grupo = 'caracteristicas';
                $add_attr->slug = Str::slug($caracteristicas);
                $add_attr->name = $caracteristicas;
                $add_attr->project_id = $newProject->id;
                $add_attr->save();
            }
        }
    }
    public function suppliers_typologies(Request $request)
    {
        $obj_project = Project::where('codigo', $request->project_code)->first();
        $arr_suppliers = $obj_project->suppliers();
        $arr_tipologies_id = $request->arr_tipologies_id;
        $arr_result = array();

        if ($arr_tipologies_id != null)
        {


            $arr_suppliers_ajax = $request->arr_suppliers;

            foreach ($arr_suppliers as $supplier)
            {
                $arr_tipologies_supplier = $supplier[0]->typologies;
                $arr_result[$supplier[0]->id] =  false;

                foreach ($arr_tipologies_id as $tipology_id)
                {
                    foreach ($arr_tipologies_supplier as $tipology_supplier)
                    {
                        if ($tipology_id == $tipology_supplier->id)
                        {
                            $arr_result[$supplier[0]->id] = true;
                        }
                    }
                }
            }
        }
        return $arr_result;
    }

    public function getCertificationData(Request $request)
    {

        $project = Project::where('codigo', $request->project_code)->first();
        $project_balances = ProjectBalance::where('project_id', $project->project_id)->where('snapshot', $request->project_snapshot)->get();
        $arr_balance_months = array();
        $project_certification = ProjectCertificacion::where('project_id', $project->project_id)->where('mes_cert', $request->selected_month)->first();
        if ($project_certification == null)
        {
            foreach ($project_balances as $project_balance)
            {

                if ($project_balance->serialize_data != null)
                {
                    $arr_subcapitulo_month_percentage = json_decode($project_balance->serialize_data, true);
                    /* $arr_month = array(); */
                    foreach ($arr_subcapitulo_month_percentage as $key => $aux)
                    {

                        $month = explode("in_", $key);
                        if (!isset($arr_balance_months[$month[1]]))
                        {
                            $arr_balance_months[$month[1]] = ["sales" => ($project_balance->imp_gastos * ($aux / 100)), "expenses" => ($project_balance->imp_ventas * ($aux / 100))];
                        }
                        else
                        {

                            $arr_balance_months[$month[1]]["sales"] = $arr_balance_months[$month[1]]["sales"] + ($project_balance->imp_gastos * ($aux / 100));

                            $arr_balance_months[$month[1]]["expenses"] = $arr_balance_months[$month[1]]["expenses"] + ($project_balance->imp_ventas * ($aux / 100));
                        }
                    }
                }
            }
            return $arr_balance_months;
        }
        else
        {
            $arr_balance_months_cert = array();
            $arr_balance_months_cert[$request->selected_month]["sales"] = $project_certification->ventas;
            $arr_balance_months_cert[$request->selected_month]["expenses"] = $project_certification->gastos;
            $arr_balance_months_cert[$request->selected_month]["total"] = $project_certification->total;
            return $arr_balance_months_cert;
        }
    }
    public function datos_version(Request $request)
    {
        $project = Project::where('codigo', $request->codigo)->first();

        $project_certification = ProjectCertificacion::where('project_id', $project->project_id)->where('mes_cert', $request->ver_selected)->getBindings();

        dd($project_certification);
    }

    public function approveSupplier(Request $request)
    {
        Proposal::leftjoin('project_content', 'supplier_proposal.partida_id', '=', 'project_content.id')->where('supplier_proposal.project_id', $request->project_id)->where('supplier_proposal.supplier_id', '!=', $request->supplier_id)->where('project_content.typology_code', $request->typology_id)->update(['supplier_proposal.approved' => 0]);

        Proposal::leftjoin('project_content', 'supplier_proposal.partida_id', '=', 'project_content.id')->where('supplier_proposal.project_id', $request->project_id)->where('supplier_proposal.supplier_id', $request->supplier_id)->where('project_content.typology_code', $request->typology_id)->update(['supplier_proposal.approved' => 1]);
    }

    public function cargaPorTrozos (Request $request)
    {
        try {
            $this->revision_contenido_proyecto_trozos($request->code, $request->inicio, $request->final);
        } catch(\Exception $e)
        {
            $errorMessage = $e->getMessage();
            $errorTrace = $e->getTrace();
            return response()->json(['error' => $errorMessage, 'line' => $errorTrace]);
        }

        return response()->json($request->all());
    }


    public function revision_contenido_proyecto_trozos($code, $number_inicio, $number_final)
    {

        $project = Project::where('codigo', $code)->first();

        $uploaded_action = $project->historico->first();
        $file_xls = storage_path() . '/app/' . $uploaded_action->filename;
        $rows = SimpleExcelReader::create($file_xls);

        ///saltamos 12 rows de la collection del excel para obtener todo el contenido
        // $content_rows_raw = $rows->noHeaderRow()->getRows()->all();

        $number_inicio = intval($number_inicio);
        $content_rows = $rows->noHeaderRow()->getRows()->skip($number_inicio)->all();

        ///variables iniciales para itinerar
        $rowCont = 0;
        $parent = null;
        $parent_old = null;
        $tipo_acum = null;
        $capitulo_acum = null;
        $capitulo_id_acum = null;
        $subcapitulo_id_acum = null;
        $partida_id_acum = null;
        $id_anterior = null;
        $tipo_content_old = null;
        $anterior = null;
        $espero_capitulo = null;

        //id del proyecto que usaremos en adelante
        $projectID = $project->project_id;

        $project_content = ProjectContenido::where('project_id', $projectID)->get();

        foreach ($content_rows as  $i => $rowProperties)
        {

            $insertRow_check = $project_content->where('codeproyect', $rowProperties[0])
                ->where('nat', $rowProperties[1])
                ->where('orden', $rowCont)
                ->where('resumen', $rowProperties[3])
                ->where('historico_upload',  $uploaded_action->id)
                ->first();

            if ($insertRow_check)
            {
            }
            else
            {

                $insertRow = new ProjectContenido;
                $insertRow->project_id = $projectID;
                $insertRow->parent_id = $parent;
                $insertRow->historico_upload = $uploaded_action->id;
                $insertRow->codeproyect = $rowProperties[0];
                $insertRow->nat = $rowProperties[1]; //nat
                $insertRow->unidad_type = $rowProperties[2]; //codigo
                $insertRow->resumen = $rowProperties[3]; //resumen
                $insertRow->canobj =  floatval($rowProperties[4] ?? 0); //canobj',
                $insertRow->obj =  floatval($rowProperties[5] ?? 0); //'obj', 
                $insertRow->impobj =  floatval($rowProperties[6] ?? 0); //'impobj',

                $insertRow->canpres =  floatval($rowProperties[13] ?? 0); //'canpres',
                $insertRow->pres =  floatval($rowProperties[14] ?? 0); //'pres',
                $insertRow->imppres =  floatval($rowProperties[15] ?? 0); //'imppres','

                $insertRow->orden = $rowCont;
                $insertRow->save();

                switch ($rowProperties[1])
                {
                    case 'Capítol':
                    case 'Capítulo':

                        if ($content_rows[$i + 1][1] == 'Capítulo' or $content_rows[$i + 1][1] == 'Capítol')
                        {

                            $tipo_acum = 'capitulo';
                            // $parent_old = $insertRow->id;
                            $insertRow->tipo_content = $tipo_acum;
                            $insertRow->parent_id = null;
                            $insertRow->save();

                            $capitulo_id_acum = $insertRow->id;

                            //nested
                            $insertRow->makeRoot()->save();
                        }
                        else
                        {
                            $tipo_acum = 'subcapitulo';
                            $insertRow->tipo_content = $tipo_acum;
                            $insertRow->parent_id = $capitulo_id_acum;
                            $insertRow->save();

                            $subcapitulo_id_acum = $insertRow->id;
                        }
                        break;


                    case 'Partida':
                        
                        if ( (isset($content_rows[$i - 1]) && isset($content_rows[$i - 2])) && ($content_rows[$i - 1][1] == '' and $content_rows[$i - 2][1] == 'Partida')) $tipo_acum = 'subpartida';
                        else $tipo_acum = 'partida';
                           
                        
                        $indice_test1 = $i -1;
                        $indice_test2 = $i-2;

                        $typology_subpartida_subcontrata = null;

                        $insertRow->tipo_content = $tipo_acum;
                        $insertRow->parent_id = $subcapitulo_id_acum;
                        $insertRow->save();
                        $partida_id_acum = $insertRow->id;

                        $code_search_arr[] = substr($rowProperties[0], 0, 5);
                        $code_search_arr[] = substr($rowProperties[0], 0, 4);
                        $code_search_arr[] = substr($rowProperties[0], 0, 3);
                        $code_search_arr[] = substr($rowProperties[0], 0, 2);
                        foreach ($code_search_arr as $code_search)
                        {
                            //Check codigos tipologías 
                            $typologies = Typology::where('tipo', 1)->where('typology_code', 'LIKE', '%' . $code_search . '%')->get();
                            if ($typologies->count() > 0)
                            {
                                $insertRow->typology_code = $typologies[0]->id;
                                $insertRow->save();
                            }

                             //Check codigos tipologías 
                             $typologies = Typology::where('tipo', 6)->where('typology_code', 'LIKE', '%' . $code_search . '%')->get();
                             if ($typologies->count() > 0) $typology_subpartida_subcontrata  = $typologies[0]->id ?? null; 
                        }


                        $typology_subpartida = $insertRow->typology_code ?? null;


                        ///Material 
                        if (isset($rowProperties[7]) && ($rowProperties[7] !== '' || floatval($rowProperties[7]) > 0))
                        {
                            if (floatval($rowProperties[7]) > 0)
                            {
                                $insertRow_rel = new ProjectContenido;
                                $insertRow_rel->project_id = $projectID;
                                $insertRow_rel->parent_id = $parent;
                                $insertRow_rel->historico_upload = $uploaded_action->id;
                                $insertRow_rel->codeproyect = $rowProperties[0];
                                $insertRow_rel->nat = $rowProperties[1]; //nat
                                $insertRow_rel->unidad_type = $rowProperties[2]; //codigo
                                $insertRow_rel->resumen = ' Material - ' . $rowProperties[3]; //resumen
                                $insertRow_rel->tipo_id = 1;

                                $insertRow_rel->canobj = $rowProperties[4] ?? 1; //canobj',
                                $insertRow_rel->canpres = $rowProperties[4] ?? 1; //'canpres',
                                $insertRow_rel->unidad_type = $rowProperties[2] ?? 'u'; //'canpres',

                                $insertRow_rel->obj =  floatval($rowProperties[16] ?? 0); //'obj', 
                                $insertRow_rel->impobj =  floatval($rowProperties[16] ?? 0); //'impobj', 
                                $insertRow_rel->pres = floatval($rowProperties[7] ?? 0); //'pres', 
                                $insertRow_rel->imppres = floatval($rowProperties[7] ?? 0);  //'imppres','

                                $insertRow_rel->typology_code = $typology_subpartida;

                                $insertRow_rel->tipo_content = 'subpartida';
                                $insertRow_rel->parent_id = $insertRow->id;


                                $insertRow_rel->orden = $rowCont;
                                $insertRow_rel->save();
                            }
                        }

                        ///Accesorios 
                        if (isset($rowProperties[8]) && ($rowProperties[8] !== '' || floatval($rowProperties[8]) > 0))
                        {
                            if (floatval($rowProperties[8]) > 0)
                            {
                                $insertRow_rel = new ProjectContenido;
                                $insertRow_rel->project_id = $projectID;
                                $insertRow_rel->parent_id = $parent;
                                $insertRow_rel->historico_upload = $uploaded_action->id;
                                $insertRow_rel->codeproyect = $rowProperties[0];
                                $insertRow_rel->nat = $rowProperties[1]; //nat
                                $insertRow_rel->unidad_type = $rowProperties[2]; //codigo
                                $insertRow_rel->resumen = ' Accesorios - ' . $rowProperties[3]; //resumen
                                $insertRow_rel->tipo_id = 2;

                                $insertRow_rel->canobj = $rowProperties[4] ?? 1; //canobj',
                                $insertRow_rel->canpres = $rowProperties[4] ?? 1; //'canpres',
                                $insertRow_rel->unidad_type = $rowProperties[2] ?? 'u'; //'canpres',

                                $insertRow_rel->obj =  floatval($rowProperties[17] ?? 0); //'obj', 
                                $insertRow_rel->impobj =  floatval($rowProperties[17] ?? 0); //'impobj', 
                                $insertRow_rel->pres = floatval($rowProperties[8] ?? 0); //'pres', 
                                $insertRow_rel->imppres = floatval($rowProperties[8] ?? 0);  //'imppres','


                                $insertRow_rel->tipo_content = 'subpartida';
                                $insertRow_rel->parent_id = $insertRow->id;

                                $insertRow_rel->typology_code = $typology_subpartida;

                                $insertRow_rel->orden = $rowCont;
                                $insertRow_rel->save();
                            }
                        }

                        ///Transporte - Grua 
                        if (isset($rowProperties[9]) && ($rowProperties[9] !== '' || floatval($rowProperties[9]) > 0))
                        {
                            if (floatval($rowProperties[9]) > 0)
                            {
                                $insertRow_rel = new ProjectContenido;
                                $insertRow_rel->project_id = $projectID;
                                $insertRow_rel->parent_id = $parent;
                                $insertRow_rel->historico_upload = $uploaded_action->id;
                                $insertRow_rel->codeproyect = $rowProperties[0];
                                $insertRow_rel->nat = $rowProperties[1]; //nat
                                $insertRow_rel->unidad_type = $rowProperties[2]; //codigo
                                $insertRow_rel->resumen = ' Transporte/Grua - ' . $rowProperties[3]; //resumen
                                $insertRow_rel->tipo_id = 3;

                                $insertRow_rel->canobj = $rowProperties[4] ?? 1; //canobj',
                                $insertRow_rel->canpres = $rowProperties[4] ?? 1; //'canpres',
                                $insertRow_rel->unidad_type = $rowProperties[2] ?? 'u'; //'canpres',

                                $insertRow_rel->obj =  floatval($rowProperties[18] ?? 0); //'obj', 
                                $insertRow_rel->impobj =  floatval($rowProperties[18] ?? 0); //'impobj', 
                                $insertRow_rel->pres = floatval($rowProperties[9] ?? 0); //'pres', 
                                $insertRow_rel->imppres = floatval($rowProperties[9] ?? 0);  //'imppres','


                                $insertRow_rel->tipo_content = 'subpartida';
                                $insertRow_rel->parent_id = $insertRow->id;

                                $insertRow_rel->typology_code = $typology_subpartida;

                                $insertRow_rel->orden = $rowCont;
                                $insertRow_rel->save();
                            }
                        }

                        //Mano de obra 
                        if (isset($rowProperties[10]) && ($rowProperties[10] !== '' || floatval($rowProperties[10]) > 0))
                        {

                            if (floatval($rowProperties[10]) > 0)
                            {
                                $insertRow_rel = new ProjectContenido;
                                $insertRow_rel->project_id = $projectID;
                                $insertRow_rel->parent_id = $parent;
                                $insertRow_rel->historico_upload = $uploaded_action->id;
                                $insertRow_rel->codeproyect = $rowProperties[0];
                                $insertRow_rel->nat = $rowProperties[1]; //nat
                                $insertRow_rel->unidad_type = $rowProperties[2]; //codigo
                                $insertRow_rel->resumen = ' Mano de obra - ' . $rowProperties[3]; //resumen
                                $insertRow_rel->tipo_id = 4;

                                $insertRow_rel->canobj = $rowProperties[4] ?? 1; //canobj',
                                $insertRow_rel->canpres = $rowProperties[4] ?? 1; //'canpres',
                                $insertRow_rel->unidad_type = $rowProperties[2] ?? 'u'; //'canpres',

                                $insertRow_rel->obj =  floatval($rowProperties[19] ?? 0); //'obj', 
                                $insertRow_rel->impobj =  floatval($rowProperties[19] ?? 0); //'impobj', 
                                $insertRow_rel->pres = floatval($rowProperties[10] ?? 0); //'pres', 
                                $insertRow_rel->imppres = floatval($rowProperties[10] ?? 0);  //'imppres','


                                $insertRow_rel->tipo_content = 'subpartida';
                                $insertRow_rel->parent_id = $insertRow->id;

                                $insertRow_rel->typology_code = $typology_subpartida;

                                $insertRow_rel->orden = $rowCont;
                                $insertRow_rel->save();
                            }
                        }

                        //Puesta en marcha 
                        if (isset($rowProperties[11]) && ($rowProperties[11] !== '' || floatval($rowProperties[11]) > 0))
                        {

                            if (floatval($rowProperties[11]) > 0)
                            {
                                $insertRow_rel = new ProjectContenido;
                                $insertRow_rel->project_id = $projectID;
                                $insertRow_rel->parent_id = $parent;
                                $insertRow_rel->historico_upload = $uploaded_action->id;
                                $insertRow_rel->codeproyect = $rowProperties[0];
                                $insertRow_rel->nat = $rowProperties[1]; //nat
                                $insertRow_rel->unidad_type = $rowProperties[2]; //codigo
                                $insertRow_rel->resumen = ' Puesta en marcha - ' . $rowProperties[3]; //resumen
                                $insertRow_rel->tipo_id = 5;

                                $insertRow_rel->canobj = $rowProperties[4] ?? 1; //canobj',
                                $insertRow_rel->canpres = $rowProperties[4] ?? 1; //'canpres',
                                $insertRow_rel->unidad_type = $rowProperties[2] ?? 'u'; //'canpres',

                                $insertRow_rel->obj =  floatval($rowProperties[20] ?? 0); //'obj', 
                                $insertRow_rel->impobj =  floatval($rowProperties[20] ?? 0); //'impobj', 
                                $insertRow_rel->pres = floatval($rowProperties[11] ?? 0); //'pres', 
                                $insertRow_rel->imppres = floatval($rowProperties[11] ?? 0);  //'imppres','


                                $insertRow_rel->tipo_content = 'subpartida';
                                $insertRow_rel->parent_id = $insertRow->id;
                                $insertRow_rel->typology_code = $typology_subpartida;


                                $insertRow_rel->orden = $rowCont;
                                $insertRow_rel->save();
                            }
                        }

                        //Subcontrata
                        if (isset($rowProperties[12]) && ($rowProperties[12] !== '' || floatval($rowProperties[12]) > 0))
                        {

                            if (floatval($rowProperties[12]) > 0)
                            {
                                $insertRow_rel = new ProjectContenido;
                                $insertRow_rel->project_id = $projectID;
                                $insertRow_rel->parent_id = $parent;
                                $insertRow_rel->historico_upload = $uploaded_action->id;
                                $insertRow_rel->codeproyect = $rowProperties[0];
                                $insertRow_rel->nat = $rowProperties[1]; //nat
                                $insertRow_rel->unidad_type = $rowProperties[2]; //codigo
                                $insertRow_rel->resumen = ' Subcontrata - ' . $rowProperties[3]; //resumen
                                $insertRow_rel->tipo_id = 6;

                                $insertRow_rel->canobj = $rowProperties[4] ?? 1; //canobj',
                                $insertRow_rel->canpres = $rowProperties[4] ?? 1; //'canpres',
                                $insertRow_rel->unidad_type = $rowProperties[2] ?? 'u'; //'canpres',

                                $insertRow_rel->obj =  floatval($rowProperties[21] ?? 0); //'obj', 
                                $insertRow_rel->impobj =  floatval($rowProperties[21] ?? 0); //'impobj', 
                                $insertRow_rel->pres = floatval($rowProperties[12] ?? 0); //'pres', 
                                $insertRow_rel->imppres = floatval($rowProperties[12] ?? 0);  //'imppres','


                                $insertRow_rel->tipo_content = 'subpartida';
                                $insertRow_rel->parent_id = $insertRow->id;

                                $insertRow_rel->typology_code = $typology_subpartida_subcontrata;

                                $insertRow_rel->orden = $rowCont;
                                $insertRow_rel->save();
                            }
                        }

                        // }

                        break;
                }   //// END ///   ********  SWITCH  *********

                $anterior = $tipo_acum;
                $id_anterior = $insertRow->id;
            }
            $rowCont++;
            $number_inicio++;
            if($number_inicio === $number_final) break;
        }

        return redirect()->back();
    }
}
