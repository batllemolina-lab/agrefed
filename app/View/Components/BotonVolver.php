<?php

namespace App\View\Components;

use Illuminate\View\Component;

class BotonVolver extends Component
{

    public $url;


    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct($url='javascript:history.back()')
    {
        $this->url = $url;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\View\View|string
     */
    public function render()
    {
        return view('components.boton-volver');
    }
}
