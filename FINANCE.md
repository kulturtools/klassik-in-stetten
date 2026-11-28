# Finance and chart of accounts

The Klassik in Stetten snapshot has two related layers:

- `wp-content/mu-plugins/kis-finance-ledger.php:423` calculates cash and bank balance effects. Transfers debit one balance and credit the other by the same amount. The executable finance test also covers single-account receipts and payments.
- `wp-content/mu-plugins/kis-income-expense.php:185` contains `kis_ie_kontenplan_accumulate`. The original comments describe a double-entry presentation. For income the category moves on the credit side and cash or bank on the debit side. Expenses reverse these signs. The code aggregates current-year movements, can incorporate prior-year effects in opening balances, and records missing category assignments for the current year.

This establishes a **double-entry presentation in the chart of accounts**. A complete posting journal that enforces balanced debit and credit lines for every recorded transaction remains unverified. This repository includes the ledger excerpt and synthetic tests. The reporting function remains part of the original WordPress module.
