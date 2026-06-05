<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Appointments;
use App\Models\Patients;
use App\Models\Doctors;
use Illuminate\Http\Request;

class AppointmentsController extends Controller
{
    public function index(Request $request)
    {
        $appointments = Appointments::with(['patient', 'doctor'])->get();
        if ($request->expectsJson()) return response()->json($appointments);
        return view('appointments.index', compact('appointments'));
    }

    public function create()
    {
        $patients = Patients::all();
        $doctors  = Doctors::all();
        return view('appointments.create', compact('patients', 'doctors'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_patients'      => 'required',
            'id_doctors'       => 'required',
            'appointment_date' => 'required|date',
            'appointment_time' => 'required',
            'reason'           => 'required|string',
        ]);

        // ✅ Combinar fecha + hora en un solo campo
        $fechaHora = $request->appointment_date . ' ' . $request->appointment_time;

        $cita = Appointments::create([
            'id_patients'      => $request->id_patients,
            'id_doctors'       => $request->id_doctors,
            'appointment_date' => $fechaHora,
            'reason'           => $request->reason,
            'status'           => $request->status ?? 'Pendiente',
            'room'             => $request->room ?? 'Consultorio 1',
            'notes'            => $request->notes ?? null,
        ]);

        if ($request->expectsJson()) return response()->json($cita, 201);
        return redirect()->route('appointments.index')->with('success', 'Cita creada.');
    }

    public function show(Request $request, string $id)
    {
        $appointment = Appointments::with(['patient', 'doctor'])->findOrFail($id);
        if ($request->expectsJson()) return response()->json($appointment);
        return view('appointments.show', compact('appointment'));
    }

    public function edit(string $id)
    {
        $appointment = Appointments::findOrFail($id);
        $patients    = Patients::all();
        $doctors     = Doctors::all();
        return view('appointments.edit', compact('appointment', 'patients', 'doctors'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'id_patients'      => 'required',
            'id_doctors'       => 'required',
            'appointment_date' => 'required|date',
            'appointment_time' => 'required',
            'reason'           => 'required|string',
        ]);

        // ✅ Combinar fecha + hora en un solo campo
        $fechaHora = $request->appointment_date . ' ' . $request->appointment_time;

        $appointment = Appointments::findOrFail($id);
        $appointment->update([
            'id_patients'      => $request->id_patients,
            'id_doctors'       => $request->id_doctors,
            'appointment_date' => $fechaHora,
            'reason'           => $request->reason,
            'status'           => $request->status ?? $appointment->status,
            'room'             => $request->room ?? $appointment->room,
            'notes'            => $request->notes ?? null,
        ]);

        if ($request->expectsJson()) return response()->json($appointment);
        return redirect()->route('appointments.index')->with('success', 'Cita actualizada.');
    }

    public function destroy(Request $request, string $id)
    {
        Appointments::findOrFail($id)->delete();
        if ($request->expectsJson()) return response()->json(['message' => 'Cita eliminada correctamente']);
        return redirect()->route('appointments.index')->with('success', 'Cita eliminada.');
    }
}