@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6">
    @include('Partials.header', [
        'title' => 'Gestión de Médicos',
        'createRoute' => 'doctors.create',
        'buttonText' => 'Nuevo Médico'
    ])

    @include('Partials.alert')

    <div class="bg-white shadow-md rounded-lg overflow-x-auto">
        <table class="min-w-full leading-normal">
            <thead>
                <tr class="bg-gray-50 border-b border-gray-200 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                    <th class="px-5 py-3">ID</th>
                    <th class="px-5 py-3">Nombre</th>
                    <th class="px-5 py-3">Apellido</th>
                    <th class="px-5 py-3">Especialidad</th>
                    <th class="px-5 py-3">Teléfono</th>
                    <th class="px-5 py-3">Email</th>
                    <th class="px-5 py-3">Licencia</th>
                    <th class="px-5 py-3 text-center">Años Exp.</th>
                    <th class="px-5 py-3 text-center">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @foreach($doctors as $doctor)
                    <tr class="text-sm text-gray-700 hover:bg-gray-50">
                        <td class="px-5 py-4">{{ $doctor->id }}</td>
                        <td class="px-5 py-4">{{ $doctor->first_name }}</td>
                        <td class="px-5 py-4">{{ $doctor->last_name }}</td>
                        <td class="px-5 py-4">{{ $doctor->specialty }}</td>
                        <td class="px-5 py-4">{{ $doctor->phone }}</td>
                        <td class="px-5 py-4">{{ $doctor->email }}</td>
                        <td class="px-5 py-4">{{ $doctor->license_number }}</td>
                        <td class="px-5 py-4 text-center">{{ $doctor->years_of_experience }}</td>
                        <td class="px-5 py-4 text-center">
                            @include('Partials.table-actions', [
                                'id' => $doctor->id,
                                'editRoute' => 'doctors.edit',
                                'deleteRoute' => 'doctors.destroy'
                            ])
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection