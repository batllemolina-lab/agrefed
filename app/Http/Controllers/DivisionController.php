<?php

namespace App\Http\Controllers;

use DataTables;
use App\Division;
use Illuminate\Http\Request;

class DivisionController extends Controller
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
            $data = Division::latest()->get();
            return Datatables::of($data)->make(true);
        }
        return view('divisions.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('divisions.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        Division::create($request->all());

        return redirect()->route('divisions.index')->with('success', 'División guardada correctamente');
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
        $division = Division::where('id', $id)->first();
        return view('divisions.edit', compact('division'));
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
            'division_name' => 'required'
        ]);

        $division = Division::findOrFail($id);
        $division->division_name = $request->get('division_name');
        $division->mb = $request->get('mb');
        $division->update();

        return redirect()->route('divisions.index')
            ->with('info', 'Divisón actualizada con éxito');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $division = Division::where('id', $id)->delete();
        return redirect()->route('divisions.index')
            ->with('info', 'División eliminada con éxito');
    }
}
