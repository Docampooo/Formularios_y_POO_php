<?php

    require_once 'Bebidas.php';

    class AguaMineral extends Bebidas{

        private $origen;
        public function __construct($id, $cantidad, $precio, $marca,$origen){

            $this->origen = $origen;
            parent::__construct($id, $cantidad, $precio, $marca);
        }
    }
?>