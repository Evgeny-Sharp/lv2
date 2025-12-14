<?php
declare(strict_types=1);


function findPerfectNumber(array $numbers): ?int {
    foreach ($numbers as $num) {
        if ($num > 0 && isPerfect($num)) {
            return $num;
        }
    }
    return null;
}


function isPerfect(int $num): bool {
    $sumDivisors = 0;
    for ($i = 1; $i <= $num / 2; $i++) {
        if ($num % $i === 0) {
            $sumDivisors += $i;
        }
    }
    return $sumDivisors === $num;
}


$numbers = [6, 28, 12, 30, 496, 8128];
$result = findPerfectNumber($numbers);
if ($result !== null) {
    echo "Найденное идеальное число: $result\n"; 
} else {
    echo "Идеальные числа не найдены\n";
}
?>
