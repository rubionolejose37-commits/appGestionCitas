@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto p-6 bg-white rounded-lg shadow-md mt-6">
    <h1 class="text-3xl font-bold text-blue-900 mb-8">Emitir Nuevo Diagnóstico</h1>
    <form action="{{ route('diagnoses.store') }}" method="POST" class="space-y-4">
        @csrf
        
        <div class="grid grid-cols-2 gap-4">
            <div>
                @include('Partials.form-field', [
                    'type' => 'select',
                    'name' => 'id_patient',
                    'label' => 'Paciente',
                    'options' => $patients->mapWithKeys(fn($p) => [$p->id => $p->first_name . ' ' . $p->last_name])->toArray(),
                    'required' => true
                ])
            </div>
            <div>
                @include('Partials.form-field', [
                    'type' => 'select',
                    'name' => 'id_doctor',
                    'label' => 'Médico Diagnosticador',
                    'options' => $doctors->mapWithKeys(fn($d) => [$d->id => $d->first_name . ' ' . $d->last_name])->toArray(),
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
                    'required' => true
                ])
            </div>
            <div>
                @include('Partials.form-field', [
                    'type' => 'select',
                    'name' => 'severity',
                    'label' => 'Gravedad',
                    'options' => ['Leve' => 'Leve', 'Moderado' => 'Moderado', 'Crítico' => 'Crítico'],
                    'required' => true
                ])
            </div>
        </div>
        
        @include('Partials.form-field', [
            'type' => 'text',
            'name' => 'diagnosis_type',
            'label' => 'Tipo de Diagnóstico',
            'placeholder' => 'Ej: Clínico / Presuntivo',
            'required' => true
        ])
        
        @include('Partials.form-field', [
            'type' => 'textarea',
            'name' => 'description',
            'label' => 'Descripción del Diagnóstico',
            'placeholder' => 'Detalles del diagnóstico',
            'rows' => 3,
            'required' => true
        ])
        
        @include('Partials.form-field', [
            'type' => 'textarea',
            'name' => 'recommendations',
            'label' => 'Recomendaciones',
            'placeholder' => 'Observaciones y recomendaciones',
            'rows' => 2,
            'required' => true
        ])
        
        @include('Partials.form-buttons', [
            'submitText' => 'Guardar Diagnóstico',
            'cancelRoute' => 'diagnoses.index'
        ])
    </form>
</div>
@endsection