@extends('admin.layouts.app')

@section('content')

<h1>Lista de Stands</h1>

<a href="{{ route('stands.create') }}">
    <button>+ Nuevo Stand</button>
</a>

<table border="1">
    <thead>
        <tr>
            <th>Nombre</th>
            <th>Mesa</th>
            <th>Equipo</th>
            <th>Colaborador</th>
            <th>Activo</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        @foreach($stands as $stand)
            <tr>
                <td>{{ $stand->nombre }}</td>
                <td>{{ $stand->numero_mesa }}</td>
                <td>{{ $stand->team->nombre_equipo ?? '-' }}</td>
                <td>{{ $stand->collaborator->name ?? '-' }}</td>
                <td>{{ $stand->activo ? 'Sí' : 'No' }}</td>
                <td>
                    <a href="{{ route('stands.edit', $stand) }}">Editar</a>
                    <form action="{{ route('stands.destroy', $stand) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit">Eliminar</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

@endsection
