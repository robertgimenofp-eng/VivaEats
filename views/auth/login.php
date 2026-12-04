<form action="?controller=auth&action=processLogin" method="POST">
    <div>
        <label for="email">Correo electrónico</label>
        <input type="email" id="email" name="email" required>
    </div>

    <div>
        <label for="password">Contraseña</label>
        <input type="password" id="password" name="password" required>
    </div>

    <button type="submit">Iniciar sesión</button>
</form>