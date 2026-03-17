<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=\, initial-scale=1.0">
    <title>Registro</title>
</head>
<body>
    @extends('layouts.app')
    @section('content')

    <h1>Registro de usuarios</h1>
    <form action="{{ route('registro.store') }}" method="POST">
        @csrf 
        <input type="text" name="name" placeholder="Nombre" class="form-control" required>
        <br>
        <input type="email" name="email" placeholder="Correo" class="form-control" required>
        <br>
        <input type="text" name="phone" placeholder="Telefono" class="form-control" required>
        <br>
        <input type="password" name="password" placeholder="Contrasena" class="form-control" required>
        <br>
        <input type="password" name="password_confirmation" placeholder="Confirmar contrasena" class="form-control" required>
        <br>

        <div class="form-check">
            <input type="checkbox" name="is_admin" value="1" >
            <label >Es administrador</label>
            
        </div>

        <button type="submit" class="btn btn-outline-primary">Guardar</button>
    </form>

    @endsection
</body>
</html>