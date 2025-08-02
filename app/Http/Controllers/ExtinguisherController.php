<?php

// app/Http/Controllers/ExtinguisherController.php

namespace App\Http\Controllers;

use App\Models\Extinguisher; // Asegúrate de importar tu modelo
use Illuminate\Http\Request;

class ExtinguisherController extends Controller
{
    /**
     * Muestra una lista de extintores. (READ - parte de R)
     */
    public function index()
    {
        $extinguishers = Extinguisher::all();
        return view('extinguishers.index', compact('extinguishers'));
    }

    /**
     * Muestra el formulario para crear un nuevo extintor. (CREATE - parte de C)
     */
    public function create()
    {
        return view('extinguishers.create');
    }

    /**
     * Guarda un extintor recién creado en la base de datos. (CREATE - parte de C)
     */
    public function store(Request $request)
    {
        // Validación robusta para los campos del extintor
        $request->validate([
            'serial_number' => 'required|string|max:255|unique:extinguishers,serial_number',
            'type' => 'required|string|max:255',
            'capacity' => 'required|string|max:255',
            'location' => 'nullable|string|max:255',
            'last_inspection_date' => 'nullable|date',
            'next_inspection_date' => 'nullable|date|after_or_equal:last_inspection_date',
            'manufacture_date' => 'nullable|date|before_or_equal:today',
            'status' => 'required|string|max:255',
            'notes' => 'nullable|string',
        ]);

        Extinguisher::create($request->all());
        return redirect()->route('extinguishers.index')->with('success', 'Extintor creado exitosamente.');
    }

    /**
     * Muestra los detalles de un extintor específico. (READ - parte de R)
     */
    public function show(Extinguisher $extinguisher)
    {
        return view('extinguishers.show', compact('extinguisher'));
    }

    /**
     * Muestra el formulario para editar un extintor específico. (UPDATE - parte de U)
     */
    public function edit(Extinguisher $extinguisher)
    {
        return view('extinguishers.edit', compact('extinguisher'));
    }

    /**
     * Actualiza un extintor específico en la base de datos. (UPDATE - parte de U)
     */
    public function update(Request $request, Extinguisher $extinguisher)
    {
        // Validación con una pequeña diferencia para el unique:
        // Excluimos el propio extintor de la validación unique de serial_number
        $request->validate([
            'serial_number' => 'required|string|max:255|unique:extinguishers,serial_number,' . $extinguisher->id,
            'type' => 'required|string|max:255',
            'capacity' => 'required|string|max:255',
            'location' => 'nullable|string|max:255',
            'last_inspection_date' => 'nullable|date',
            'next_inspection_date' => 'nullable|date|after_or_equal:last_inspection_date',
            'manufacture_date' => 'nullable|date|before_or_equal:today',
            'status' => 'required|string|max:255',
            'notes' => 'nullable|string',
        ]);

        $extinguisher->update($request->all());
        return redirect()->route('extinguishers.index')->with('success', 'Extintor actualizado exitosamente.');
    }

    /**
     * Elimina un extintor específico de la base de datos. (DELETE - parte de D)
     */
    public function destroy(Extinguisher $extinguisher)
    {
        $extinguisher->delete();
        return redirect()->route('extinguishers.index')->with('success', 'Extintor eliminado exitosamente.');
    }
}
