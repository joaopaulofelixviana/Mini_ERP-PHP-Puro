<?php
// filepath: /models/Cupom.php

class Cupom {
    private $id;
    private $codigo;
    private $tipo;
    private $valor;
    private $minimo;
    private $valido_ate;

    public function __construct($id, $codigo, $tipo, $valor, $minimo, $valido_ate) {
        $this->id = $id;
        $this->codigo = $codigo;
        $this->tipo = $tipo;
        $this->valor = $valor;
        $this->minimo = $minimo;
        $this->valido_ate = $valido_ate;
    }

    public static function listar() {
        // Implemente a lógica para buscar todos os cupons do banco de dados
        // Este é apenas um espaço reservado, substitua pela sua lógica de banco de dados real
        return [
            new Cupom(1, 'CUPOM10', 'percentual', 10, 50, '2024-12-31'),
            new Cupom(2, 'CUPOM20', 'fixo', 20, 100, '2024-12-31')
        ];
    }

    public static function criar($codigo, $tipo, $valor, $minimo, $valido_ate) {
        // Implemente a lógica para criar um novo cupom no banco de dados
        // Este é apenas um espaço reservado, substitua pela sua lógica de banco de dados real.
    }

    public static function buscarPorId($id) {
        // Implemente a lógica para buscar um cupom pelo seu ID no banco de dados.
        // Este é apenas um espaço reservado, substitua pela sua lógica de banco de dados real.
        // Por exemplo, voce poderia usar uma consulta de banco de dados como:
        // SELECT * FROM cupons WHERE id = $id
        // então criar um novo objeto Cupom com os dados recuperados
        // Dummy data para demonstração 
        if ($id == 1) {
            return new Cupom(1, 'CUPOM10', 'percentual', 10, 50, '2024-12-31');
        } else {
            return null;
        }
    }

     public static function excluir($id) {
        // Implemente a lógica para excluir um cupom pelo seu ID do banco de dados.
        // Este é apenas um espaço reservado, substitua pela sua lógica de banco de dados real.
    }

    public function getId() {
        return $this->id;
    }

    public function getCodigo() {
        return $this->codigo;
    }

    public function getTipo() {
        return $this->tipo;
    }

    public function getValor() {
        return $this->valor;
    }

    public function getMinimo() {
        return $this->minimo;
    }

    public function getValidoAte() {
        return $this->valido_ate;
    }
}
?> 