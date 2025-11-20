<?php

require_once 'Bebidas.php';
require_once 'bebidaAzucarada.php';
require_once 'aguaMineral.php';

class Almacen
{

    protected $bebidas = [];
    private $filas;
    private $columnas;

    function almacenar(Bebidas $bebida, $fila, $columna)
    {
        $this->bebidas[$fila][$columna] = $bebida;
    }

    function calcularPrecioMarca($marca)
    {

        $total = 0;
        for ($i = 0; $i < count($this->bebidas); $i++) {

            for ($j = 0; $j < count($this->bebidas[$i]); $j++) {

                if ($this->bebidas[$i][$j] instanceof Bebidas && $this->bebidas[$i][$j]->getMarca() == $marca) {
                    $total += $this->bebidas[$i][$j]->getPrecio();
                }
            }
        }
        if ($total == 0) {
            return "No se ha encontrado esta marca en la coleccion de bebidas";
        } else {
            return $total;
        }
    }

    function calcularPrecioEstanteria(Bebidas $bebida, $fila)
    {

        $res = 0;
        for ($i = 0; $i < count($this->bebidas[$fila]); $i++) {

            if ($this->bebidas[$fila][$i] instanceof Bebidas) {

                $res += $this->bebidas[$fila][$i]->getPrecio();
            }
        }

        return $res;
    }

    function agregarProducto(Bebidas $bebida)
    {
        $flag = false;
        $id = $bebida->getID();

        for ($i = 0; $i < count($this->bebidas); $i++) {

            for ($j = 0; $j < count($this->bebidas[$i]); $j++) {

                if ($this->bebidas[$i][$j]->getID() == $id && $this->bebidas[$i][$j] instanceof Bebidas) {
                    $flag = true;
                }
            }
        }

        if ($flag) {
            return "No se puede añadir una bebida con el mismo identificador";
        } else {

            for ($i = 0; $i < count($this->bebidas); $i++) {

                for ($j = 0; $j < count($this->bebidas[$i]); $j++) {

                    if ($this->bebidas[$i][$j] == null) {
                        $this->bebidas[$i][$j] = $bebida;
                    }
                }
            }
        }
    }

    function eliminarProducto(Bebidas $bebida)
    {

        $flag = false;
        $id = $bebida->getID();

        for ($i = 0; $i < count($this->bebidas); $i++) {

            for ($j = 0; $j < count($this->bebidas[$i]); $j++) {

                if ($this->bebidas[$i][$j] instanceof Bebidas && $this->bebidas[$i][$j]->getID() == $id) {
                    $this->bebidas[$i][$j] = null;
                    $flag = true;
                }
            }
        }

        if (!$flag) {
            return "No se ha encontrado esta bebida en la coleccion";
        }
    }


    public function __construct($filas, $columnas)
    {
        $this->bebidas = [];

        for ($i = 0; $i < $filas; $i++) {
            $this->bebidas[$i] = [];

            for ($j = 0; $j < $columnas; $j++) {
                $this->bebidas[$i][$j] = null;
            }
        }
    }
}
