@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6">
    @include('Partials.header', [
        'title' => 'Citas Médicas',
        'createRoute' => 'appointments.create',
        'buttonText' => 'Nueva Cita'
    ])

    @include('Partials.alert')

    <div class="bg-white shadow-lg rounded-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-bold text-gray-600 uppercase">Paciente</th>
                        <th class="px-6 py-3 text-left text-xs font-bold text-gray-600 uppercase">Médico</th>
                        <th class="px-6 py-3 text-left text-xs font-bold text-gray-600 uppercase">Fecha</th>
                        <th class="px-6 py-3 text-left text-xs font-bold text-gray-600 uppercase">Hora</th>
                        <th class="px-6 py-3 text-left text-xs font-bold text-gray-600 uppercase">Estado</th>
                        <th class="px-6 py-3 text-center text-xs font-bold text-gray-600 uppercase">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 bg-white">
                    @forelse($appointments as $appointment)
                        <tr class="hover:bg-gray-50 transition duration-150">
                            <td class="px-6 py-4 text-sm text-gray-800">
                                {{ $appointment->patient?->first_name ?? 'N/A' }} {{ $appointment->patient?->last_name ?? '' }}
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-800">
                                {{ $appointment->doctor?->first_name ?? 'N/A' }} {{ $appointment->doctor?->last_name ?? '' }}
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600">{{ $appointment->appointment_date?->format('d/m/Y') ?? 'N/A' }}</td>
                            <td class="px-6 py-4 text-sm text-gray-600">{{ $appointment->appointment_date?->format('H:i') ?? 'N/A' }}</td>
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 text-xs font-semibold rounded-full {{ $appointment->status == 'Completada' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                    {{ $appointment->status }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                @include('Partials.table-actions', [
                                    'id' => $appointment->id,
                                    'editRoute' => 'appointments.edit',
                                    'deleteRoute' => 'appointments.destroy'
                                ])
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-4 text-center text-gray-500">No hay citas registradas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection