<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Doctors;
use Illuminate\Http\Request;
use App\Http\Requests\StoreDoctorsRequest;
use App\Http\Requests\UpdateDoctorsRequest;

class DoctorsController extends Controller
{
    public function index(Request $request)
    {
        $doctors = Doctors::with(['appointments', 'diagnoses', 'treatments'])->get();
        if ($request->expectsJson()) return response()->json($doctors);
        return view('doctors.index', compact('doctors'));
    }

    public function create() { return view('doctors.create'); }

    public function store(StoreDoctorsRequest $request)
    {
        $doctor = Doctors::create($request->validated());
        if ($request->expectsJson()) return response()->json($doctor, 201);
        return redirect()->route('doctors.index')->with('success', 'Médico registrado con éxito.');
    }

    public function show(Request $request, string $id)
    {
        $doctor = Doctors::findOrFail($id);
        if ($request->expectsJson()) return response()->json($doctor);
        return view('doctors.show', compact('doctor'));
    }

    public function edit(string $id)
    {
        $doctor = Doctors::findOrFail($id);
        return view('doctors.edit', compact('doctor'));
    }

    public function update(UpdateDoctorsRequest $request, string $id)
    {
        $doctor = Doctors::findOrFail($id);
        $doctor->update($request->validated());
        if ($request->expectsJson()) return response()->json($doctor);
        return redirect()->route('doctors.index')->with('success', 'Médico actualizado con éxito.');
    }

    public function destroy(Request $request, string $id)
    {
        Doctors::findOrFail($id)->delete();
        if ($request->expectsJson()) return response()->json(['message' => 'Médico eliminado correctamente']);
        return redirect()->route('doctors.index')->with('success', 'Médico eliminado correctamente.');
    }
}