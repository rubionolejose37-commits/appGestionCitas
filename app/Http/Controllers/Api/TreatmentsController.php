<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Treatments;
use App\Models\Diagnoses;
use App\Models\Doctors;
use Illuminate\Http\Request;
use App\Http\Requests\StoreTreatmentsRequest;
use App\Http\Requests\UpdateTreatmentsRequest;

class TreatmentsController extends Controller
{
    public function index(Request $request)
    {
        $treatments = Treatments::with(['diagnosis', 'doctor'])->get();
        if ($request->expectsJson()) return response()->json($treatments);
        return view('treatments.index', compact('treatments'));
    }

    public function create()
    {
        $diagnoses = Diagnoses::all();
        $doctors   = Doctors::all();
        return view('treatments.create', compact('diagnoses', 'doctors'));
    }

    public function store(StoreTreatmentsRequest $request)
    {
        $treatment = Treatments::create($request->validated());
        if ($request->expectsJson()) return response()->json($treatment, 201);
        return redirect()->route('treatments.index')->with('success', 'Tratamiento registrado con éxito.');
    }

    public function show(Request $request, string $id)
    {
        $treatment = Treatments::with(['diagnosis', 'doctor'])->findOrFail($id);
        if ($request->expectsJson()) return response()->json($treatment);
        return view('treatments.show', compact('treatment'));
    }

    public function edit(string $id)
    {
        $treatment = Treatments::with(['medications'])->findOrFail($id);
        $diagnoses = Diagnoses::all();
        $doctors   = Doctors::all();
        return view('treatments.edit', compact('treatment', 'diagnoses', 'doctors'));
    }

    public function update(UpdateTreatmentsRequest $request, string $id)
    {
        $treatment = Treatments::findOrFail($id);
        $treatment->update($request->validated());
        if ($request->expectsJson()) return response()->json($treatment);
        return redirect()->route('treatments.index')->with('success', 'Tratamiento actualizado con éxito.');
    }

    public function destroy(Request $request, string $id)
    {
        Treatments::findOrFail($id)->delete();
        if ($request->expectsJson()) return response()->json(['message' => 'Tratamiento eliminado correctamente']);
        return redirect()->route('treatments.index')->with('success', 'Tratamiento eliminado.');
    }
}