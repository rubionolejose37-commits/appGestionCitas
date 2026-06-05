@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto p-6 bg-white rounded-lg shadow-md mt-6">
    <h1 class="text-3xl font-bold text-blue-900 mb-8">Editar Medicamento</h1>

    <form action="{{ route('medications.update', $medication->id) }}" method="POST">
        @csrf
        @method('PUT')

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
            'label' => 'Nombre',
            'value' => $medication->name ?? '',
            'required' => true
        ])

        @include('Partials.form-field', [
            'type' => 'text',
            'name' => 'dosage',
            'label' => 'Dosis',
            'value' => $medication->dosage ?? '',
            'required' => true
        ])

        <div class="grid grid-cols-2 gap-4">
            <div>
                @include('Partials.form-field', [
                    'type' => 'text',
                    'name' => 'frequency',
                    'label' => 'Frecuencia',
                    'value' => $medication->frequency ?? '',
                    'required' => true
                ])
            </div>
            <div>
                @include('Partials.form-field', [
                    'type' => 'text',
                    'name' => 'duration',
                    'label' => 'Duración',
                    'value' => $medication->duration ?? '',
                    'required' => true
                ])
            </div>
        </div>

        @include('Partials.form-field', [
            'type' => 'text',
            'name' => 'provider',
            'label' => 'Proveedor',
            'value' => $medication->provider ?? '',
            'required' => true
        ])

        @include('Partials.form-field', [
            'type' => 'select',
            'name' => 'id_treatment',
            'label' => 'Tratamiento Vinculado',
            'options' => $treatments->pluck('name', 'id')->toArray(),
            'value' => $medication->id_treatment ?? '',
            'required' => true
        ])

        @include('Partials.form-field', [
            'type' => 'textarea',
            'name' => 'side_effects',
            'label' => 'Efectos Secundarios',
            'value' => $medication->side_effects ?? '',
            'rows' => 3,
            'required' => false
        ])

        @include('Partials.form-buttons', [
            'submitText' => 'Guardar Cambios',
            'cancelRoute' => 'medications.index'
        ])
    </form>
</div>
@endsection