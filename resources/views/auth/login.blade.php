<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Iniciar Sesión</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" />
    <link href="https://fonts.googleapis.com/css2?family=Patrick+Hand&family=Homemade+Apple&family=Roboto:wght@400;700&display=swap" rel="stylesheet">
</head>
<body>

<div class="container login-wrapper"> <h1 style="margin-bottom: 20px; font-size: 3rem;">Mi Agenda</h1>

    <div class="login-card">
        <form action="{{ route('login.post') }}" method="POST" style="width:100%;">
            @csrf
            
            <div style="margin-bottom: 15px;">
                <label>Usuario:</label>
                <input type="text" name="username" required placeholder="ej. admin" autofocus>
            </div>

            <div style="margin-bottom: 15px;">
                <label>Contraseña:</label>
                <input type="password" name="password" required placeholder="******">
            </div>

            <button type="submit" class="btn-add btn-center">
                Entrar
            </button>
        </form>
        
        @if ($errors->any())
            <div class="alert-danger">
                {{ $errors->first() }}
            </div>
        @endif
    </div>
</div>

</body>
</html>