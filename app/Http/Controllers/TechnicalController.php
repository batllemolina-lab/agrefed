<?php

namespace App\Http\Controllers;

use DataTables;
use App\Technical;
use Illuminate\Http\Request;

class TechnicalController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {

        if ($request->ajax())
        {
            $data = Technical::latest()->get();
            return Datatables::of($data)->make(true);
        }
        return view('technicals.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('technicals.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        Technical::create($request->all());

        return redirect()->route('technicals.index')->with('success', 'Técnico guardado correctamente');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $technical = Technical::where('id', $id)->first();
        return view('technicals.edit', compact('technical'));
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
            'email' => 'required',
            'name'=>'required'
        ]);

        $technical = Technical::findOrFail($id);
        $technical->email = $request->get('email');
        $technical->name = $request->get('name');
        $technical->update();

        return redirect()->route('technicals.index')
                        ->with('info', 'Técnico actualizado con éxito');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $technical = Technical::where('id',$id)->delete();
        return redirect()->route('technicals.index')
                        ->with('info', 'Técnico eliminado con éxito');
    }

}
