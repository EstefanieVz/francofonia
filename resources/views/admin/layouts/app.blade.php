<!DOCTYPE html>

<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel Admin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

```
<style>
    body {
        font-family: Arial, sans-serif;
        background: #f4f4f4;
        margin: 0;
    }

    .sidebar {
        width: 220px;
        background: #111;
        color: white;
        height: 100vh;
        position: fixed;
        padding: 20px;
    }

    .sidebar h2 {
        margin-bottom: 30px;
    }

    .sidebar a {
        color: white;
        text-decoration: none;
        display: block;
        margin-bottom: 15px;
    }

    .content {
        margin-left: 240px;
        padding: 40px;
    }

    .card {
        background: white;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }

    input, textarea, select {
        width: 100%;
        padding: 10px;
        margin-bottom: 15px;
    }

    button {
        background: black;
        color: white;
        padding: 10px 20px;
        border: none;
        cursor: pointer;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    table th, table td {
        padding: 10px;
        border-bottom: 1px solid #ddd;
    }

</style>
```

</head>
<body>

<div class="sidebar">
    <h2>Admin</h2>
    <a href="{{ route('foods.index') }}">Alimentos</a>
    <a href="{{ route('teams.index') }}">Equipos</a>
    <a href="{{ route('stands.index') }}">Stands</a>
    <a href="{{ route('participants.index') }}">Participantes</a>

</div>

<div class="content">
    @yield('content')
</div>

</body>
</html>
