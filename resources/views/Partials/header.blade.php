<!-- Header con título y botón crear -->
<div class="flex justify-between items-center mb-8 bg-gradient-to-r from-blue-600 to-blue-800 p-6 rounded-lg shadow-lg">
    <h1 class="text-3xl font-bold text-white">{{ $title }}</h1>
    @if(isset($createRoute))
        <a href="{{ route($createRoute) }}" class="bg-white hover:bg-gray-100 text-blue-700 font-bold py-2 px-6 rounded-lg shadow-md transition duration-200 flex items-center gap-2">
            <span class="text-xl">+</span> {{ $buttonText ?? 'Add New' }}
        </a>
    @endif
</div>
