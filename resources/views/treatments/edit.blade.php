@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto p-6 bg-white rounded-lg shadow-md mt-6">
    <h1 class="text-3xl font-bold text-blue-900 mb-8">Editar Tratamiento</h1>

    <form action="{{ route('treatments.update', $treatment->id) }}" method="POST">
        @csrf
        @method('PUT')

        @include('Partials.form-field', [
            'type' => 'text',
            'name' => 'nombre',
            'label' => 'Nombre del Tratamiento',
            'value' => $treatment->nombre ?? '',
            'required' => true
        ])

        @include('Partials.form-field', [
            'type' => 'textarea',
            'name' => 'descripcion',
            'label' => 'Descripción',
            'value' => $treatment->descripcion ?? '',
            'rows' => 3,
            'required' => false
        ])

        <div class="grid grid-cols-2 gap-4">
            <div>
                @include('Partials.form-field', [
                    'type' => 'text',
                    'name' => 'duracion',
                    'label' => 'Duración',
                    'value' => $treatment->duracion ?? '',
                    'required' => true
                ])
            </div>
            <div>
                @include('Partials.form-field', [
                    'type' => 'text',
                    'name' => 'frecuencia_administracion',
                    'label' => 'Frecuencia de Administración',
                    'value' => $treatment->frecuencia_administracion ?? '',
                    'required' => true
                ])
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                @include('Partials.form-field', [
                    'type' => 'select',
                    'name' => 'diagnostico_id',
                    'label' => 'Diagnóstico',
                    'options' => $diagnoses->pluck('tipo_diagnostico', 'id')->toArray(),
                    'value' => $treatment->diagnostico_id ?? '',
                    'required' => true
                ])
            </div>
            <div>
                @include('Partials.form-field', [
                    'type' => 'select',
                    'name' => 'medico_id',
                    'label' => 'Médico',
                    'options' => $doctors->pluck('last_name', 'id')->toArray(),
                    'value' => $treatment->medico_id ?? '',
                    'required' => true
                ])
            </div>
        </div>

        @include('Partials.form-field', [
            'type' => 'select',
            'name' => 'estado',
            'label' => 'Estado',
            'options' => ['En Curso' => 'En Curso', 'Pausado' => 'Pausado', 'Completado' => 'Completado'],
            'value' => $treatment->estado ?? 'En Curso',
            'required' => true
        ])

        @include('Partials.form-buttons', [
            'submitText' => 'Guardar Cambios',
            'cancelRoute' => 'treatments.index'
        ])
    </form>
</div>
@endsection