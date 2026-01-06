<?php

    $shoes = ["Reebok", "Adidas", "Nike"];
    sort($shoes);
    var_dump($shoes);
    echo "$shoes[0] $shoes[1] $shoes[2]";

    unset($shoes[0]);
    var_dump($shoes);
?>