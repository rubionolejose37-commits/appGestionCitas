<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Medications;
use App\Models\Treatments;
use Illuminate\Http\Request;
use App\Http\Requests\StoreMedicationsRequest;
use App\Http\Requests\UpdateMedicationsRequest;

class MedicationsController extends Controller
{
    public function index(Request $request)
    {
        $medications = Medications::with('treatment')->get();
        if ($request->expectsJson()) return response()->json($medications);
        return view('medications.index', compact('medications'));
    }

    public function create()
    {
        $treatments = Treatments::all();
        return view('medications.create', compact('treatments'));
    }

    public function store(StoreMedicationsRequest $request)
    {
        $medication = Medications::create($request->validated());
        if ($request->expectsJson()) return response()->json($medication, 201);
        return redirect()->route('medications.index')->with('success', 'Medicamento registrado con éxito.');
    }

    public function show(Request $request, string $id)
    {
        $medication = Medications::with('treatment')->findOrFail($id);
        if ($request->expectsJson()) return response()->json($medication);
        return view('medications.show', compact('medication'));
    }

    public function edit(string $id)
    {
        $medication = Medications::with('treatment')->findOrFail($id);
        $treatments = Treatments::all();
        return view('medications.edit', compact('medication', 'treatments'));
    }

    public function update(UpdateMedicationsRequest $request, string $id)
    {
        $medication = Medications::findOrFail($id);
        $medication->update($request->validated());
        if ($request->expectsJson()) return response()->json($medication);
        return redirect()->route('medications.index')->with('success', 'Medicamento actualizado.');
    }

    public function destroy(Request $request, string $id)
    {
        Medications::findOrFail($id)->delete();
        if ($request->expectsJson()) return response()->json(['message' => 'Medicamento eliminado correctamente']);
        return redirect()->route('medications.index')->with('success', 'Medicamento eliminado.');
    }
}