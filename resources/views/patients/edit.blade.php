@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto p-6 bg-white rounded-lg shadow-md mt-6">
    <h1 class="text-3xl font-bold text-blue-900 mb-8">Editar Paciente: {{ $patient->first_name }}</h1>

    <form action="{{ route('patients.update', $patient->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-2 gap-4">
            <div>
                @include('Partials.form-field', [
                    'type' => 'text',
                    'name' => 'first_name',
                    'label' => 'Nombre',
                    'value' => $patient->first_name ?? '',
                    'required' => true
                ])
            </div>
            <div>
                @include('Partials.form-field', [
                    'type' => 'text',
                    'name' => 'last_name',
                    'label' => 'Apellido',
                    'value' => $patient->last_name ?? '',
                    'required' => true
                ])
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                @include('Partials.form-field', [
                    'type' => 'date',
                    'name' => 'date_of_birth',
                    'label' => 'Fecha de Nacimiento',
                    'value' => $patient->date_of_birth ?? '',
                    'required' => true
                ])
            </div>
            <div>
                @include('Partials.form-field', [
                    'type' => 'select',
                    'name' => 'gender',
                    'label' => 'Género',
                    'options' => ['Male' => 'Masculino', 'Female' => 'Femenino', 'Other' => 'Otro'],
                    'value' => $patient->gender ?? '',
                    'required' => true
                ])
            </div>
        </div>

        @include('Partials.form-field', [
            'type' => 'text',
            'name' => 'phone',
            'label' => 'Teléfono',
            'value' => $patient->phone ?? '',
            'required' => true
        ])

        @include('Partials.form-field', [
            'type' => 'text',
            'name' => 'address',
            'label' => 'Dirección',
            'value' => $patient->address ?? '',
            'required' => true
        ])

        @include('Partials.form-field', [
            'type' => 'text',
            'name' => 'blood_type',
            'label' => 'Tipo de Sangre',
            'value' => $patient->blood_type ?? '',
            'required' => true
        ])

        @include('Partials.form-buttons', [
            'submitText' => 'Guardar Cambios',
            'cancelRoute' => 'patients.index'
        ])
    </form>
</div>
@endsection