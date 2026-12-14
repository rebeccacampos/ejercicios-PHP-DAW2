<?php
// TODO: implementar las cuatro funciones del ejercicio 3.

function calcularDuracion(int $distancia, int $velocidad): int|float {
    // devuelve distancia / velocidad al cubo (años).
    return ($distancia / $velocidad) ** 3;
}

function calcularConsumo(int $distancia, int $velocidad): int|float{
    // devuelve distancia × velocidad al cuadrado.
    return ($distancia * $velocidad) ** 2;
}


function calcularEnergiaRestante(int $energia, int $consumo): int|float {
    // devuelve energía menos consumo.
    return $energia - $consumo;

}
function esViajeViable(int $energia, int $consumo): bool {
    // devuelve booleano, verdadero si energía ≥ consumo.
    if ($energia >= $consumo) {
        return true;
    } else {
        return false;
    }
}