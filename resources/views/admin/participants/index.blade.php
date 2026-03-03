@extends('admin.layouts.app')

@section('content')
<h1>Lista de Participantes</h1>

<a href="{{ route('participants.create') }}">Crear Participante</a>

<table border="1">
    <thead>
        <tr>
            <th>Nombre</th>
            <th>Ciudad</th>
            <th>Sexo</th>
            <th>Usuario</th>
            <th>Visitas últimos 30 min</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        @foreach($participants as $participant)
            <tr>
                <td>
                    {{ $participant->nombre }}
                    {{ $participant->apellido_paterno }}
                </td>
                <td>{{ $participant->ciudad }}</td>
                <td>{{ $participant->sexo }}</td>
                <td>{{ $participant->user->name ?? '-' }}</td>
                <td>{{ $participant->visitsLast30Minutes() }}</td>
                <td>
                    <a href="{{ route('participants.edit', $participant) }}">Editar</a>

                    <form action="{{ route('participants.destroy', $participant) }}" method="POST">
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