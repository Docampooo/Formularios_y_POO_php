<?php

class Libro
{

    private $autor;
    public function getAutor()
    {
        return $this->autor;
    }
    public function printAutor()
    {
        echo ($this->autor);
    }

    private $titulo;
    public function getTitulo()
    {
        return $this->titulo;
    }
    public function printTitulo()
    {
        echo ($this->titulo);
    }

    private $paginas;
    public function getPaginas()
    {
        return $this->paginas;
    }

    private $refLibro;
    public function setRefLibro($refLibro)
    {

        if (strlen($refLibro) > 3) {

            $this->refLibro = $refLibro;
        } else {
            echo ("La referencia del libro ha de tener mas de 3 caracteres <br>");
        }
    }

    public function getRefLibro(){
        return $this->refLibro;
    }

    public function printLibro()
    {

        echo ("El autor del libro es: " . $this->printAutor() . "<br>");
        echo ("El titulo del libro es: " . $this->printTitulo() . "<br>");
        echo ("El libro cuenta con : " . $this->paginas . " paginas <br>");
        echo ("La referencia del libro es: " . $this->getRefLibro(). "<br>");
        echo ("se ha prestado un total de " . $this->getPrestado(). " veces <br");

        if ($this->contieneCD) {
            echo ("El libro contiene CD");
        } else {
            echo ("El libro no contiene CD");
        }
    }

    private $prestado;
    public function setPrestado()
    {
        $this->prestado++;
    }
    public function getPrestado()
    {
        return $this->prestado;
    }

    private $contieneCD;
    public function contieneCD()
    {
        $this->contieneCD = true;
    }

    public function __construct($autor, $titulo, $paginas, $refLibro, $prestado)
    {
        $this->autor = $autor;
        $this->titulo = $titulo;
        $this->paginas = $paginas;
        $this->setRefLibro($refLibro);
        $this->prestado = $prestado;
        $this->contieneCD = false;
    }
}

$libro = new Libro("Javi", "los cuarenta ladrones", "200", "12000", "3");
$libro->printLibro();
