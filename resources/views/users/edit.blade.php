<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Usuario</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" />
    <link href="https://fonts.googleapis.com/css2?family=Patrick+Hand&family=Homemade+Apple&family=Roboto:wght@400;700&display=swap" rel="stylesheet">
</head>
<body>

<div class="container">
    
    <div class="header-bar">
        <div class="user-info" style="background-color: #ffcc80;">
            <span class="material-symbols-outlined">edit_square</span>
            Editando: {{ $user->username }}
        </div>
    </div>

    <div class="input-card">
        <form action="{{ route('users.update', $user->id) }}" method="POST" style="display:flex; flex-direction:column; gap:15px; width:100%;">
            @csrf
            @method('PUT') 

            <div>
                <label>Usuario:</label>
                <input type="text" name="username" value="{{ $user->username }}" required>
            </div>

            <div>
                <label>Contraseña: <small>(Dejar vacío para mantener la actual)</small></label>
                <input type="password" name="password" placeholder="******">
            </div>

            <div>
                <label>Rol:</label>
                <select name="role">
                    <option value="viewer" {{ $user->role == 'viewer' ? 'selected' : '' }}>Viewer</option>
                    <option value="creator" {{ $user->role == 'creator' ? 'selected' : '' }}>Creator</option>
                    <option value="editor" {{ $user->role == 'editor' ? 'selected' : '' }}>Editor</option>
                    <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Admin</option>
                </select>
            </div>

            <div style="background: #fff3cd; padding: 10px; border-radius: 5px; border: 1px dashed #e0a800;">
                <label style="display:flex; align-items:center; gap:10px; cursor: pointer;">
                    <input type="checkbox" name="is_active" {{ $user->is_active ? 'checked' : '' }} style="width: 20px; height: 20px;">
                    <strong>Usuario Activo</strong>
                </label>
                <small style="display:block; margin-top:5px; color: #666;">
                    * Desmarcar para bloquear acceso.
                </small>
            </div>

            <div style="display:flex; gap:10px; margin-top: 10px;">
                <button type="submit" class="btn-add">
                    <span class="material-symbols-outlined">save</span> Guardar
                </button>
                <a href="{{ route('users.index') }}" class="btn-cancel">
                    <span class="material-symbols-outlined">cancel</span> Cancelar
                </a>
            </div>

        </form>
    </div>
</div>
</body>
</html>