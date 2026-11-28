# Klassik in Stetten · System overview

| Workflow | Production source in the WordPress snapshot | What this repository shows |
|---|---|---|
| Concerts and seasons | Theme files `inc/concerts.php` and `inc/importer.php` | [Original content model](original/source-excerpts.php) and a runnable local import |
| Reservations | `wp-content/mu-plugins/kis-ticket-reservations.php` | [Original registration and status map](original/ticket-reservations.php). The full module includes public form handling, cancellation and an export for the box office. |
| Ticket generation | `wp-content/mu-plugins/kis-ticket-generator.php` | [Original PDF function](original/ticket-generator.php) generates one page per ticket ID with season imagery and logos. In the full module, marking an order paid creates IDs, renders the PDF and attempts delivery by email. Rendering uses TCPDF and site-specific helpers. |
| Finance and receipts | `wp-content/mu-plugins/kis-finance-ledger.php`, `kis-income-expense.php`, `kis-finance-access.php`, `kis-receipts.php` | [Original posting effects and balance calculation](original/finance-ledger.php), plus [source references for the chart of accounts](FINANCE.md). The reporting layer applies opposing debit and credit movements to income or expense categories and the respective cash or bank account. |

The source excerpts preserve the original implementation. Only the concert import is packaged as a runnable WordPress plugin. The finance test exercises synthetic transfers. Ticket PDF generation depends on TCPDF, WordPress and site-specific assets and was not executed.
