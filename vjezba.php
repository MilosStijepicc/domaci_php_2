<?php

    $cars = ["BMW", "Mercedes", "Audi"];
    array_push($cars, "Zastava");
    $cars_number = count($cars);

    echo "$cars[3] $cars[1] $cars[2] $cars[0]";
    echo "Ukupno imamo $cars_number auta.";

?>