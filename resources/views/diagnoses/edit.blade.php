@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto p-6 bg-white rounded-lg shadow-md mt-6">
    <h1 class="text-3xl font-bold text-blue-900 mb-8">Editar Diagnóstico</h1>

    <form action="{{ route('diagnoses.update', $diagnosis->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-2 gap-4">
            <div>
                @include('Partials.form-field', [
                    'type' => 'select',
                    'name' => 'id_patient',
                    'label' => 'Paciente',
                    'options' => $patients->mapWithKeys(fn($p) => [$p->id => $p->first_name . ' ' . $p->last_name])->toArray(),
                    'value' => $diagnosis->id_patient,
                    'required' => true
                ])
            </div>
            <div>
                @include('Partials.form-field', [
                    'type' => 'select',
                    'name' => 'id_doctor',
                    'label' => 'Médico Diagnosticador',
                    'options' => $doctors->mapWithKeys(fn($d) => [$d->id => $d->first_name . ' ' . $d->last_name])->toArray(),
                    'value' => $diagnosis->id_doctor,
                    'required' => true
                ])
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                @include('Partials.form-field', [
                    'type' => 'datetime-local',
                    'name' => 'diagnosis_date',
                    'label' => 'Fecha',
                    'value' => $diagnosis->diagnosis_date?->format('Y-m-d\TH:i'),
                    'required' => true
                ])
            </div>
            <div>
                @include('Partials.form-field', [
                    'type' => 'select',
                    'name' => 'severity',
                    'label' => 'Gravedad',
                    'options' => ['Leve' => 'Leve', 'Moderado' => 'Moderado', 'Crítico' => 'Crítico'],
                    'value' => $diagnosis->severity,
                    'required' => true
                ])
            </div>
        </div>

        @include('Partials.form-field', [
            'type' => 'text',
            'name' => 'diagnosis_type',
            'label' => 'Tipo de Diagnóstico',
            'value' => $diagnosis->diagnosis_type,
            'required' => true
        ])

        @include('Partials.form-field', [
            'type' => 'textarea',
            'name' => 'description',
            'label' => 'Descripción del Diagnóstico',
            'value' => $diagnosis->description,
            'rows' => 3,
            'required' => true
        ])

        @include('Partials.form-field', [
            'type' => 'textarea',
            'name' => 'recommendations',
            'label' => 'Recomendaciones',
            'value' => $diagnosis->recommendations,
            'rows' => 2,
            'required' => true
        ])

        @include('Partials.form-buttons', [
            'submitText' => 'Guardar Cambios',
            'cancelRoute' => 'diagnoses.index'
        ])
    </form>
</div>
@endsection