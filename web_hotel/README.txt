web hotel - Full PHP + MySQL site (updated with printable OPD receipts)

Installation:
1. Start XAMPP (Apache + MySQL).
2. Extract this folder to: C:\xampp\htdocs\web hotel\
3. Open phpMyAdmin (http://localhost/phpmyadmin) and import init.sql to create the database and tables.
4. Edit db.php to match your MySQL credentials if different.
5. Open in browser: http://localhost/web hotel/index.php

Notes:
- booking registration form is at /booking.php. After successful registration you'll see an 'Open Receipt' button.
- Printable receipt page is /booking_receipt.php?id=<id>. Use the 'Download PDF' button or browser Print.
- Admin: use /booking_list.php to view all registrations and print individual receipts.
- For server-side PDF generation (no client JS), I can add dompdf or wkhtmltopdf integration if you prefer.
