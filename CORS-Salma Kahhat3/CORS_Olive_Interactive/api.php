<?php
declare(strict_types=1);

/*
 * CORS Interactive Lab API
 * Receives the selected server policy and returns a teaching simulation.
 * This endpoint does not replace real API authentication or authorization.
 */
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    echo json_encode(['error' => 'Method Not Allowed'], JSON_UNESCAPED_UNICODE);
    exit;
}

$raw = file_get_contents('php://input');
$input = json_decode($raw ?: '', true);
if (!is_array($input) || !isset($input['allowOrigin']) || !is_string($input['allowOrigin'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid request data'], JSON_UNESCAPED_UNICODE);
    exit;
}

$choice = $input['allowOrigin'];
$policies = [
    'none' => [
        'allowed' => false,
        'allow_origin' => null,
        'title' => 'حُجبت الاستجابة — فشل التحقق',
        'explanation' => 'فشل التحقق لأن الخادم لم يرسل ترويسة Access-Control-Allow-Origin تسمح للمصدر الطالب بقراءة الاستجابة.',
        'error' => 'Access to fetch has been blocked by CORS policy.\\nNo valid Access-Control-Allow-Origin header was found.'
    ],
    'same' => [
        'allowed' => true,
        'allow_origin' => 'http://localhost:5500',
        'title' => 'نجح التحقق — الاستجابة متاحة للصفحة',
        'explanation' => 'نجحت المحاكاة لأن قيمة Access-Control-Allow-Origin تطابق مصدر الصفحة الطالبة.',
        'error' => null
    ],
    'other' => [
        'allowed' => false,
        'allow_origin' => 'https://trusted.example',
        'title' => 'حُجبت الاستجابة — المصدر غير مطابق',
        'explanation' => 'فشل التحقق لأن المصدر المحدد في الترويسة لا يطابق مصدر الصفحة http://localhost:5500.',
        'error' => 'Access to fetch has been blocked by CORS policy.\\nThe Access-Control-Allow-Origin value does not match the requesting origin.'
    ],
    'star' => [
        'allowed' => true,
        'allow_origin' => '*',
        'title' => 'نجح التحقق — السماح لجميع المصادر',
        'explanation' => 'نجحت المحاكاة لأن الخادم سمح لأي مصدر بالوصول. استخدمي النجمة بحذر، خصوصًا عند التعامل مع بيانات حساسة.',
        'error' => null
    ],
];

if (!array_key_exists($choice, $policies)) {
    http_response_code(422);
    echo json_encode(['error' => 'Unsupported CORS policy'], JSON_UNESCAPED_UNICODE);
    exit;
}

$policy = $policies[$choice];
$result = [
    'allowed' => $policy['allowed'],
    'status' => $policy['allowed'] ? '200 OK' : 'CORS ERROR',
    'title' => $policy['title'],
    'requestLine' => 'GET http://localhost:8000/api  ' . ($policy['allowed'] ? '200 OK' : 'BLOCKED'),
    'headerLine' => $policy['allow_origin'] === null
        ? 'Access-Control-Allow-Origin: (غير موجودة)'
        : 'Access-Control-Allow-Origin: ' . $policy['allow_origin'],
    'data' => $policy['allowed']
        ? ['status' => 'success', 'data' => ['أحمد', 'سارة', 'عمر']]
        : null,
    'error' => $policy['error'],
    'explanation' => $policy['explanation'],
];

echo json_encode($result, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
