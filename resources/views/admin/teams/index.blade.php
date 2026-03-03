@extends('admin.layouts.app')

@section('content')

<h1>Lista de Equipos</h1>

<a href="{{ route('teams.create') }}">
    <button>+ Nuevo Equipo</button>
</a>

<br><br>

<div class="card">
    <table>
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Stand</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($teams as $team)
                <tr>
                    <td>{{ $team->name }}</td>
                    <td>{{ $team->stand }}</td>
                    <td>
                        <a href="{{ route('teams.edit', $team->id) }}">Editar</a>

```
                    <form action="{{ route('teams.destroy', $team->id) }}" 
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
