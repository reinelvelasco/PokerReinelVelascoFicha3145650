<?php
function repartirCartas() {

    $pintas = [
        "corazones", 
        "diamantes", 
        "treboles", 
        "picas"
    ];
    $valores = [
        "2",
        "3",
        "4",
        "5",
        "6",
        "7",
        "8",
        "9",
        "10",
        "J",
        "Q",
        "K",
        "A"
    ];

    $baraja = [];
    foreach ($pintas as $p) 
        
        foreach ($valores as $v) $baraja[] = "$v de $p";

    shuffle ($baraja);

    return array_slice ( $baraja, 0, 5 );
}



function mostrarCartas($cartas) {

    foreach ($cartas as $c) echo $c . "\n";

}


function evaluarMano($cartas) {

    $invertir = [
        "2"=>2,
        "3"=>3,
        "4"=>4,
        "5"=>5,
        "6"=>6,
        "7"=>7,
        "8"=>8,
        "9"=>9,
        "10"=>10,
        "J"=>11,
        "Q"=>12,
        "K"=>13,
        "A"=>14
    ];

    $valores = [];
    $pintas = [];

    foreach ($cartas as $c) {

        [ $v,, $p] = explode(" ", $c);
        $valores [] = $invertir [ $v ];
        $pintas [] = $p;

    }

    sort($valores);

    $cuentaV = array_count_values($valores);
    $cuentaP = array_count_values($pintas);
    $color = (max($cuentaP) == 5);
    $escalera = ($valores === range($valores [0], $valores [0]+4)) || ($valores === [2,3,4,5,14]);

    if ($escalera && $color && max($valores) == 14 && min($valores) == 10) 
        return "Escalera Real";
    
    if ($escalera && $color) 
        return "Escalera de Color";

    if (in_array(4, $cuentaV)) 
        return "Póker";

    if (in_array(3, $cuentaV) && in_array(2, $cuentaV)) 
        return "Full House";

    if ($color) 
        return "Color";

    if ($escalera) 
        return "Escalera";

    if (in_array(3, $cuentaV)) 
        return "Trío";

    if ((array_count_values($cuentaV)[2] ?? 0) == 2)
         return "Doble Pareja";

    if (in_array(2, $cuentaV)) 
        return "Pareja";
    
    return "Carta Alta";
}

$mano = repartirCartas();
echo "sus cartas son:\n";
mostrarCartas($mano);
echo "\nResultado: " . evaluarMano($mano) . "\n";
