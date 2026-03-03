@extends('admin.layouts.app')

@section('content')
<h1>Editar Stand</h1>

<form action="{{ route('stands.update', $stand) }}" method="POST">
    @csrf
    @method('PUT')

    <input type="text" name="nombre" value="{{ $stand->nombre }}" placeholder="Nombre">

    <input type="text" name="descripcion" value="{{ $stand->descripcion }}" placeholder="Descripción">

    <input type="number" name="numero_mesa" value="{{ $stand->numero_mesa }}" placeholder="Número de mesa">

    <select name="team_id">
        @foreach($teams as $team)
            <option value="{{ $team->id }}" 
                {{ $stand->team_id == $team->id ? 'selected' : '' }}>
                {{ $team->nombre_equipo }}
            </option>
        @endforeach
    </select>

    <select name="collaborator_id">
        @foreach($collaborators as $user)
            <option value="{{ $user->id }}" 
                {{ $stand->collaborator_id == $user->id ? 'selected' : '' }}>
                {{ $user->name }}
            </option>
        @endforeach
    </select>

    <label>
        Activo
        <input type="checkbox" name="activo" 
            {{ $stand->activo ? 'checked' : '' }}>
    </label>

    <button type="submit">Actualizar</button>
</form>
@endsection