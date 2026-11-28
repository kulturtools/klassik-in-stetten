# WordPress modules

The live site runs the WordPress theme and MU plugins below. Source paths are relative to `wp-content`. Files linked from the [system overview](SYSTEM.md) are excerpts. The concert import plugin is the runnable local example.

| Area | Source | Responsibility |
|---|---|---|
| Concerts and seasons | `themes/klassik-in-stetten/inc/concerts.php`, `inc/importer.php` | Content type, season taxonomy and JSON migration |
| Reservations | `mu-plugins/kis-ticket-reservations.php` | Form, status management, cancellation and box-office export |
| Ticket PDFs | `mu-plugins/kis-ticket-generator.php` | Ticket and subscription PDF rendering |
| Contracts | `mu-plugins/kis-contract-web-contract.php`, `kis-contract-signing.php`, `kis-contract-recipient.php` | Contract registration, recipient handling, web form and signed document generation |
| Finance | `mu-plugins/kis-finance-ledger.php`, `kis-income-expense.php`, `kis-finance-access.php`, `kis-receipts.php` | Cash and bank movements, chart-of-accounts reporting, access and receipt handling |
| Participation | `mu-plugins/kis-participation-requests.php`, `kis-participation-codes.php` | Request intake and code administration |
| Posters | `themes/klassik-in-stetten/inc/posters.php` | Visual editor and rendering for concert and season posters |
| Letters | `mu-plugins/kis-letter-mailing.php` | PDF generation and archive table |
| Newsletter | `themes/klassik-in-stetten/inc/newsletter.php` | Signup, token confirmation, contact management and export |
| Reporting and print | `mu-plugins/kis-concert-statistics.php`, `kis-program-printing.php` | PDF extraction, OCR path, reports and programme print settings |
| Bank reconciliation | `mu-plugins/kis-bank-sync/taskzip-bank-core.php` | Transaction storage and matching |
| Analytics | `mu-plugins/kis-analytics.php` | REST ingestion, scheduled aggregation and export |
| Vouchers and subscriptions | `mu-plugins/kis-voucher-orders.php`, `kis-vorkasse-abos.php` | Orders and advance payments |

The local repository includes synthetic data. The full WordPress installation, live records and private documents are outside its scope.
