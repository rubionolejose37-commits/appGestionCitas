<div class="d-flex gap-2">
    <a href="{{ route($route . '.edit', $id) }}" class="btn btn-warning btn-sm">Editar</a>
    
    <form action="{{ route($route . '.destroy', $id) }}" method="POST" onsubmit="return confirm('¿Estás seguro?')">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
    </form>
</div>