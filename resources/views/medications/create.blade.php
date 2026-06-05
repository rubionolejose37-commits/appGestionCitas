@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto p-6 bg-white rounded-lg shadow-md mt-6">
    <h1 class="text-3xl font-bold text-blue-900 mb-8">Registrar Nuevo Medicamento</h1>
    
    <form action="{{ route('medications.store') }}" method="POST" class="space-y-4">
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
            'label' => 'Nombre del Medicamento',
            'placeholder' => 'Ej: Paracetamol',
            'required' => true
        ])
        
        @include('Partials.form-field', [
            'type' => 'text',
            'name' => 'provider',
            'label' => 'Proveedor Farmacéutico',
            'placeholder' => 'Ej: InkaFarma S.A.',
            'required' => true
        ])
        
        <div class="grid grid-cols-3 gap-4">
            <div>
                @include('Partials.form-field', [
                    'type' => 'text',
                    'name' => 'dosage',
                    'label' => 'Dosis',
                    'placeholder' => 'Ej: 500 mg',
                    'required' => true
                ])
            </div>
            <div>
                @include('Partials.form-field', [
                    'type' => 'text',
                    'name' => 'frequency',
                    'label' => 'Frecuencia',
                    'placeholder' => 'Ej: Cada 8 horas',
                    'required' => true
                ])
            </div>
            <div>
                @include('Partials.form-field', [
                    'type' => 'text',
                    'name' => 'duration',
                    'label' => 'Duración',
                    'placeholder' => 'Ej: 5 días',
                    'required' => true
                ])
            </div>
        </div>
        
        @include('Partials.form-field', [
            'type' => 'select',
            'name' => 'id_treatment',
            'label' => 'Vincular al Tratamiento',
            'options' => $treatments->pluck('name', 'id')->toArray(),
            'required' => true
        ])
        
        @include('Partials.form-field', [
            'type' => 'text',
            'name' => 'side_effects',
            'label' => 'Efectos Secundarios Conocidos',
            'placeholder' => 'Ej: Somnolencia ligera',
            'required' => false
        ])
        
        @include('Partials.form-buttons', [
            'submitText' => 'Guardar Medicamento',
            'cancelRoute' => 'medications.index'
        ])
    </form>
</div>
@endsection