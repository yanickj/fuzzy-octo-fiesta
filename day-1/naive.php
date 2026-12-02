<?php
// Naive solution..
$set = [];
$file = new SplFileObject("./day-01-input.txt");
while ($line = $file->fgets() AND !$file->eof()) {
    $num = trim($line);
    $set[$num] = empty($set[$num]) ? 1 : $set[$num] + 1;
}
natsort($set);
$total = 1;

// -3 offset for most common 0 for least common
foreach (array_slice($set, 0, 3, true) as $num => $value) {
    $total *= $num;
}

echo $total . \PHP_EOL;