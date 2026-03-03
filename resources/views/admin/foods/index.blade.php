@extends('admin.layouts.app')

@section('content')

<h1>Lista de Alimentos</h1>

<a href="{{ route('foods.create') }}">
    <button>+ Nuevo Alimento</button>
</a>

<br><br>

<div class="card">
    <table>
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Equipo</th>
                <th>Imagen</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($foods as $food)
                <tr>
                    <td>{{ $food->nombre }}</td>
                    <td>{{ $food->team->name ?? 'Sin equipo' }}</td>
                    <td>
                        @if($food->imagen)
                            <img src="{{ asset('storage/foods/'.$food->imagen) }}" width="60">
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('foods.edit', $food->id) }}">Editar</a>

```
                    <form action="{{ route('foods.destroy', $food->id) }}" 
                          method="POST" 
                          style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit">Eliminar</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
```

</div>

@endsection
