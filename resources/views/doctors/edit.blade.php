@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto p-6 bg-white rounded-lg shadow-md mt-6">
    <h1 class="text-3xl font-bold text-blue-900 mb-8">Editar Médico: {{ $doctor->first_name }}</h1>

    <form action="{{ route('doctors.update', $doctor->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-2 gap-4">
            <div>
                @include('Partials.form-field', [
                    'type' => 'text',
                    'name' => 'first_name',
                    'label' => 'Nombre',
                    'value' => $doctor->first_name ?? '',
                    'required' => true
                ])
            </div>
            <div>
                @include('Partials.form-field', [
                    'type' => 'text',
                    'name' => 'last_name',
                    'label' => 'Apellido',
                    'value' => $doctor->last_name ?? '',
                    'required' => true
                ])
            </div>
        </div>

        @include('Partials.form-field', [
            'type' => 'text',
            'name' => 'specialty',
            'label' => 'Especialidad',
            'value' => $doctor->specialty ?? '',
            'required' => true
        ])

        @include('Partials.form-field', [
            'type' => 'text',
            'name' => 'phone',
            'label' => 'Teléfono',
            'value' => $doctor->phone ?? '',
            'required' => true
        ])

        @include('Partials.form-field', [
            'type' => 'email',
            'name' => 'email',
            'label' => 'Email',
            'value' => $doctor->email ?? '',
            'required' => true
        ])

        @include('Partials.form-field', [
            'type' => 'text',
            'name' => 'license_number',
            'label' => 'Licencia Médica',
            'value' => $doctor->license_number ?? '',
            'required' => true
        ])

        @include('Partials.form-field', [
            'type' => 'number',
            'name' => 'years_of_experience',
            'label' => 'Años de Experiencia',
            'value' => $doctor->years_of_experience ?? '',
            'required' => true
        ])

        @include('Partials.form-buttons', [
            'submitText' => 'Guardar Cambios',
            'cancelRoute' => 'doctors.index'
        ])
    </form>
</div>
@endsection