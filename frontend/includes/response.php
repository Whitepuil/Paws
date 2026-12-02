<?php
/**
 * Helper chuẩn hóa response JSON cho API
 */

function jsonResponse(array $data, int $statusCode = 200): void
{
    header('Content-Type: application/json; charset=utf-8');
    http_response_code($statusCode);
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

function jsonSuccess($data = null, string $message = '', int $statusCode = 200): void
{
    $response = ['success' => true];
    if ($message !== '') $response['message'] = $message;
    if ($data !== null) $response['data'] = $data;
    jsonResponse($response, $statusCode);
}

function jsonError(string $message, int $statusCode = 400): void
{
    jsonResponse(['success' => false, 'message' => $message], $statusCode);
}

function getJsonInput(): array
{
    $input = json_decode(file_get_contents('php://input'), true);
    return is_array($input) ? $input : [];
}

function getBearerToken(): ?string
{
    $headers = function_exists('getallheaders') ? getallheaders() : [];

    $authHeader = $headers['Authorization']
        ?? $headers['authorization']
        ?? $_SERVER['HTTP_AUTHORIZATION']
        ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION']
        ?? null;

    if ($authHeader && preg_match('/Bearer\s+(\S+)/', $authHeader, $matches)) {
        return $matches[1];
    }

    if (!empty($_GET['token'])) {
        return $_GET['token'];
    }

    return null;
}
