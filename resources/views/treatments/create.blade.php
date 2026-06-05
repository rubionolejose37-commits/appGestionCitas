@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto p-6 bg-white rounded-lg shadow-md mt-6">
    <h1 class="text-3xl font-bold text-blue-900 mb-8">Crear Plan de Tratamiento</h1>
    <form action="{{ route('treatments.store') }}" method="POST" class="space-y-4">
        @csrf

        @if($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @include('Partials.form-field', [
            'type' => 'text',
            'name' => 'name',
            'label' => 'Nombre del Tratamiento',
            'placeholder' => 'Ej: Tratamiento Antibiótico Completo',
            'required' => true
        ])

        <div class="grid grid-cols-2 gap-4">
            <div>
                @include('Partials.form-field', [
                    'type' => 'select',
                    'name' => 'id_diagnosis',
                    'label' => 'Vincular al Diagnóstico',
                    'options' => $diagnoses->mapWithKeys(function($d) {
                        return [$d->id => $d->descripcion ?? $d->tipo_diagnostico ?? 'Diagnóstico #'.$d->id];
                    })->toArray(),
                    'required' => true
                ])
            </div>
            <div>
                @include('Partials.form-field', [
                    'type' => 'select',
                    'name' => 'id_doctor',
                    'label' => 'Médico Responsable',
                    'options' => $doctors->mapWithKeys(function($d) {
                        return [$d->id => ($d->nombre ?? $d->name ?? '') . ' ' . ($d->apellido ?? $d->last_name ?? '')];
                    })->toArray(),
                    'required' => true
                ])
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                @include('Partials.form-field', [
                    'type' => 'text',
                    'name' => 'duration',
                    'label' => 'Duración Total',
                    'placeholder' => 'Ej: 7 días / 2 semanas',
                    'required' => true
                ])
            </div>
            <div>
                @include('Partials.form-field', [
                    'type' => 'text',
                    'name' => 'administration_frequency',
                    'label' => 'Frecuencia de Administración',
                    'placeholder' => 'Ej: Cada 8 horas',
                    'required' => true
                ])
            </div>
        </div>

        @include('Partials.form-field', [
            'type' => 'select',
            'name' => 'status',
            'label' => 'Estado del Tratamiento',
            'options' => ['En Curso' => 'En Curso', 'Pausado' => 'Pausado', 'Completado' => 'Completado'],
            'value' => 'En Curso',
            'required' => true
        ])

        @include('Partials.form-field', [
            'type' => 'textarea',
            'name' => 'description',
            'label' => 'Descripción Detallada',
            'placeholder' => 'Detalles del tratamiento',
            'rows' => 3,
            'required' => false
        ])

        @include('Partials.form-buttons', [
            'submitText' => 'Guardar Tratamiento',
            'cancelRoute' => 'treatments.index'
        ])
    </form>
</div>
@endsection