<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Tarea</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" />
    <link href="https://fonts.googleapis.com/css2?family=Patrick+Hand&family=Roboto:wght@400;700&display=swap" rel="stylesheet">
</head>
<body>

<div class="container">
    <h1>Editar Tarea</h1>

    <div class="input-card">
        <form action="{{ route('todos.update', $todo->id) }}" method="POST" style="display:flex; width:100%; gap:10px; flex-wrap:wrap; align-items: flex-start;">
            @csrf
            @method('PUT') <input type="text" name="nombre_tarea" value="{{ $todo->nombre_tarea }}" required style="flex-grow:1;">
            <textarea name="descripcion_tarea" style="flex-grow:2;">{{ $todo->descripcion_tarea }}</textarea>
            
            <label>Estado:</label>
            <select name="estado">
                <option value="To Do" {{ $todo->estado == 'To Do' ? 'selected' : '' }}>To Do</option>
                <option value="Doing" {{ $todo->estado == 'Doing' ? 'selected' : '' }}>Doing</option>
                <option value="In Review" {{ $todo->estado == 'In Review' ? 'selected' : '' }}>In Review</option>
                <option value="Done" {{ $todo->estado == 'Done' ? 'selected' : '' }}>Done</option>
            </select>

            <label>Tag:</label>
            <select name="tag">
                <option value="Planning" {{ $todo->tag == 'Planning' ? 'selected' : '' }}>Planeación</option>
                <option value="Design" {{ $todo->tag == 'Design' ? 'selected' : '' }}>Diseño</option>
                <option value="Development" {{ $todo->tag == 'Development' ? 'selected' : '' }}>Desarrollo</option>
                <option value="Testing" {{ $todo->tag == 'Testing' ? 'selected' : '' }}>Pruebas</option>
                <option value="Launch" {{ $todo->tag == 'Launch' ? 'selected' : '' }}>Lanzamiento</option>
                <option value="Maintenance" {{ $todo->tag == 'Maintenance' ? 'selected' : '' }}>Mantenimiento</option>
            </select>

            <button type="submit" class="btn-add">
                <span class="material-symbols-outlined">save</span> Actualizar
            </button>
            <a href="{{ route('todos.index') }}" class="btn-cancel">
                <span class="material-symbols-outlined">cancel</span> Cancelar
            </a>
        </form>
    </div>
</div>
</body>
</html>