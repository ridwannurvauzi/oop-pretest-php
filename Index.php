<?php

require_once 'person.php';
require_once 'car.php';

$eko = new Person();
$eko->firstName = "Eko";
$eko->lastName = "Show";

$joko = new Person();
$joko->firstName = "Joko";
$joko->lastName = "Nugroho";

$budi = new Person();
$budi->firstName = "Budi";
$budi->lastName = "Nugraha";

$eko->sayHello("Joko");
$joko->sayGoodBye("Budi");

echo "<hr>";

$avanza = new Car();
$avanza->name = "Avanza";
$avanza->brand = "Toyota";

$almaz = new Car();
$almaz->name = "Almaz";
$almaz->brand = "Wuling";

$mobilio = new Car();
$mobilio->name = "Mobilio";
$mobilio->brand = "Honda";

$avanza->startEngine();
$mobilio->stopEngine();