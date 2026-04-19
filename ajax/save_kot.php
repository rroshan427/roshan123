<?php
header('Content-Type: application/json');
// Accept JSON or form-encoded POST
$raw = file_get_contents('php://input');
$data = json_decode($raw, true);
if ($data === null) {
	// try parse form-data
	$data = $_POST;
	// if items sent as JSON string, decode
	if (isset($data['items']) && is_string($data['items'])) {
		$tmp = json_decode($data['items'], true);
		if ($tmp !== null) $data['items'] = $tmp;
	}
}

if (empty($data['items']) || !is_array($data['items'])) {
	echo json_encode(['ok' => false, 'error' => 'Missing items array']);
	exit;
}

// Basic validation and total calculation
$total = 0.0;
foreach ($data['items'] as $it) {
	$qty = isset($it['qty']) ? (int)$it['qty'] : 1;
	$price = isset($it['price']) ? (float)$it['price'] : 0.0;
	$total += $qty * $price;
}

$kot_id = rand(1000, 9999);
$out = [
	'ok' => true,
	'kot_id' => $kot_id,
	'total' => number_format($total, 2, '.', ''),
	'received' => $data,
	'created_at' => date('c'),
];

// write a simple record for demo purposes
$storageDir = __DIR__ . '/../data/kot';
if (!is_dir($storageDir)) @mkdir($storageDir, 0755, true);
file_put_contents($storageDir . '/kot_' . $kot_id . '.json', json_encode($out, JSON_PRETTY_PRINT));

echo json_encode($out);
