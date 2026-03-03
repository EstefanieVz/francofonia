@extends('admin.layouts.app')

@section('content')
<h1>Crear Stand</h1>

<form action="{{ route('stands.store') }}" method="POST">
    @csrf

    <input type="text" name="nombre" placeholder="Nombre">

    <input type="text" name="descripcion" placeholder="Descripción">

    <input type="number" name="numero_mesa" placeholder="Número de mesa">

    <select name="team_id">
        @foreach($teams as $team)
            <option value="{{ $team->id }}">{{ $team->nombre_equipo }}</option>
        @endforeach
    </select>

    <select name="collaborator_id">
        @foreach($collaborators as $user)
            <option value="{{ $user->id }}">{{ $user->name }}</option>
        @endforeach
    </select>

    <label>
        Activo
        <input type="checkbox" name="activo">
    </label>

    <button type="submit">Guardar</button>
</form>

@endsection