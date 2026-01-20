<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mi Perfil</title>
</head>
<body>

    <h2>Mi información personal</h2>

    <form>
        <label>Usuario:</label><br>
        <input type="text" value="{{ $user->name }}" disabled><br><br>

        <label>Email:</label><br>
        <input type="email" value="{{ $user->email }}" disabled><br><br>

        <label>Rol:</label><br>
        <input type="text" value="{{ $user->role }}" disabled><br><br>
    </form>

</body>
</html>
