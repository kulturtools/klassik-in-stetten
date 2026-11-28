<?php

require __DIR__ . '/../original/finance-ledger.php';

$cases = [
    'cash_income' => [12.5, 0.0],
    'cash_expense' => [-12.5, 0.0],
    'bank_income' => [0.0, 12.5],
    'bank_expense' => [0.0, -12.5],
    'cash_to_bank' => [-12.5, 12.5],
    'bank_to_cash' => [12.5, -12.5],
];

foreach ($cases as $type => $expected) {
    $actual = kis_ledger_effects(['type' => $type, 'amount' => 12.5]);
    if ($actual !== $expected) {
        throw new RuntimeException("Unexpected posting effects for $type.");
    }
}

echo "Six original posting types passed.\n";
