<?php

require_once "data/Person.php";

$joko = new Person();
$joko->name = "Joko";

$joko->sayhello("Budi");

$budi = new Person();
$budi->name = "Budi";

$budi->sayhello(null);