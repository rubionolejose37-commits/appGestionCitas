@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6">
    @include('Partials.header', [
        'title' => 'Gestión de Diagnósticos',
        'createRoute' => 'diagnoses.create',
        'buttonText' => 'Nuevo Diagnóstico'
    ])

    @include('Partials.alert')

    <div class="bg-white shadow-lg rounded-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full leading-normal">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-200 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                        <th class="px-5 py-3">Fecha</th>
                        <th class="px-5 py-3">Paciente</th>
                        <th class="px-5 py-3">Médico</th>
                        <th class="px-5 py-3">Tipo</th>
                        <th class="px-5 py-3">Gravedad</th>
                        <th class="px-5 py-3">Descripción</th>
                        <th class="px-5 py-3 text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($diagnoses as $diagnosis)
                        <tr class="text-sm text-gray-700 hover:bg-gray-50">
                            <td class="px-5 py-4">{{ $diagnosis->diagnosis_date?->format('d/m/Y H:i') ?? 'N/A' }}</td>
                            <td class="px-5 py-4">{{ $diagnosis->patient?->first_name ?? 'N/A' }} {{ $diagnosis->patient?->last_name ?? '' }}</td>
                            <td class="px-5 py-4">{{ $diagnosis->doctor?->first_name ?? 'N/A' }} {{ $diagnosis->doctor?->last_name ?? '' }}</td>
                            <td class="px-5 py-4 font-semibold">{{ $diagnosis->diagnosis_type }}</td>
                            <td class="px-5 py-4">
                                <span class="bg-red-100 text-red-800 px-2 py-1 rounded text-xs font-bold">{{ $diagnosis->severity }}</span>
                            </td>
                            <td class="px-5 py-4">{{ substr($diagnosis->description, 0, 50) }}...</td>
                            <td class="px-5 py-4 text-center">
                                @include('Partials.table-actions', [
                                    'id' => $diagnosis->id,
                                    'editRoute' => 'diagnoses.edit',
                                    'deleteRoute' => 'diagnoses.destroy'
                                ])
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-4 text-center text-gray-500">No hay diagnósticos registrados</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection