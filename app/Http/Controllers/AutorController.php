<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Autor;

class AutorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
    return Autor::all();
    }
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        return Autor::create($request->all());
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return Autor::findOrFail($id);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
         $autor = Autor::findOrFail($id);
    $autor->update($request->all());
    return $autor;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        return Autor::destroy($id);
    }
}
