<!DOCTYPE html>
<html>
<head>
    <title>Primes & Fibonacci</title>
</head>
<body>
<?php
function primes($n) {
    for ($x = 2; $x <= $n; $x++) {
        for ($i = 2, $p = 1; $i * $i <= $x; $i++) {
            if ($x % $i == 0) {
                $p = 0;
                break;
            }
        }
        if ($p) echo "$x ";
    }
}

function fib($k) {
    for ($a = 0, $b = 1, $i = 0; $i < $k; $i++) {
        echo "$a ";
        [$a, $b] = [$b, $a + $b];
    }
}

echo "<h2>Prime numbers up to 50: ";
primes(50);
echo "</h2>";

echo "<h2>Fibonacci Series (10 terms): ";
fib(10);
echo "</h2>";
?>
</body>
</html>
