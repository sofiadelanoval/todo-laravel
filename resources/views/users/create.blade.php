<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nuevo Usuario</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" />
    <link href="https://fonts.googleapis.com/css2?family=Homemade+Apple&family=Patrick+Hand&family=Lora:wght@400;700&display=swap" rel="stylesheet">
</head>
<body>

<div class="container">
    <h1>Nuevo Colaborador</h1>

    <div class="input-card">
        <form action="{{ route('users.store') }}" method="POST" style="display:flex; flex-direction:column; gap:15px; width:100%;">
            @csrf

            <div>
                <label><strong>Usuario:</strong></label>
                <input type="text" name="username" required autocomplete="off">
            </div>

            <div>
                <label><strong>Contraseña:</strong></label>
                <input type="password" name="password" required placeholder="******">
            </div>

            <div>
                <label><strong>Rol y Permisos:</strong></label>
                <select name="role">
                    <option value="viewer">Viewer (Solo puede ver)</option>
                    <option value="creator">Creator (Puede crear y ver)</option>
                    <option value="editor">Editor (Ver, Editar, Borrar)</option>
                    <option value="admin">Admin (Control Total)</option>
                </select>
            </div>

            <div style="display:flex; align-items:center; gap:10px;">
                <label><strong>¿Usuario Activo?</strong></label>
                <input type="checkbox" name="is_active" checked style="width: 20px; height: 20px;">
            </div>

            <div style="display:flex; gap:10px; margin-top: 10px;">
                <button type="submit" class="btn-add">
                    <span class="material-symbols-outlined">save</span> Guardar Usuario
                </button>
                
                <a href="{{ route('todos.index') }}" class="btn-cancel">
                    <span class="material-symbols-outlined">cancel</span> Cancelar
                </a>
            </div>

        </form>
    </div>
</div>

</body>
</html>