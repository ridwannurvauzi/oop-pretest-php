<?php

class Person {
    public $firstName;
    public $lastName;

    public function sayHello($name) {
    echo "Hello $name, nama saya $this->firstName $this->lastName <br>";
    }
 
    public function sayGoodBye($name) {
        echo "Good bye $name, sampai jumpa! <br>";
    }
}