<?php

require_once __DIR__ . '/../interfaces/iTolson.php';

class Element implements iTolson {
    private $color;
    private $marca;
    private $modelo;
    private $velocidad;
    private $caballaje;
    private $plazas;

    public function __construct($color, $marca, $modelo, $velocidad, $caballaje, $plazas) {
        $this->color = $color;
        $this->marca = $marca;
        $this->modelo = $modelo;
        $this->velocidad = $velocidad;
        $this->caballaje = $caballaje;
        $this->plazas = $plazas;
    }

    

    // Getters
    public function getColor() {
        return $this->color;
    }

    public function getMarca() {
        return $this->marca;
    }



    public function getModelo() {
        return $this->modelo;
    }

    public function getVelocidad() {
        return $this->velocidad;
    }




    public function getCaballaje() {
        return $this->caballaje;
    }

    public function getPlazas() {
        return $this->plazas;
    }





    
    public function setColor($color) {
        $this->color = $color;
    }



    public function setMarca($marca) {
        $this->marca = $marca;
    }

    public function setModelo($modelo) {
        $this->modelo = $modelo;
    }



    public function setVelocidad($velocidad) {
        $this->velocidad = $velocidad;
    }

    public function setCaballaje($caballaje) {
        $this->caballaje = $caballaje;
    }


    public function setPlazas($plazas) {
        $this->plazas = $plazas;
    }




 
    public function tolson() {
        $data = [
            'color' => $this->color,
            'marca' => $this->marca,
            'modelo' => $this->modelo,
            'velocidad' => $this->velocidad,
            'caballaje' => $this->caballaje,
            'plazas' => $this->plazas
        ];
        return json_encode($data, JSON_PRETTY_PRINT);
    }
}
