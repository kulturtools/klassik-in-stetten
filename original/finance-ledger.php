<?php

// Selected original functions from wp-content/mu-plugins/kis-finance-ledger.php.
// For source review. Load the portfolio entry point separately.

function kis_ledger_effects($entry) {
    $amount = (float)($entry['amount'] ?? 0);
    switch ($entry['type'] ?? '') {
        case 'cash_income': return [$amount, 0.0];
        case 'cash_expense': return [-$amount, 0.0];
        case 'bank_income': return [0.0, $amount];
        case 'bank_expense': return [0.0, -$amount];
        case 'cash_to_bank': return [-$amount, $amount];
        case 'bank_to_cash': return [$amount, -$amount];
    }
    return [0.0, 0.0];
}
function kis_ledger_balances($entries = null) {
    $settings = kis_ledger_settings();
    $cash = (float)$settings['cash_opening'];
    $bank = (float)$settings['bank_opening'];
    foreach ($entries === null ? kis_ledger_entries() : $entries as $entry) {
        [$cash_effect, $bank_effect] = kis_ledger_effects($entry);
        $cash += $cash_effect;
        $bank += $bank_effect;
    }
    return [$cash, $bank];
}
