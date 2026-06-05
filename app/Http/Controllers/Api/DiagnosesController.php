<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Diagnoses;
use App\Models\Patients;
use App\Models\Doctors;
use Illuminate\Http\Request;
use App\Http\Requests\StoreDiagnosesRequest;
use App\Http\Requests\UpdateDiagnosesRequest;

class DiagnosesController extends Controller
{
    public function index(Request $request)
    {
        $diagnoses = Diagnoses::with(['patient', 'doctor'])->get();
        if ($request->expectsJson()) return response()->json($diagnoses);
        return view('diagnoses.index', compact('diagnoses'));
    }

    public function create()
    {
        $patients = Patients::all();
        $doctors  = Doctors::all();
        return view('diagnoses.create', compact('patients', 'doctors'));
    }

    public function store(StoreDiagnosesRequest $request)
    {
        $diagnosis = Diagnoses::create($request->validated());
        if ($request->expectsJson()) return response()->json($diagnosis, 201);
        return redirect()->route('diagnoses.index')->with('success', 'Diagnóstico registrado con éxito.');
    }

    public function show(Request $request, string $id)
    {
        $diagnosis = Diagnoses::with(['patient', 'doctor'])->findOrFail($id);
        if ($request->expectsJson()) return response()->json($diagnosis);
        return view('diagnoses.show', compact('diagnosis'));
    }

    public function edit(string $id)
    {
        $diagnosis = Diagnoses::with(['treatments'])->findOrFail($id);
        $patients  = Patients::all();
        $doctors   = Doctors::all();
        return view('diagnoses.edit', compact('diagnosis', 'patients', 'doctors'));
    }

    public function update(UpdateDiagnosesRequest $request, string $id)
    {
        $diagnosis = Diagnoses::findOrFail($id);
        $diagnosis->update($request->validated());
        if ($request->expectsJson()) return response()->json($diagnosis);
        return redirect()->route('diagnoses.index')->with('success', 'Diagnóstico actualizado con éxito.');
    }

    public function destroy(Request $request, string $id)
    {
        Diagnoses::findOrFail($id)->delete();
        if ($request->expectsJson()) return response()->json(['message' => 'Diagnóstico eliminado correctamente']);
        return redirect()->route('diagnoses.index')->with('success', 'Diagnóstico eliminado.');
    }
}