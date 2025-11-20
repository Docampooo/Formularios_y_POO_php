<?php

    require_once 'Bebidas.php';

    class bebidaAzucarada extends Bebidas{

        private $azucar;
        private $promocion;
        public function __construct($id, $cantidad, $precio, $marca, $azucar, $promocion){

            $this->azucar = $azucar;
            $this->promocion = $promocion;

            parent::__construct($id, $cantidad, $precio, $marca);
        }
    }
?>