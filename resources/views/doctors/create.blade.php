@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto p-6 bg-white rounded-lg shadow-md mt-6">
    <h1 class="text-3xl font-bold text-blue-900 mb-8">Registrar Nuevo Médico</h1>

    <form action="{{ route('doctors.store') }}" method="POST" class="space-y-4">
        @csrf
        
        <div class="grid grid-cols-2 gap-4">
            <div>
                @include('Partials.form-field', [
                    'type' => 'text',
                    'name' => 'first_name',
                    'label' => 'Nombre',
                    'placeholder' => 'Nombre del médico',
                    'required' => true
                ])
            </div>
            <div>
                @include('Partials.form-field', [
                    'type' => 'text',
                    'name' => 'last_name',
                    'label' => 'Apellido',
                    'placeholder' => 'Apellido del médico',
                    'required' => true
                ])
            </div>
        </div>
        
        <div class="grid grid-cols-2 gap-4">
            <div>
                @include('Partials.form-field', [
                    'type' => 'text',
                    'name' => 'specialty',
                    'label' => 'Especialidad',
                    'placeholder' => 'Ej: Cardiología',
                    'required' => true
                ])
            </div>
            <div>
                @include('Partials.form-field', [
                    'type' => 'text',
                    'name' => 'phone',
                    'label' => 'Teléfono',
                    'placeholder' => 'Número de teléfono',
                    'required' => true
                ])
            </div>
        </div>
        
        @include('Partials.form-field', [
            'type' => 'email',
            'name' => 'email',
            'label' => 'Email',
            'placeholder' => 'correo@ejemplo.com',
            'required' => true
        ])
        
        <div class="grid grid-cols-2 gap-4">
            <div>
                @include('Partials.form-field', [
                    'type' => 'text',
                    'name' => 'license_number',
                    'label' => 'Número de Licencia Médica',
                    'placeholder' => 'Licencia médica',
                    'required' => true
                ])
            </div>
            <div>
                @include('Partials.form-field', [
                    'type' => 'number',
                    'name' => 'years_of_experience',
                    'label' => 'Años de Experiencia',
                    'placeholder' => '0',
                    'required' => true
                ])
            </div>
        </div>
        
        @include('Partials.form-buttons', [
            'submitText' => 'Guardar Médico',
            'cancelRoute' => 'doctors.index'
        ])
    </form>
</div>
@endsection