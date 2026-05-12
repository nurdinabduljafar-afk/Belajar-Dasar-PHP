<?php
$values = array (10, 9, 8, 7.5);
var_dump($values);

$names = ["Nurdin", "Abdul", "Jabar"];
var_dump($names);

var_dump($names[0]);

$names[0] = "Nurdin";
var_dump($names);

unset($names[1]);
var_dump($names);

$names [] = "Abdul";
var_dump($names);

var_dump(count($names));

$Nurdin = array(
    "id" =>"Nurdin",
    "name" =>"Abdul Jabar",
    "age" => 17,
    "address" => array(
       "city" => "Banjar",
       "country" => "Indonesia",
    )
);

var_dump($Nurdin);

$Nurdin = [
    "id" => "Bagus",
    "name" => "Dikri Maulana",
    "age" => 17,
    "address" => [
       "city" => "Bali",
       "country" => "Indonesia",
    ]
];



