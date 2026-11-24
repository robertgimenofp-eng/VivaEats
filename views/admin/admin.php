
<body>
    <section data-view ="productos">
        <form action = "" id="eliminarProducto">
            <input type="number" placeholder="QUE ID QUIERES ELIMINAR?" id="idProducto">
            <button type="submit">Eliminar</button>
        </form>
        <table>
            <thead>
                <tr>
                    <th>Id</th>
                    <th>Nombre</th>
                    <th>Descripción</th>
                    <th>Precio</th>
                    <th>Categoria</th>
                </tr>
            </thead>
            <tbody id="productos">
            </tbody>
        </table>
    </section>
    <script src="/views/admin/main.js"></script>
</body>

