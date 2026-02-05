<?php

echo "<h1> Informaciones </h1>";

$servicios=["Servicio 1: Solo lavado",
            "Servicio 2: Lavado + planchado",
            "Servicio 3: Lavado ecologico"];
foreach ($servicios as $service) {
    echo "<p>$service</p>";
}

for ($i=0; $i < 3; $i++) { 
    echo "<p>".$servicios[$i]."</p>";
}