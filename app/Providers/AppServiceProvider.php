<?php

namespace App\Providers;

use Carbon\Carbon;
use Jenssegers\Date\Date;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        $arr_medidas=['u'=>'Unidades','U'=>'Unidades','ud'=>'Unidades','UD'=>'Unidades','%'=>'%','d'=>'días','h'=>'horas','Kg'=>'Kg.','m'=>'mt.','M2'=>'m²','m2'=>'m²','m²'=>'m²','ml'=>'mt.','p.a.'=>'p.a.','pa'=>'p.a.','PA'=>'p.a.',];
        view()->share('arr_medidas',$arr_medidas);
        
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
        
        view()->share('arr_class_tr',$arr_class_tr);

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
        view()->share('arr_class_badge',$arr_class_badge);
    }
}
