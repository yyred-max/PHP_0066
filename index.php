<?php 
echo "<h1>Hello world!</h1>";

// $x = 1;
// $y = 2;
// $z = $x + $y;

$x = 1;
$y = 2;

function myFunction() {
    global $x;
    echo "<span>Nilai x adalah " . $x . "</span>";

    $x=5;
}

myFunction();
    echo "<br><span>Nilai x sekarang adalah " . $x . "</span>"



?>