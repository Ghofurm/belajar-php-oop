<?php

require_once "data/Person.php";

define("APPLICATION", "Belajar PHP OOP");
echo APPLICATION . PHP_EOL;
const VERSION = "1.0.0";
echo VERSION . PHP_EOL;

echo "Author = " . Person::AUTHOR . PHP_EOL;