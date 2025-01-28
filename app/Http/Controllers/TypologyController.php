<?php

namespace App\Http\Controllers;

use App\Supplier;
use App\TipoContenido;
use DataTables;
use App\Typology;
use Illuminate\Http\Request;

class TypologyController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $typologies = Typology::get();
        return view('typologies.index',compact('typologies'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $tipos_subpartidas = TipoContenido::pluck('name', 'id'); 
        return view('typologies.create',compact('tipos_subpartidas') );
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        Typology::create($request->all());
        return redirect()->route('typologies.index')->with('success', 'Tipología creada correctamente');
    }

 

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $typology = Typology::findOrFail($id);
        $typologies_supplier = $typology->suppliers()->orderBy('pivot_supplier_priority', 'asc')->get();
        $typology = Typology::where('id', $id)->first();
        $tipos_subpartidas = TipoContenido::pluck('name', 'id'); 
        return view('typologies.edit', compact('typology', 'typologies_supplier','tipos_subpartidas'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            // 'typology_code' => 'required',
            'name' => 'required'
        ]);

        $typology = Typology::findOrFail($id);
        $typology->typology_code = $request->get('typology_code');
        $typology->name = $request->get('name');
        $typology->tipo = $request->tipo;
        $typology->update();

        return redirect()->route('typologies.index')
            ->with('info', 'Tipología actualizada con éxito');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $typology = Typology::where('id', $id)->delete();
        return redirect()->route('typologies.index')
            ->with('info', 'Tipología eliminada con éxito');
    }

    public function order_update(Request $request)
    { 
        foreach ($request->positions as $position) {

            $index = $position[0];/* id_relacion_proveedor_tipologia */
            $newPosition = $position[1];/* position */
            $typology_id = $position[2];
            $supplier_id = $position[3];
            Typology::findOrFail($typology_id)->suppliers()->wherePivot('id', $index)->updateExistingPivot($supplier_id, array('supplier_priority' => $newPosition));
            /*  $typology->suppliers()->wherePivot('supplier_id', $index)->updateExistingPivot($supplier_id, array('supplier_priority' => $newPosition)); */
        }

        return response()->json('success');
    }
}
