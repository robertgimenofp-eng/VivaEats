
<?php

class Oferta implements JsonSerializable
{
    protected $id;
    protected $nombre;
    protected $descripcion;
    protected $tipo;
    protected $valor;
    protected $imagen;
    protected $fecha_inicio;
    protected $fecha_fin;
    protected $activa;
    protected $productos = [];

    public function __construct(
        $nombre = null,
        $descripcion = null,
        $tipo = null,
        $valor = null,
        $imagen = null,
        $fecha_inicio = null,
        $fecha_fin = null,
        $activa = null
    ) {
        $this->nombre = $nombre;
        $this->descripcion = $descripcion;
        $this->tipo = $tipo;
        $this->valor = $valor;
        $this->imagen = $imagen;
        $this->fecha_inicio = $fecha_inicio;
        $this->fecha_fin = $fecha_fin;
        $this->activa = $activa;
    }

    public function setId($id)
    {
        $this->id = $id;
    }

    public function setProductos($productos)
    {
        $this->productos = $productos;
    }

    public function setImagen($imagen)
    {
        $this->imagen = $imagen;
    }

    public function getId()
    {
        return $this->id;
    }

    public function getNombre()
    {
        return $this->nombre;
    }

    public function getDescripcion()
    {
        return $this->descripcion;
    }

    public function getTipo()
    {
        return $this->tipo;
    }

    public function getValor()
    {
        return $this->valor;
    }

    public function getProductos()
    {
        return $this->productos;
    }

    public function getImagen()
    {
        return $this->imagen;
    }

    public function jsonSerialize(): mixed
    {
        return [
            'id' => $this->id,
            'nombre' => $this->nombre,
            'descripcion' => $this->descripcion,
            'tipo' => $this->tipo,
            'valor' => $this->valor,
            'imagen' => $this->imagen,
            'fecha_inicio' => $this->fecha_inicio,
            'fecha_fin' => $this->fecha_fin,
            'activa' => $this->activa,
            'productos' => $this->productos
        ];
    }
}
