@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6">
    @include('Partials.header', [
        'title' => 'Gestión de Tratamientos',
        'createRoute' => 'treatments.create',
        'buttonText' => 'Nuevo Tratamiento'
    ])

    @include('Partials.alert')
    <div class="bg-white shadow-md rounded-lg overflow-hidden">
        <table class="min-w-full leading-normal">
            <thead>
                <tr class="bg-gray-50 border-b border-gray-200 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                    <th class="px-5 py-3">Tratamiento</th>
                    <th class="px-5 py-3">Diagnóstico</th>
                    <th class="px-5 py-3">Médico</th>
                    <th class="px-5 py-3">Duración</th>
                    <th class="px-5 py-3">Administración</th>
                    <th class="px-5 py-3">Estado</th>
                    <th class="px-5 py-3 text-center">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @foreach($treatments as $treatment)
                    <tr class="text-sm text-gray-700 hover:bg-gray-50">
                        <td class="px-5 py-4 font-semibold text-blue-700">{{ $treatment->name }}</td>
                        <td class="px-5 py-4">{{ $treatment->diagnosis->descripcion ?? $treatment->diagnosis->tipo_diagnostico ?? 'Diagnóstico #'.$treatment->id_diagnosis }}</td>
                        <td class="px-5 py-4">{{ ($treatment->doctor->nombre ?? $treatment->doctor->name ?? '') . ' ' . ($treatment->doctor->apellido ?? $treatment->doctor->last_name ?? '') }}</td>
                        <td class="px-5 py-4">{{ $treatment->duration }}</td>
                        <td class="px-5 py-4">{{ $treatment->administration_frequency }}</td>
                        <td class="px-5 py-4"><span class="bg-green-100 text-green-800 px-2 py-1 rounded text-xs font-bold">{{ $treatment->status }}</span></td>
                        <td class="px-5 py-4 text-center">
                            @include('Partials.table-actions', [
                                'id' => $treatment->id,
                                'editRoute' => 'treatments.edit',
                                'deleteRoute' => 'treatments.destroy'
                            ])
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection