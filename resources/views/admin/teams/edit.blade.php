@extends('admin.layouts.app')

@section('content')

<h1>Editar Equipo</h1>

<div class="card">
    <form action="{{ route('teams.update', $team->id) }}" method="POST">
        @csrf
        @method('PUT')

    <label>Nombre del equipo</label>
    <input type="text" name="name" value="{{ $team->name }}" required>

    <label>Stand</label>
    <input type="text" name="stand" value="{{ $team->stand }}">

    <button type="submit">Actualizar</button>
</form>

</div>

@endsection
