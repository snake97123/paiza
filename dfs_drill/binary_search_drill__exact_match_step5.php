<?php

function readInput(): array
{
    [$slipNums, $queriedSlipNumber] = array_map('intval', explode(' ', trim(fgets(STDIN))));
    $slipNumbers = array_map('intval', explode(' ', trim(fgets(STDIN))));

    return [$slipNums, $slipNumbers, $queriedSlipNumber];
}

function containsSlipNumber(int $slipNums, array $sortedSlipNumbers, int $queriedSlipNumber): bool
{
    // 探索範囲は左右の端を含む。
    $left = 0;
    $right = $slipNums - 1;

    while ($left <= $right) {
        $middle = intdiv($left + $right, 2);
        $middleSlipNumber = $sortedSlipNumbers[$middle];

        if ($middleSlipNumber === $queriedSlipNumber) {
            return true;
        }

        if ($middleSlipNumber < $queriedSlipNumber) {
            $left = $middle + 1;
        } else {
            $right = $middle - 1;
        }
    }

    return false;
}

[$slipNums, $slipNumbers, $queriedSlipNumber] = readInput();
sort($slipNumbers, SORT_NUMERIC);

$slipNumberFound = containsSlipNumber($slipNums, $slipNumbers, $queriedSlipNumber);

echo ($slipNumberFound ? 'Yes' : 'No') . PHP_EOL;
