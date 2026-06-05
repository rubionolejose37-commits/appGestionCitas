<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Patients;
use App\Http\Requests\StorePatientsRequest;
use App\Http\Requests\UpdatePatientsRequest;
use Illuminate\Http\Request;

class PatientsController extends Controller
{
    /**
     * Mostrar listado de pacientes
     */
    public function index(Request $request)
    {
        $patients = Patients::with(['appointments', 'diagnoses'])->get();

        if ($request->expectsJson()) {
            return response()->json($patients);
        }

        return view('patients.index', compact('patients'));
    }

    /**
     * Mostrar formulario de creación
     */
    public function create()
    {
        return view('patients.create');
    }

    /**
     * Guardar nuevo paciente
     */
    public function store(StorePatientsRequest $request)
    {
        $patient = Patients::create($request->validated());

        if ($request->expectsJson()) {
            return response()->json($patient, 201);
        }

        return redirect()
            ->route('patients.index')
            ->with('success', 'Paciente registrado con éxito.');
    }

    /**
     * Mostrar un paciente específico
     */
    public function show(Request $request, string $id)
    {
        $patient = Patients::with(['appointments', 'diagnoses'])
            ->findOrFail($id);

        if ($request->expectsJson()) {
            return response()->json($patient);
        }

        return view('patients.show', compact('patient'));
    }

    /**
     * Mostrar formulario de edición
     */
    public function edit(string $id)
    {
        $patient = Patients::findOrFail($id);

        return view('patients.edit', compact('patient'));
    }

    /**
     * Actualizar paciente
     */
    public function update(UpdatePatientsRequest $request, string $id)
    {
        $patient = Patients::findOrFail($id);

        $patient->update($request->validated());

        if ($request->expectsJson()) {
            return response()->json($patient);
        }

        return redirect()
            ->route('patients.index')
            ->with('success', 'Paciente actualizado con éxito.');
    }

    /**
     * Eliminar paciente
     */
    public function destroy(Request $request, string $id)
    {
        $patient = Patients::findOrFail($id);

        $patient->delete();

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Paciente eliminado correctamente'
            ]);
        }

        return redirect()
            ->route('patients.index')
            ->with('success', 'Paciente eliminado correctamente.');
    }
}