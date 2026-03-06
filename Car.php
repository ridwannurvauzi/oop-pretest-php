<?php

class Car {
    public $name;
    public $brand;

    public function startEngine() {
        echo "Mesin mobil $this->name dinyalakan <br>";
    }

    public function stopEngine() {
        echo "Mesin mobil $this->name dimatikan <br>";
        }
}