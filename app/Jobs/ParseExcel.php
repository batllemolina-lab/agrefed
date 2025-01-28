<?php
namespace App\Jobs;

use App\Project; 
use App\ProjectContenido;
use App\Typology;
use Illuminate\Support\Str;
use Illuminate\Bus\Queueable; 
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Spatie\SimpleExcel\SimpleExcelReader;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable; 

class ParseExcel implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

protected $code;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($code)
    {
        //
        $this->code = $code;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle( )
    { 
        $project = Project::where('codigo', $this->code)->first();

        $uploaded_action = $project->historico->first();
        $file_xls = storage_path() . '/app/' . $uploaded_action->filename;

 echo 'FILE:'.$file_xls.'
 ';

        echo 'PROJECT  this : '. $this->code.'
        ';
        echo '$uploaded_action : '.$uploaded_action.'
        ';
        echo 'FILE : '.$file_xls.'
        ';

// return 'FILE: '.$file_xls;
        ///creamos lamada a collection
        $rows = SimpleExcelReader::create($file_xls);
 
        //id del proyecto que usaremos en adelante
        $projectID = $project->project_id;

        ///saltamos 3 rows de la collection del excel para obtener todo el contenido
        $content_rows = $rows->noHeaderRow()->getRows()->skip(3)->all();

        ///variables iniciales para itinerar
        $rowCont = 0;
        $parent = null;
        $parent_old = null;
        $tipo_acum = null;
        $capitulo_acum = null;
        $capitulo_id_acum = null;
        $subcapitulo_id_acum = null;
        $partida_id_acum= null;
        $id_anterior=null;
        $tipo_content_old = null;
        $anterior = null;

        $espero_capitulo = null;


        
 
        foreach ($content_rows as  $i => $rowProperties) {
 
        echo ' '.$rowProperties[0].''.$rowProperties[7].'
             '; 
                  
            $insertRow = new ProjectContenido;
            $insertRow->project_id = $projectID;
            $insertRow->parent_id = $parent;
            $insertRow->historico_upload = $uploaded_action->id;
            $insertRow->codeproyect = $rowProperties[0];
            $insertRow->nat = $rowProperties[1]; //nat
            $insertRow->unidad_type = $rowProperties[2]; //codigo
            $insertRow->resumen = $rowProperties[3]; //resumen
            $insertRow->canobj = floatval($rowProperties[4] ?? 0); //canobj',
            $insertRow->obj = floatval($rowProperties[5] ?? 0); //'obj', 
            $insertRow->impobj = floatval($rowProperties[6] ?? 0); //'impobj',
            $insertRow->canpres = floatval($rowProperties[7] ?? 0); //'canpres',
            $insertRow->pres = floatval($rowProperties[8] ?? 0); //'pres',
            $insertRow->imppres = floatval($rowProperties[9] ?? 0); //'imppres','
            $insertRow->orden = $rowCont;
            $insertRow->save();





            switch ($rowProperties[1]) {
                case 'Capítol':
                case 'Capítulo': 

                    if($content_rows[$i+1][1] == 'Capítulo' OR $content_rows[$i+1][1] == 'Capítol') { 

                        $tipo_acum = 'capitulo'; 
                        // $parent_old = $insertRow->id;
                        $insertRow->tipo_content = $tipo_acum;
                        $insertRow->parent_id = null;
                        $insertRow->save(); 

                        $capitulo_id_acum = $insertRow->id;
                    
                    //nested
                        $insertRow->makeRoot()->save();

                    } else {
                        $tipo_acum = 'subcapitulo'; 
                        $insertRow->tipo_content = $tipo_acum;
                        $insertRow->parent_id = $capitulo_id_acum;
                        $insertRow->save();

                        $subcapitulo_id_acum = $insertRow->id;
                      }   
                break;


                case 'Partida':
                    if($content_rows[$i-1][1] == '' AND $content_rows[$i-2][1] == 'Partida'){ $tipo_acum = 'subpartida'; } else { $tipo_acum = 'partida'; }
                //  if ($anterior == 'capitulo' || $tipo_acum == 'subcapitulo'){$tipo_acum = 'partida';}
                    $insertRow->tipo_content = $tipo_acum;
                    $insertRow->parent_id = $subcapitulo_id_acum;
                    $insertRow->save(); 
                    $partida_id_acum = $insertRow->id;


                    $code_search = substr($rowProperties[0],0,3);
//Check codigos tipologías

if(substr($code_search,0,1) == 'D'){
    $typologies=Typology::where('typology_code','LIKE', '%'.$code_search.'%')->get();

if($typologies->count() > 0){


    $insertRow->typology_code = $typologies[0]->id;
    $insertRow->save(); 
       
}
}

            break; 
 
                default: 
                    if($rowProperties[1]  == "Ma d’obra"){$rowProperties[1] ='mano-obra';}
                    $tipo_acum = Str::slug($rowProperties[1]);//'item';
                    if($rowProperties[1]  == ''){$tipo_acum ='descrip';}
                    if(substr($insertRow->resumen, 0, 6) == 'Total '){$tipo_acum ='totales';}

            if($tipo_acum=='descrip'){
                $partida_id_acum = $id_anterior;
            }


                    $insertRow->tipo_content = $tipo_acum;
                    $insertRow->parent_id = $partida_id_acum;
                    $insertRow->save();
                break;
            }


            $anterior = $tipo_acum;
            $id_anterior = $insertRow->id;
            $rowCont++;

    
    }
    }
}