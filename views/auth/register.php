<form action="?controller=auth&action=processRegister" method="POST">
    <div>
        <label for="nombre">Nombre</label>
        <input type="text" id="nombre" name="nombre" required>
    </div>

    <div>
        <label for="email">Correo electrónico</label>
        <input type="email" id="email" name="email" required>
    </div>

    <div>
        <label for="password">Contraseña</label>
        <input type="password" id="password" name="password" required>
    </div>

    <div>
        <label for="telefono">Teléfono</label>
        <input type="tel" id="telefono" name="telefono">
    </div>

    <div>
        <label for="direccion">Dirección</label>
        <input type="text" id="direccion" name="direccion">
    </div>

    <div>
        <label for="fecha_nacimiento">Fecha de nacimiento</label>
        <input type="date" id="fecha_nacimiento" name="fecha_nacimiento">
    </div>
    
    <button type="submit">Registrarse</button>
</form>