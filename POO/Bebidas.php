<?php

abstract class Bebidas
{

    private $id;
    private $cantidad;
    private $precio;
    private $marca;

    public function getId()
    {
        return $this->id;
    }

    public function getPrecio()
    {
        return $this->precio;
    }

    public function getMarca()
    {
        return $this->marca;
    }

    public function getCantidad()
    {
        return $this->cantidad;
    }

    public function __construct($id, $cantidad, $precio, $marca)
    {

        $this->id = $id;
        $this->cantidad = $cantidad;
        $this->precio = $precio;
        $this->marca = $marca;
    }
}
