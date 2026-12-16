
<div id="adminPanel">

    <header>
        <h1>Panel de administración</h1>
    </header>

    <nav aria-label="Navegación de administración">
        <button type="button" data-view="productos">
            Productos
        </button>

        <button type="button" data-view="pedidos">
            Pedidos
        </button>

        <button type="button" data-view="usuarios">
            Usuarios
        </button>
    </nav>

    <main id="contenidoAdmin">

        <section id="vista-productos">
            <h2>Gestión de productos</h2>
            
            <div id="filtrosProductos">

                <div>
                    <label for="buscarProducto">Buscar por nombre:</label>
                    <input type="text" id="buscarProducto" placeholder="Nombre del producto">
                </div>

                <div>
                    <label for="filtrarCategoria">Categoría:</label>
                    <select id="filtrarCategoria">
                        <option value="">Todas las categorías</option>
                        <option value="1">Hamburguesas</option>
                        <option value="2">Bowls</option>
                        <option value="3">Wraps</option>
                        <option value="4">Snacks</option>
                        <option value="5">Bebidas</option>
                    </select>
                </div>

                <div>
                    <label for="precioMinimo">Precio mínimo:</label>
                    <input type="number" id="precioMinimo" min="0" step="0.01">
                </div>

                <div>
                    <label for="precioMaximo">Precio máximo:</label>
                    <input type="number" id="precioMaximo" min="0" step="0.01">
                </div>

                <div>
                    <label for="ordenProductos">Ordenar por:</label>
                    <select id="ordenProductos">
                        <option value="">Sin ordenar</option>
                        <option value="nombreAsc">Nombre (A-Z)</option>
                        <option value="nombreDesc">Nombre (Z-A)</option>
                        <option value="precioAsc">Precio (menor a mayor)</option>
                        <option value="precioDesc">Precio (mayor a menor)</option>
                    </select>
                </div>

                <button type="button" id="limpiarFiltrosProductos">
                    Limpiar filtros
                </button>

            </div>

            <button type="button" id="crearProducto">
                Añadir producto
            </button>

            <form id="formularioProducto" hidden>
                <h3>Nuevo producto</h3>

                <label for="nombre">Nombre:</label>
                <input type="text" id="nombre" name="nombre" required>

                <label for="descripcion">Descripción:</label>
                <textarea id="descripcion" name="descripcion" required></textarea>

                <label for="precio">Precio:</label>
                <input type="number" id="precio" name="precio" step="0.01" min="0" required>

                <label for="categoria_id">Categoría:</label>
                <select id="categoria_id" name="categoria_id" required>
                    <option value="">Selecciona una categoría</option>
                    <option value="1">Hamburguesas</option>
                    <option value="2">Bowls</option>
                    <option value="3">Wraps</option>
                    <option value="4">Snacks</option>
                    <option value="5">Bebidas</option>
                </select>

                <label for="imagen">Imagen:</label>
                <input type="text" id="imagen" name="imagen" required>

                <button type="submit">Guardar producto</button>
                <button type="button" id="cancelarProducto">Cancelar</button>
            </form>

            <table>
                <thead>
                    <tr>
                        <th>Id</th>
                        <th>Nombre</th>
                        <th>Precio</th>
                        <th>Descripción</th>
                        <th>Categoria</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody id="productos"></tbody>
            </table>
        </section>

        
        <section id="vista-pedidos" hidden>
            <h2>Gestión de pedidos</h2>

            <div class="filtrosPedidos">
                <label for="filtrarEstado">Filtrar por estado:</label>
                <select id="filtrarEstado">
                    <option value="">Todos los estados</option>
                    <option value="pendiente">Pendiente</option> 
                    <option value="confirmado">Confirmado</option>
                    <option value="preparando">Preparando</option>
                    <option value="enviado">Enviado</option>
                    <option value="entregado">Entregado</option>
                    <option value="cancelado">Cancelado</option>
                </select>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Usuario</th>
                        <th>Email</th>
                        <th>Fecha</th>
                        <th>Estado</th>
                        <th>Subtotal</th>
                        <th>Descuento</th>
                        <th>Total</th>
                        <th>Estado del pago</th>
                        <th>Acciones</th>
                    </tr>
                </thead>

                <tbody id="pedidos"></tbody>
            </table>

            <div id="detallesPedido" hidden>
                <h3>Detalles del pedido</h3>

                <table>
                    <thead>
                        <tr>
                            <th>Artículo</th>
                            <th>Precio unitario</th>
                            <th>Cantidad</th>
                            <th>Subtotal</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>

                    <tbody id="lineasPedido"></tbody>
                </table>

                <div id="formularioAgregarArticulo">

                    <h4>Añadir artículo al pedido</h4>

                    <label for="tipoArticulo">Tipo de artículo:</label>
                    <select id="tipoArticulo">
                        <option value="producto">Producto</option>
                        <option value="oferta">Oferta</option>
                    </select>

                    <label for="articuloSeleccionado">Artículo:</label>
                    <select id="articuloSeleccionado">
                        <option value="">Selecciona un artículo</option>
                    </select>

                    <label for="cantidadArticulo">Cantidad:</label>
                    <input
                        type="number"
                        id="cantidadArticulo"
                        min="1"
                        value="1"
                    >

                    <button type="button" id="agregarArticulo">
                        Añadir artículo
                    </button>

                </div>

                <button type="button" id="cerrarDetalles">
                    Cerrar detalles
                </button>
            </div>

        </section>


        
        <section id="vista-usuarios" hidden>
            <h2>Gestión de usuarios</h2>

            <button type="button" id="crearUsuario">
                Añadir usuario
            </button>

            <form id="formularioUsuario" hidden>
                <h3>Datos del usuario</h3>

                <label for="nombreUsuario">Nombre:</label>
                <input type="text" id="nombreUsuario" name="nombre" required>

                <label for="emailUsuario">Email:</label>
                <input type="email" id="emailUsuario" name="email" required>

                <label for="passwordUsuario">Contraseña:</label>
                <input type="password" id="passwordUsuario" name="password">

                <label for="telefonoUsuario">Teléfono:</label>
                <input type="text" id="telefonoUsuario" name="telefono">

                <label for="direccionUsuario">Dirección:</label>
                <input type="text" id="direccionUsuario" name="direccion">

                <label for="fechaNacimientoUsuario">Fecha de nacimiento:</label>
                <input type="date" id="fechaNacimientoUsuario" name="fecha_nacimiento">

                <label for="rolUsuario">Rol:</label>
                <select id="rolUsuario" name="rol" required>
                    <option value="usuario">Usuario</option>
                    <option value="admin">Administrador</option>
                </select>

                <button type="submit">Guardar usuario</button>
                <button type="button" id="cancelarUsuario">Cancelar</button>
            </form>

            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Email</th>
                        <th>Teléfono</th>
                        <th>Dirección</th>
                        <th>Fecha de nacimiento</th>
                        <th>Rol</th>
                        <th>Acciones</th>
                    </tr>
                </thead>

                <tbody id="usuarios"></tbody>
            </table>
            <div id="historialPedidosUsuario" hidden>
                <h3 id="tituloHistorialPedidos"></h3>

                <button type="button" id="cerrarHistorialPedidos">
                    Cerrar historial
                </button>

                <table>
                    <thead>
                        <tr>
                            <th>ID pedido</th>
                            <th>Fecha</th>
                            <th>Estado</th>
                            <th>Subtotal</th>
                            <th>Descuento</th>
                            <th>Total</th>
                            <th>Estado del pago</th>
                        </tr>
                    </thead>
                    <tbody id="listaHistorialPedidos"></tbody>
                </table>
            </div>
        </section>


    </main>

</div>

<script src="/views/admin/main.js" defer></script>
<script src="/views/admin/productos.js" defer></script>
<script src="/views/admin/pedidos.js" defer></script>
<script src="/views/admin/usuarios.js" defer></script>


