<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Directorio de Usuarios</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" />
    <link href="https://fonts.googleapis.com/css2?family=Patrick+Hand&family=Homemade+Apple&family=Roboto:wght@400;700&display=swap" rel="stylesheet">
</head>
<body>

<div class="container">
    
    <div class="header-bar">
        <div class="user-info" style="background-color: #e1bee7;"> 
            <span class="material-symbols-outlined">group</span> Directorio
        </div>
        <div class="header-actions">
            <a href="{{ route('users.create') }}" class="btn-new">
                <span class="material-symbols-outlined">person_add</span> Nuevo
            </a>
            <a href="{{ route('todos.index') }}" class="btn-back" style="background: #333;">
                <span class="material-symbols-outlined">arrow_back</span> Volver
            </a>
        </div>
    </div>

    <div class="input-card" style="display: block;">
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="border-bottom: 2px solid #333;">
                    <th style="text-align: left; padding: 10px;">Usuario</th>
                    <th style="text-align: left; padding: 10px;">Permisos</th>
                    <th style="text-align: center; padding: 10px;">Estado</th>
                    <th style="text-align: right; padding: 10px;">Editar</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                <tr style="border-bottom: 1px dashed #ccc;">
                    <td style="padding: 15px 10px; font-family: 'Patrick Hand'; font-size: 1.2rem;">
                        {{ $user->username }}
                    </td>
                    <td style="padding: 15px 10px;">
                        <span class="role-badge">{{ $user->role }}</span>
                    </td>
                    <td style="padding: 15px 10px; text-align: center;">
                        @if($user->is_active)
                            <span style="color: green; font-family: 'Patrick Hand', cursive; font-size: 1.2rem; font-weight: bold;">Activo</span>
                        @else
                            <span style="color: red; font-family: 'Patrick Hand', cursive; font-size: 1.2rem; font-weight: bold;" text-decoration: line-through;">Inactivo</span>
                        @endif
                    </td>
                    <td style="padding: 15px 10px; text-align: right;">
                        <a href="{{ route('users.edit', $user->id) }}" class="btn-icon">
                            <span class="material-symbols-outlined">edit</span>
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
</body>
</html>