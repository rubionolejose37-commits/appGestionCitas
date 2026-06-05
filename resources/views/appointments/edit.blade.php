@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto p-6 mt-6">
    <div class="bg-gradient-to-r from-blue-600 to-blue-800 p-6 rounded-t-lg shadow-lg">
        <h1 class="text-3xl font-bold text-white">Editar Cita Médica</h1>
    </div>

    <form action="{{ route('appointments.update', $appointment->id) }}" method="POST" class="bg-white p-6 rounded-b-lg shadow-lg">
        @csrf
        @method('PUT')

        @include('Partials.form-field', [
            'label'    => 'Paciente',
            'name'     => 'id_patients',
            'type'     => 'select',
            'value'    => $appointment->id_patients,
            'options'  => $patients->mapWithKeys(function($patient) {
                return [$patient->id => $patient->first_name . ' ' . $patient->last_name];
            }),
            'required' => true
        ])

        @include('Partials.form-field', [
            'label'    => 'Médico',
            'name'     => 'id_doctors',
            'type'     => 'select',
            'value'    => $appointment->id_doctors,
            'options'  => $doctors->mapWithKeys(function($doctor) {
                return [$doctor->id => $doctor->first_name . ' ' . $doctor->last_name];
            }),
            'required' => true
        ])

        <div class="grid grid-cols-2 gap-4 mb-6">
            @include('Partials.form-field', [
                'label'    => 'Fecha',
                'name'     => 'appointment_date',
                'type'     => 'date',
                'value'    => $appointment->appointment_date?->format('Y-m-d'),
                'required' => true
            ])

            @include('Partials.form-field', [
                'label'    => 'Hora',
                'name'     => 'appointment_time',
                'type'     => 'time',
                'value'    => $appointment->appointment_date?->format('H:i'),
                'required' => true
            ])
        </div>

        @include('Partials.form-field', [
            'label'    => 'Consultorio',
            'name'     => 'room',
            'type'     => 'select',
            'value'    => $appointment->room,
            'options'  => [
                'Consultorio 1' => 'Consultorio 1',
                'Consultorio 2' => 'Consultorio 2',
                'Consultorio 3' => 'Consultorio 3',
                'Consultorio 4' => 'Consultorio 4',
                'Consultorio 5' => 'Consultorio 5',
            ],
            'required' => true
        ])

        @include('Partials.form-field', [
            'label'    => 'Estado',
            'name'     => 'status',
            'type'     => 'select',
            'value'    => $appointment->status,
            'options'  => [
                'Pendiente'   => 'Pendiente',
                'Completada'  => 'Completada',
                'Cancelada'   => 'Cancelada',
                'scheduled'   => 'Scheduled',
            ],
            'required' => true
        ])

        @include('Partials.form-field', [
            'label'       => 'Motivo de la Cita',
            'name'        => 'reason',
            'type'        => 'textarea',
            'value'       => $appointment->reason,
            'rows'        => 3,
            'required'    => true,
            'placeholder' => 'Describe el motivo de la consulta...'
        ])

        @include('Partials.form-field', [
            'label'       => 'Notas Adicionales',
            'name'        => 'notes',
            'type'        => 'textarea',
            'value'       => $appointment->notes,
            'rows'        => 2,
            'placeholder' => 'Notas opcionales...'
        ])

        @include('Partials.form-buttons', [
            'submitText'  => 'Actualizar Cita',
            'cancelRoute' => 'appointments.index'
        ])
    </form>
</div>
@endsection