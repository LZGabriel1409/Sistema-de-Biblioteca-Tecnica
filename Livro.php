<?php

class Livro {
    private string $titulo;
    private string $autor;
    private int $ano;
    private string $genero;

    public function __construct(string $titulo, string $autor, int $ano, string $genero) {
        $this->titulo = $titulo;
        $this->autor = $autor;
        $this->ano = $ano;
        $this->genero = $genero;
    }

    public function getDetalhes(): string {
        return $this->titulo . " (" . $this->ano . ")";
    }

    public function getAutor(): string {
        return $this->autor;
    }

    public function getGenero(): string {
        return $this->genero;
    }
}