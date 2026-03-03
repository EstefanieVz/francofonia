@extends('admin.layouts.app')

@section('content')

<h1>Registrar Equipo</h1>

<div class="card">
    <form action="{{ route('teams.store') }}" method="POST">
        @csrf

    <label>Nombre del equipo</label>
    <input type="text" name="nombre_equipo" required>

    <label>Responsable</label>
    <input type="text" name="responsable" required>

    <button type="submit">Guardar</button>
</form>


</div>

@endsection
