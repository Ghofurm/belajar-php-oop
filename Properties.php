<?php

require_once "data/Person.php";

$person = new Person();
$person->name = "Ghofur";
$person->address = "Kendal";
$person->country = "Indonesia";

var_dump($person);

$person2 = new Person();
$person2->name = "Budi";
$person2->address = null;

var_dump($person2);

echo "Name : $person2->name" . PHP_EOL;
echo "Name : $person2->address" . PHP_EOL;
echo "Name : $person2->country" . PHP_EOL;

// error
// $person3 = new Person();
// $person3->name = [];