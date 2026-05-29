<?php
    #imprimir imformacion
    //codigo PHP aqui
    //cadaa instruccion termina con ;
    echo "hola mundo";
    echo "<h1>Hola desde PHP</h1>";
    echo "<p>Esto lo genera el servidor </p>";

    //todas las variables empiezan con $
    $nombre = "Angie";
    $edad = 27;
    $activo = true;

    echo $nombre;
    echo "<br>";
    echo $edad;
    #tipos de datos basicos
    $texto = "hola"; //string
    $numero = 10; //int
    $decimal = 3.14; //float
    $estado = true; //boolean
    $nulo = null; //null
    echo "<br>";
    var_dump($texto);
    echo "<br>";
    var_dump($decimal);
    echo "<br>";

    echo "hola" . $nombre;
    $suma = 5 + 3;
    $resta = 5 - 3;
    $multi = 5 * 3;
    $dividion = 5 / 3;

    //operadores relacionales (comparativos)
    /*
    $a > $b

    */
    $edad = 20;
    if ($edad >= 18){
        echo "Mayor de edad";
    } else {
        echo "Menor de edad";
    }

    #if /elseif/else
    $nota = 8;
    if($nota >= 9){
        echo "Excelente";
    } elseif ($nota >= 7){
        echo "Aprobado";
    } else {
        echo "Reprobado";
    }
    echo "<br>";

    #estructuras repetitivas (bucles)
    $i = 1;
    while($i <= 5){
        /**/
        echo $i . "<br>";
        $i++;
    }
    for($i = 1; $i <= 5; $i++){
        echo "Numero: $i <br>";
    }

    #Arreglos (arrays)
    #Arrays indexados
    $colores = ["rojo", "verde", "azul"];
    echo $colores[1];
    echo "<br>";
    #recorrer array
    foreach ($colores as $color){
        echo $color . "<br>";
    }

    #arreglo asociativo
    $persona = ["nombre" => "Marlon", "edad" => 22, "ciudad" => "Guayaquil"]; //clave, valor 
    echo "<br>";
    echo $persona["ciudad"];
    

?>