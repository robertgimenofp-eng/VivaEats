<?php

class Ingrediente implements JsonSerializable
{
    protected $id;
    protected $nombre;
    protected $precio_extra;
    protected $activo;

    public function __construct(
        $nombre = null,
        $precio_extra = null,
        $activo = null
    ) {
        if ($nombre !== null) {
            $this->nombre = $nombre;
        }
        if ($precio_extra !== null) {
            $this->precio_extra = $precio_extra;
        }
        if ($activo !== null) {
            $this->activo = $activo;
        }
    }

    public function jsonSerialize(): mixed
    {
        return [
            'id' => $this->id,
            'nombre' => $this->nombre,
            'precio_extra' => $this->precio_extra,
            'activo' => $this->activo
        ];
    }

    // Getters and Setters

    public function getId()
    {
        return $this->id;
    }

    public function getNombre()
    {
        return $this->nombre;
    }

    public function getPrecioExtra()
    {
        return $this->precio_extra;
    }

    public function getActivo()
    {
        return $this->activo;
    }

    public function setId($id)
    {
        $this->id = $id;
    }

    public function setNombre($nombre)
    {
        $this->nombre = $nombre;
    }

    public function setPrecioExtra($precio_extra)
    {
        $this->precio_extra = $precio_extra;
    }

    public function setActivo($activo)
    {
        $this->activo = $activo;
    }
}