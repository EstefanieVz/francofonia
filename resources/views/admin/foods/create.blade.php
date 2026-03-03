@extends('admin.layouts.app')

@section('content')

<h1>Registrar Alimento</h1>

<div class="card">
    <form action="{{ route('foods.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

```
    <label>Nombre</label>
    <input type="text" name="nombre" required>

    <label>Descripción</label>
    <textarea name="descripcion"></textarea>

    <label>Ingredientes</label>
    <textarea name="ingredientes"></textarea>

    <label>Equipo</label>
    <select name="team_id" required>
        @foreach($teams as $team)
            <option value="{{ $team->id }}">{{ $team->name }}</option>
        @endforeach
    </select>

    <label>Imagen</label>
    <input type="file" name="imagen">

    <button type="submit">Guardar</button>
</form>
```

</div>

@endsection
