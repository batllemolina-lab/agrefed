<?php

namespace App\Http\Controllers;

use DataTables;
use App\Supplier;
use App\Typology;
use Ramsey\Uuid\Uuid;
use Illuminate\Http\Request;

class SupplierController extends Controller
{ 
    public function index(Request $request)
    {

        $suppliers = Supplier::orderBy('id','desc')->get(); 
 
        return view('suppliers.index',compact('suppliers'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $typologies = Typology::orderBy('name','asc')->get();  
        return view('suppliers.create', compact('typologies'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $data = Supplier::create($request->all());
        $id = $data->id;
        $supplier = Supplier::findOrFail($id);
        $supplier->typologies()->attach($request->tipologies);

        $uuid = Uuid::uuid4();
        $supplier->code=$uuid->toString(); 
        $supplier->supplier_num=$request->supplier_num; 
        $supplier->cp=$request->cp; 
        $supplier->forma_pago=$request->forma_pago; 
        $supplier->provincia=$request->provincia; 
        $supplier->poblacion=$request->poblacion; 
        $supplier->cif=$request->cif; 
        $supplier->telephone=$request->telephone; 
        $supplier->save();
        return redirect()->route('suppliers.index')->with('success', 'Proveedor creado correctamente');
    }

 

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $supplier = Supplier::findOrFail($id);
        $typologies_supplier = $supplier->typologies()->get();
        $typologies = Typology::orderBy('name','asc')->get(); 
        $supplier = Supplier::where('id', $id)->with('typologies')->first();
        return view('suppliers.edit', compact('supplier', 'typologies_supplier', 'typologies'));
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
            'supplier_num' => 'required',
            'name' => 'required',
            'contact_email' => 'required',
            'contact_person' => 'required',
            'telephone' => 'required'
        ]);
 
        $supplier = Supplier::findOrFail($id);
        $supplier->supplier_num = $request->get('supplier_num');
        $supplier->name = $request->get('name');
        $supplier->contact_email = $request->get('contact_email');
        $supplier->contact_person = $request->get('contact_person');
        $supplier->cp=$request->cp; 
        $supplier->forma_pago=$request->forma_pago; 
        $supplier->provincia=$request->provincia; 
        $supplier->poblacion=$request->poblacion; 
        $supplier->cif=$request->cif; 
        $supplier->telephone=$request->telephone; 
        $supplier->update();

        $supplier = Supplier::findOrFail($id);
        $supplier->typologies()->detach();
        $supplier->typologies()->attach($request->tipologies);

        if($supplier->code==null){
        $uuid= Uuid::uuid4();
        $supplier->code= $uuid->toString(); 
        $supplier->save();
        }

        return redirect()->route('suppliers.index')
            ->with('info', 'Proveedor actualizado con éxito');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $supplier = Supplier::where('id', $id)->delete();
        return redirect()->route('suppliers.index')
            ->with('info', 'Proveedor eliminado con éxito');
    }
}
