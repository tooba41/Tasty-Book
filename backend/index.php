<?php
header('Content-Type: application/json');

$route = $_GET['route'] ?? '';

if ($route === 'health') {
    echo json_encode([
        'status' => 'healthy',
        'service' => 'TastyBook Backend API'
    ]);
    exit;
}

mysqli_report(MYSQLI_REPORT_OFF);

$host = getenv('DB_HOST') ?: 'tastybook-db';
$user = getenv('DB_USER') ?: 'tastybook_user';
$password = getenv('DB_PASSWORD') ?: '';
$database = getenv('DB_NAME') ?: 'tastybook_db';

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    http_response_code(503);
    echo json_encode(['error' => 'Database unavailable']);
    exit;
}

$conn->set_charset('utf8mb4');

if ($route === 'recipes') {
    $sql = "SELECT recipes.id, recipes.title, recipes.description,
                   recipes.category, recipes.prep_time, recipes.cook_time,
                   recipes.servings, recipes.img_url, users.full_name
            FROM recipes
            JOIN users ON recipes.user_id = users.id
            ORDER BY recipes.created_at DESC";

    $result = $conn->query($sql);

    if (!$result) {
        http_response_code(500);
        echo json_encode(['error' => 'Unable to retrieve recipes']);
        $conn->close();
        exit;
    }

    $recipes = [];

    while ($row = $result->fetch_assoc()) {
        $recipes[] = $row;
    }

    echo json_encode([
        'status' => 'success',
        'data' => $recipes
    ]);
    exit;
}

http_response_code(404);
echo json_encode(['error' => 'Endpoint not found']);

$conn->close();
?>
