<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>To Do List - Dashboard</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" />
    <link href="https://fonts.googleapis.com/css2?family=Homemade+Apple&family=Patrick+Hand&family=Lora:wght@400;700&display=swap" rel="stylesheet">
</head>
<body>

<div class="container">
    
    <div class="header-bar">
        <div class="user-info">
            <span class="material-symbols-outlined">account_circle</span>
            <div>
                Hola, <strong>{{ Auth::user()->username }}</strong>
                <span class="role-badge">{{ Auth::user()->role }}</span>
            </div>
        </div>

        <div class="header-actions">
            @can('admin-access')
                <a href="{{ route('users.index') }}" class="btn-admin">
                    <span class="material-symbols-outlined">manage_accounts</span> Usuarios
                </a>
            @endcan

            <form action="{{ route('logout') }}" method="POST" style="margin:0;">
                @csrf
                <button type="submit" class="btn-logout">
                    <span class="material-symbols-outlined">logout</span> Salir
                </button>
            </form>
        </div>
    </div>

    <h1 style="text-align:center; margin-bottom: 20px;">Mi Kanban</h1>

@can('create-task')
        <div class="input-card">
            <form action="{{ route('todos.store') }}" method="POST" style="display:flex; width:100%; gap:10px; flex-wrap:wrap; align-items: flex-start;">
                @csrf
                <input type="text" name="nombre_tarea" placeholder="Nueva tarea..." required style="flex-grow:1;">
                <textarea name="descripcion_tarea" placeholder="Detalles..." style="flex-grow:2;"></textarea>
                
                <select name="tag">
                    <option value="Planning">Planeación</option>     
                    <option value="Design">Diseño</option>
                    <option value="Development">Desarrollo</option>
                    <option value="Testing">Pruebas</option>
                    <option value="Launch">Lanzamiento</option>
                    <option value="Maintenance">Mantenimiento</option>
                </select>

                <button type="submit" class="btn-add">
                    <span class="material-symbols-outlined">add</span> Crear
                </button>
            </form>
        </div>
    @endcan

    <div class="kanban-board">
        @php
            $columns = [
                'To Do' => 'Por hacer',
                'Doing' => 'Haciendo',
                'In Review' => 'En Revisión',
                'Done' => 'Finalizado'
            ];
        @endphp

        @foreach($columns as $statusKey => $statusLabel)
            <div class="column">
                <div class="column-title">{{ $statusLabel }}</div>
                
                @foreach($todos as $todo)
                    @if($todo->estado == $statusKey)
                        <div class="post-it bg-{{ strtolower($todo->tag) }}">
                            <div class="meta">
                                <span>#{{ $todo->tag }}</span>
                                <small>{{ $todo->created_at->format('d/m') }}</small>
                            </div>
                            
                            <h4>{{ $todo->nombre_tarea }}</h4>
                            <p>{{ $todo->descripcion_tarea }}</p>
                            
                            <div class="actions">
                                @can('manage-task')
                                    <a href="{{ route('todos.edit', $todo->id) }}" class="btn-icon">
                                        <span class="material-symbols-outlined">edit_note</span>
                                    </a>
                                    
                                    <form action="{{ route('todos.destroy', $todo->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-icon" onclick="return confirm('¿Borrar?')" style="background:none; border:none; cursor:pointer;">
                                            <span class="material-symbols-outlined">delete</span>
                                        </button>
                                    </form>
                                @endcan
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>
        @endforeach
    </div>
</div>

</body>
</html>