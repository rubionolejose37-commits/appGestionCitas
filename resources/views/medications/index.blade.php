@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6">
    @include('Partials.header', [
        'title' => 'Gestión de Medicamentos',
        'createRoute' => 'medications.create',
        'buttonText' => 'Nuevo Medicamento'
    ])

    @include('Partials.alert')

    <div class="bg-white shadow-md rounded-lg overflow-hidden">
        <table class="min-w-full leading-normal">
            <thead>
                <tr class="bg-gray-50 border-b border-gray-200 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                    <th class="px-5 py-3">Nombre Fármaco</th>
                    <th class="px-5 py-3">Dosis</th>
                    <th class="px-5 py-3">Frecuencia</th>
                    <th class="px-5 py-3">Proveedor</th>
                    <th class="px-5 py-3">Tratamiento Vinculado</th>
                    <th class="px-5 py-3 text-center">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @foreach($medications as $medication)
                    <tr class="text-sm text-gray-700 hover:bg-gray-50">
                        <td class="px-5 py-4 font-semibold">{{ $medication->name }}</td>
                        <td class="px-5 py-4">{{ $medication->dosage }}</td>
                        <td class="px-5 py-4">{{ $medication->frequency }}</td>
                        <td class="px-5 py-4 text-gray-600">{{ $medication->provider }}</td>
                        <td class="px-5 py-4 text-blue-600 font-medium">{{ $medication->treatment->name ?? 'Sin tratamiento' }}</td>
                        <td class="px-5 py-4 text-center">
                            @include('Partials.table-actions', [
                                'id' => $medication->id,
                                'editRoute' => 'medications.edit',
                                'deleteRoute' => 'medications.destroy'
                            ])
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection