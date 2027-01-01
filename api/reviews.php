<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/review-database.php';

header('Content-Type: application/json; charset=utf-8');

function respondWithJson(int $status, array $payload): void
{
    http_response_code($status);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE);
    exit;
}

function getReviewSummary(PDO $database, string $itemType, string $itemKey): array
{
    $statement = $database->prepare(
        'SELECT item_type, item_key, AVG(rating) AS average_rating, COUNT(*) AS review_count
         FROM card_reviews
         WHERE item_type = :item_type AND item_key = :item_key
         GROUP BY item_type, item_key'
    );
    $statement->execute(['item_type' => $itemType, 'item_key' => $itemKey]);
    $summary = $statement->fetch();

    if ($summary === false) {
        return [
            'item_type' => $itemType,
            'item_key' => $itemKey,
            'average_rating' => 0,
            'review_count' => 0,
        ];
    }

    return $summary;
}

$method = $_SERVER['REQUEST_METHOD'] ?? '';
if ($method !== 'GET' && $method !== 'POST') {
    header('Allow: GET, POST');
    respondWithJson(405, ['error' => 'Method not allowed.']);
}

try {
    $database = getReviewDatabaseConnection();

    if ($method === 'GET') {
        $statement = $database->query(
            'SELECT item_type, item_key, AVG(rating) AS average_rating, COUNT(*) AS review_count
             FROM card_reviews
             GROUP BY item_type, item_key'
        );
        respondWithJson(200, ['reviews' => $statement->fetchAll()]);
    }

    $input = json_decode(file_get_contents('php://input'), true);
    if (!is_array($input)) {
        respondWithJson(400, ['error' => 'Invalid review data.']);
    }

    $itemType = $input['itemType'] ?? '';
    $itemKey = $input['itemKey'] ?? '';
    $reviewerName = isset($input['reviewerName']) && is_string($input['reviewerName'])
        ? trim($input['reviewerName'])
        : '';
    $rating = filter_var($input['rating'] ?? null, FILTER_VALIDATE_INT);

    $allowedItems = [
        'package' => [
            'mosi-oa-tunya-getaway',
            'south-luangwa-safari',
            'lower-zambezi-adventure',
        ],
        'accommodation' => [
            'luxury-lodges',
            'campsites',
            'hotels',
        ],
    ];

    if (!is_string($itemType) || !isset($allowedItems[$itemType]) ||
        !is_string($itemKey) || !in_array($itemKey, $allowedItems[$itemType], true)) {
        respondWithJson(400, ['error' => 'Choose a valid card to review.']);
    }

    if (preg_match('/\A[^\p{C}]{1,100}\z/u', $reviewerName) !== 1) {
        respondWithJson(400, ['error' => 'Enter a name of up to 100 characters.']);
    }

    if ($rating === false || $rating < 1 || $rating > 5) {
        respondWithJson(400, ['error' => 'Choose a rating from 1 to 5.']);
    }

    $statement = $database->prepare(
        'INSERT INTO card_reviews (item_type, item_key, reviewer_name, rating)
         VALUES (:item_type, :item_key, :reviewer_name, :rating)'
    );
    $statement->execute([
        'item_type' => $itemType,
        'item_key' => $itemKey,
        'reviewer_name' => $reviewerName,
        'rating' => $rating,
    ]);

    respondWithJson(201, [
        'review' => getReviewSummary($database, $itemType, $itemKey),
    ]);
} catch (PDOException | RuntimeException $error) {
    error_log('Card review API error: ' . $error->getMessage());
    respondWithJson(500, ['error' => 'The review service is unavailable. Check the database configuration.']);
}
