<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Libro;

class LibroController extends Controller
{
    /**
     * Consulta de info
     */
    public function index()
    {
        $libros = Libro::all();
        
        //revisar vista y enviar datos
        return view('libros.index', compact('libros'));
    }

    /**
     * Mostrar vista para el registro
     */
    public function create()
    {
        return view('libros.create');
    }

    /**
     * Guardar info en la bd
     */
    public function store(Request $request)
    {
        Libro::create([
            'nombre' => $request->nombre,
            'autor' => $request->autor,
            'editorial' => $request->editorial,
            'precio' => $request->precio,        
        ]);

        //enviar al usuario al formulario cuando se han guardado los datos
        return redirect()->route('libros.create');

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Cosulta por id
     */
    public function edit(Libro $libro)
    {
        //retirnar vista con la informacion d eun libro
        return view('libros.edit', compact('libro'));
    }

    /**
     * Actualizar libro
     */
    public function update(Request $request, Libro $libro)
    {
        //validar informacion que viene del formulario
        $request->validate([
            'nombre' => 'required',
            'autor' => 'required',
            'editorial' => 'required',
            'precio' => 'required',
        ]);

        //indicar la actualizacion
        $libro->update(($request)->all());

        //regresar al usuario a la consulta con un mensaje
        return redirect()->route('libros.index')
        ->with('success', 'Registro actualizado');

    }

    /**
     * Eliminar un libro
     */
    public function destroy( Libro $libro )
    {
        $libro -> delete();

        return redirect()->route('libros.index')
        ->with('success', 'Registro eliminado');
    }
}
