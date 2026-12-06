<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *'); // For a real deployment, restrict this to your website domain.
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

$dbHost = getenv('DB_HOST') ?: '127.0.0.1';
$dbName = getenv('DB_NAME') ?: 'bakery';
$dbUser = getenv('DB_USER') ?: 'root';
$dbPass = getenv('DB_PASSWORD') ?: '';

try {
    $pdo = new PDO(
        "mysql:host={$dbHost};dbname={$dbName};charset=utf8mb4",
        $dbUser,
        $dbPass,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
         PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
    );
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database connection failed. Check your database settings.']);
    exit;
}

$action = $_GET['action'] ?? '';

if ($action === 'products' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    $stmt = $pdo->query('SELECT id, name, description, price, emoji FROM products WHERE active = 1 ORDER BY id');
    echo json_encode($stmt->fetchAll());
    exit;
}

if ($action === 'orders' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true) ?? [];
    $name = trim((string)($input['customer_name'] ?? ''));
    $phone = trim((string)($input['phone'] ?? ''));
    $productId = filter_var($input['product_id'] ?? null, FILTER_VALIDATE_INT);
    $quantity = filter_var($input['quantity'] ?? null, FILTER_VALIDATE_INT);
    $notes = trim((string)($input['notes'] ?? ''));

    if ($name === '' || $phone === '' || !$productId || !$quantity || $quantity < 1 || $quantity > 50) {
        http_response_code(400);
        echo json_encode(['error' => 'Please provide a name, phone, product and quantity between 1 and 50.']);
        exit;
    }

    $productStmt = $pdo->prepare('SELECT id, price FROM products WHERE id = ? AND active = 1');
    $productStmt->execute([$productId]);
    $product = $productStmt->fetch();
    if (!$product) {
        http_response_code(400);
        echo json_encode(['error' => 'Selected product is not available.']);
        exit;
    }

    $total = (float)$product['price'] * $quantity;
    $insert = $pdo->prepare(
        'INSERT INTO orders (customer_name, phone, product_id, quantity, unit_price, total_price, notes)
         VALUES (?, ?, ?, ?, ?, ?, ?)'
    );
    $insert->execute([$name, $phone, $productId, $quantity, $product['price'], $total, $notes]);
    http_response_code(201);
    echo json_encode(['message' => 'Order request received', 'order_id' => (int)$pdo->lastInsertId()]);
    exit;
}

http_response_code(404);
echo json_encode(['error' => 'Unknown API action. Use ?action=products or ?action=orders.']);
