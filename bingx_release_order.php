<?php
/**
 * BingX P2P API – Modify Order Status
 * Docs ref: /openApi/p2p/v1/merchant/order/modifyStatus
 * Date: 2025-10-13
 */

function bingxModifyOrderStatus($apiKey, $secretKey, $baseUrl, array $params)
{
    // 🔒 Kiểm tra thông số bắt buộc
    if (empty($params['orderNo']) || !is_numeric($params['orderNo'])) {
        throw new InvalidArgumentException("Missing or invalid orderNo");
    }

    if (empty($params['action'])) {
        throw new InvalidArgumentException("Missing action parameter (required)");
    }

    // ✅ Thêm timestamp
    $params['timestamp'] = round(microtime(true) * 1000);

    // ✅ Sắp xếp key theo alphabet
    ksort($params);

    // ✅ Tạo chuỗi ký (query string gốc, không urlencode)
    $pairs = [];
    foreach ($params as $k => $v) {
        $pairs[] = $k . '=' . $v;
    }
    $signPayload = implode('&', $pairs);

    // ✅ hash lowercase (BingX yêu cầu lowercase hex)
    $signature = hash_hmac('sha256', $signPayload, $secretKey);
    $params['signature'] = $signature;

    // ✅ Tạo traceId (UUID không dấu gạch)
    $data = random_bytes(16);
    $data[6] = chr((ord($data[6]) & 0x0f) | 0x40);
    $data[8] = chr((ord($data[8]) & 0x3f) | 0x80);
    $traceId = str_replace('-', '', vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($data), 4)));

    // ✅ URL endpoint
    $url = rtrim($baseUrl, '/') . '/openApi/p2p/v1/merchant/order/modifyStatus';

    $headers = [
        'X-BX-APIKEY: ' . $apiKey,
        'traceId: ' . $traceId,
        'Content-Type: application/json',
    ];

    // ✅ Gửi POST request
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_HTTPHEADER => $headers,
        CURLOPT_POSTFIELDS => json_encode($params, JSON_UNESCAPED_UNICODE),
        CURLOPT_TIMEOUT => 15,
    ]);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlErr = curl_error($ch);
    curl_close($ch);

    if ($curlErr) {
        throw new RuntimeException("cURL error: $curlErr");
    }

    $data = json_decode($response, true);

    return [
        'httpCode' => $httpCode,
        'payload' => $signPayload,
        'signature' => $signature,
        'traceId' => $traceId,
        'response' => $data
    ];
}

/////////////////////////////////////////////////////////////////////
// 🧪 Ví dụ sử dụng
/////////////////////////////////////////////////////////////////////
$payload = [
    "orderNo" => 1495350611810230277,   // Số đơn hàng hợp lệ
    "action" => 3,                      // Hành động (ví dụ: 1 = hủy, 2 = hoàn tất,…)
    // "cancelReasonType" => 4,            // Lý do hủy (tùy theo action)
    // "cancelReason" => "Customer request"
];

$result = bingxModifyOrderStatus(
    '9FAp3ASluuKnYy8KMu35UWwXxUuCvO966OXdH9GT9ZW0Eu5P0rE3jzV4Dt3xijNAw3E0wq0Xf8emkkFyPj4XA',
    'P2lzTlk5UJ87Icp76qJwonJKNMS0WVNJsTGrM8TMkSEXhH63fNIqFPcU487tvvGvDpBTCcFj0u86odk7zorBw',
    'https://open-api.bingx.com',
    $payload
);
echo "<pre>";
print_r($result);
echo "</pre>";
