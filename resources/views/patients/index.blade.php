@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6">
    @include('Partials.header', [
        'title' => 'Gestión de Pacientes',
        'createRoute' => 'patients.create',
        'buttonText' => 'Nuevo Paciente'
    ])

    @include('Partials.alert')

    <div class="bg-white shadow-md rounded-lg overflow-x-auto">
        <table class="min-w-full leading-normal">
            <thead>
                <tr class="bg-gray-50 border-b border-gray-200 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                    <th class="px-5 py-3">ID</th>
                    <th class="px-5 py-3">Nombre</th>
                    <th class="px-5 py-3">Apellido</th>
                    <th class="px-5 py-3">Fecha de Nacimiento</th>
                    <th class="px-5 py-3">Género</th>
                    <th class="px-5 py-3">Teléfono</th>
                    <th class="px-5 py-3">Dirección</th>
                    <th class="px-5 py-3">Tipo de Sangre</th>
                    <th class="px-5 py-3 text-center">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @foreach($patients as $patient)
                    <tr class="text-sm text-gray-700 hover:bg-gray-50">
                        <td class="px-5 py-4 whitespace-nowrap">{{ $patient->id }}</td>
                        <td class="px-5 py-4 whitespace-nowrap">{{ $patient->first_name }}</td>
                        <td class="px-5 py-4 whitespace-nowrap">{{ $patient->last_name }}</td>
                        <td class="px-5 py-4 whitespace-nowrap">{{ \Carbon\Carbon::parse($patient->date_of_birth)->format('d/m/Y') }}</td>
                        <td class="px-5 py-4 whitespace-nowrap">{{ $patient->gender }}</td>
                        <td class="px-5 py-4 whitespace-nowrap">{{ $patient->phone }}</td>
                        <td class="px-5 py-4 whitespace-nowrap">{{ $patient->address }}</td>
                        <td class="px-5 py-4 whitespace-nowrap">{{ $patient->blood_type }}</td>
                        <td class="px-5 py-4 whitespace-nowrap text-center">
                            <div class="flex justify-center">
                                @include('Partials.table-actions', [
                                    'id' => $patient->id,
                                    'editRoute' => 'patients.edit',
                                    'deleteRoute' => 'patients.destroy'
                                ])
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection