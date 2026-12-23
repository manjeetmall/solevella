# SoleVella setup
Requires PHP 8.0+ and HTTPS hosting. Local test: `php -S localhost:8000`

## Before going live
1. In `config.php` set BUSINESS_EMAIL (a mailbox on a domain you own) and BUSINESS_ADDRESS.
2. Make `data/` writable by PHP. Ideally move it outside the web root and update ORDER_DIR. Nginx ignores .htaccess.
3. `mail()` needs a configured mail server (SPF/DKIM recommended). Send a test order and check both inboxes.
4. Replace the illustrations with real product photos: add e.g. `assets/img/img1/heel-aria.jpg` (it overrides the .svg).
5. Check product names, prices, sizes and descriptions against your actual stock.
6. Confirm the FAQ, refund, privacy and terms wording matches how you operate; have a lawyer review it.

## Orders
Saved in `data/orders.php`, one JSON record per line, and emailed to you. No online payment is taken.
