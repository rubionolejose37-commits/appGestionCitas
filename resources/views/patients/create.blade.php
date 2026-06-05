@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto p-6 mt-6">
    <div class="bg-gradient-to-r from-blue-600 to-blue-800 p-6 rounded-t-lg shadow-lg">
        <h1 class="text-3xl font-bold text-white">Registrar Nuevo Paciente</h1>
    </div>

    <form action="{{ route('patients.store') }}" method="POST" class="bg-white p-6 rounded-b-lg shadow-lg">
        @csrf

        <div class="grid grid-cols-2 gap-4 mb-6">
            @include('Partials.form-field', [
                'label' => 'Nombre',
                'name' => 'first_name',
                'type' => 'text',
                'required' => true
            ])

            @include('Partials.form-field', [
                'label' => 'Apellido',
                'name' => 'last_name',
                'type' => 'text',
                'required' => true
            ])
        </div>

        <div class="grid grid-cols-2 gap-4 mb-6">
            @include('Partials.form-field', [
                'label' => 'Fecha de Nacimiento',
                'name' => 'date_of_birth',
                'type' => 'date',
                'required' => true
            ])

            @include('Partials.form-field', [
                'label' => 'Género',
                'name' => 'gender',
                'type' => 'select',
                'options' => ['Masculino' => 'Masculino', 'Femenino' => 'Femenino', 'Otro' => 'Otro'],
                'required' => true
            ])
        </div>

        @include('Partials.form-field', [
            'label' => 'Teléfono',
            'name' => 'phone',
            'type' => 'tel',
            'required' => true
        ])

        @include('Partials.form-field', [
            'label' => 'Dirección',
            'name' => 'address',
            'type' => 'text',
            'required' => true
        ])

        @include('Partials.form-field', [
            'label' => 'Tipo de Sangre',
            'name' => 'blood_type',
            'type' => 'select',
            'options' => ['O+' => 'O+', 'O-' => 'O-', 'A+' => 'A+', 'A-' => 'A-', 'B+' => 'B+', 'B-' => 'B-', 'AB+' => 'AB+', 'AB-' => 'AB-'],
            'required' => true
        ])

        @include('Partials.form-buttons', [
            'submitText' => 'Guardar Paciente',
            'cancelRoute' => 'patients.index'
        ])
    </form>
</div>
@endsection