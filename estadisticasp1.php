<?php
if (count($_REQUEST) > 0) {

    $totalEvaluados = 0;
    $sumaNotas = 0;
    $aprobados = 0;
    $reprobados = 0;
    $notaAlta = 0;
    $notaBaja = 10;
    $noPresentes = 0;
    $oportunidad = 0;

    foreach ($_REQUEST as $valor) {

        if ($valor == "NP") {
            $noPresentes++;
        } else {
            $puntuacion = (int)$valor;
            $sumaNotas += $puntuacion;
            $totalEvaluados++;

            if ($puntuacion >= 6) {
                $aprobados++;
            } else {
                $reprobados++;
            }

            if ($puntuacion > $notaAlta) $notaAlta = $puntuacion;
            if ($puntuacion < $notaBaja) $notaBaja = $puntuacion;

            if ($puntuacion == 8) {
                $oportunidad++;
            }
        }
    }

    if ($totalEvaluados > 0) {
        $promedioGeneral = $sumaNotas / $totalEvaluados;
        $porcAprobados = ($aprobados * 100) / $totalEvaluados;
        $porcReprobados = ($reprobados * 100) / $totalEvaluados;
    } else {
        $promedioGeneral = $porcAprobados = $porcReprobados = 0;
    }

    echo "<h3>Resultados del grupo</h3>";
    echo "Promedio general del grupo: " . number_format($promedioGeneral, 2) . "<br>";
    echo "Aprobados: " . number_format($porcAprobados, 2) . "%<br>";
    echo "Reprobados: " . number_format($porcReprobados, 2) . "%<br>";
    echo "Mejor nota obtenida: $notaAlta<br>";
    echo "Nota más baja registrada: $notaBaja<br>";
    echo "Alumnos en área de oportunidad (8): $oportunidad<br>";
    echo "Alumnos que no presentaron: $noPresentes<br>";

} else {
    echo "No se recibieron datos para procesar.";
}
?>