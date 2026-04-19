<?php
header('Content-Type: application/json');
// Serve menu items from data/menu.json
$file = __DIR__ . '/../data/menu.json';
if (!file_exists($file)) {
  echo json_encode(['ok' => false, 'error' => 'menu data missing']);
  exit;
}
$menu = json_decode(file_get_contents($file), true);
if ($menu === null) {
  echo json_encode(['ok' => false, 'error' => 'menu data parse error']);
  exit;
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : null;
if ($id) {
  foreach ($menu as $it) if ((int)$it['id'] === $id) { echo json_encode(['ok' => true, 'item' => $it]); exit; }
  echo json_encode(['ok' => false, 'error' => 'item not found']);
  exit;
}

// return random set if requested
$random = isset($_GET['random']) ? (int)$_GET['random'] : null;
if ($random && $random > 0) {
  shuffle($menu);
  echo json_encode(['ok' => true, 'items' => array_slice($menu, 0, $random)]);
  exit;
}

// default: return full list
echo json_encode(['ok' => true, 'items' => $menu]);
