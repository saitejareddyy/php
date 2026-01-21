<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
     
</body>
</html>

<?php 
    $foods = array('apple', 'orange', 'banana', 'coconut');

    $size = count($foods);

    echo "array size = " . $size . '<br>';
    
    foreach($foods as $food){
        echo $food . '<br>';
    }

    // associate array

    $capitals = array(
        "USA" => "Washington D.C",
        "Japan" => "Kyoto",
        "South Korea" => "Seoul",
        "India" => "New Delhi"
    );

    $capitals['USA'] = "Las Vegas";
    // array_pop($capitals);
    // array_shift($capitals);
    $keys = array_keys($capitals);
    $values = array_values($capitals);
    $flipped_values = array_flip($capitals);
    $reverse = array_reverse($capitals);
    $size = count($capitals);


    foreach($capitals as $key => $value){
        echo "{$key} => {$value} <br>";
    }

    for($index=0; $index < count($keys); $index++){
        echo $keys[$index] . "=>" . $capitals[$keys[$index]] . "<br>"; 
    }

    if(isset($raju) == ""){
        echo "unset<br>";
    }
    if(empty($raju) == true){
        echo "Not declared<br>";
    }

    // isset() = Returens TRUE if a variable is declared and not null;
    //empty() = Returns TRUE if a variable not declared, false, null, "";


    // functions

    $name = "Saitejja-";

    // $name = strtolower($name);
    // $name = strtoupper($name);
    // $name = trim($name);
    // $name = str_pad($name, 20, "0");
    // $name = strrev($name);
    // $name = str_shuffle($name);
    // $name = strcmp($name, "Saitejja");
    // $name = strlen($name);
    // $name = strpos($name, "-");
    // $name = substr($name, 0, 3);



    echo $name . "<br>";


    // creating functions

    function greet() {
        echo "Hello, Welcome to PHP!";
    }

    greet();

    // recursion program print 1 to 10

    
    function printNumbers($num){
        if ($num == 0) {
            return;
        }

        echo $num . " ";
        printNumbers($num - 1);
    }

    printNumbers(10);



?>