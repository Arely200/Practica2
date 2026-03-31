<?php
$xml = simplexml_load_file("Problema3.xml");

foreach ($xml->color as $color) {
    echo "El color es: " . $color->nombre . 
         " tiene el codigo hexadecimal " . 
         $color->codigo_hexadecimal . "<br>";
}
?>