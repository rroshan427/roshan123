echo json_encode(['upi' => $upi, 'qr' => null]);
<?php
header('Content-Type: application/json');

// Generate UPI payload and QR code using phpqrcode library (qrlib.php)
// Expected input (GET or query string): pa (payee address), pn (payee name), am (amount), tn (note)
$pa = $_GET['pa'] ?? ($_GET['upi'] ?? null);
$pn = $_GET['pn'] ?? '';
$am = $_GET['am'] ?? '';
$tn = $_GET['tn'] ?? '';

if (!$pa) {
	echo json_encode(['ok' => false, 'error' => 'Missing payee address (pa parameter)']);
	exit;
}

$params = ['pa' => $pa];
if ($pn !== '') $params['pn'] = $pn;
if ($am !== '') $params['am'] = $am;
if ($tn !== '') $params['tn'] = $tn;
$params['cu'] = 'INR';

$query = http_build_query($params, '', '&', PHP_QUERY_RFC3986);
$upi = 'upi://pay?' . $query;

$qrlib = __DIR__ . '/../phpqrcode/qrlib.php';
if (!file_exists($qrlib)) {
	echo json_encode([
		'ok' => false,
		'error' => 'phpqrcode library not found. Place qrlib.php into the phpqrcode/ folder as documented.',
		'upi' => $upi,
	]);
	exit;
}

require_once $qrlib;
try {
	// temp file for PNG
	$tmp = tempnam(sys_get_temp_dir(), 'upi_qr_') . '.png';
	// QR_ECLEVEL_L constant and QRcode::png are provided by phpqrcode
	QRcode::png($upi, $tmp, QR_ECLEVEL_L, 6, 2);
	$data = base64_encode(file_get_contents($tmp));
	@unlink($tmp);
	echo json_encode(['ok' => true, 'upi' => $upi, 'qr' => 'data:image/png;base64,' . $data]);
} catch (Exception $e) {
	echo json_encode(['ok' => false, 'error' => 'QR generation failed: ' . $e->getMessage(), 'upi' => $upi]);
}
