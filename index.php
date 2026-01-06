<?php

    $ime = "Toma";
    $ucenici = ["Toma", "Marko", "Mateja", "Milica", "Teodora", "Petar"];

    echo $ucenici[0];
    echo $ucenici[5];

    $ucenici[0] = "Tomislav";
    echo $ucenici[0];

    array_push($ucenici, "Igor");
    echo $ucenici[6];

?>