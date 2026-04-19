phpqrcode library placeholder.

Installation
- Download the library from: https://sourceforge.net/projects/phpqrcode/ or install a compatible QR library that exposes `QRcode::png()` and the `QR_ECLEVEL_*` constants.
- Place `qrlib.php` and its related files into this folder (so the path to the main file is `phpqrcode/qrlib.php`).

Usage
- The AJAX endpoint `ajax/generate_upi.php` builds a UPI payload and will attempt to call `QRcode::png()` to generate a PNG.
- Query parameters supported: `pa` (payee address) required, `pn` (payee name), `am` (amount), `tn` (transaction note).

Example request
	/restaurant-system/ajax/generate_upi.php?pa=test@upi&pn=Shop&am=100.00&tn=Order%20123

Response
- On success: JSON { ok: true, upi: "upi://...", qr: "data:image/png;base64,..." }
- If `qrlib.php` is missing: JSON { ok: false, error: "phpqrcode library not found...", upi: "..." }

If you prefer, you can integrate another QR library (for example via Composer) and adapt `ajax/generate_upi.php` to use it.