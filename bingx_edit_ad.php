<?php
function bingxModifyAdvertOne($apiKey, $secretKey, $baseUrl, array $params)
{
    if (empty($params['advertNo']) || !is_numeric($params['advertNo'])) {
        throw new InvalidArgumentException("Missing or invalid advertNo");
    }

    $params['timestamp'] = round(microtime(true) * 1000);

    // 🔧 Các field phức tạp phải stringify JSON
    if (isset($params['userPaymentMethods']) && is_array($params['userPaymentMethods'])) {
        $params['userPaymentMethods'] = '[' . implode(',', $params['userPaymentMethods']) . ']';
    }
    if (isset($params['userMatchConditions']) && is_array($params['userMatchConditions'])) {
        $params['userMatchConditions'] = json_encode($params['userMatchConditions'], JSON_UNESCAPED_UNICODE);
    }

    // ✅ Tạo chuỗi ký (query string gốc, không urlencode)
    ksort($params);
    $pairs = [];
    foreach ($params as $k => $v) {
        $pairs[] = $k . '=' . $v;
    }
    $signPayload = implode('&', $pairs);

    // ✅ hash lowercase, không strtoupper
    $signature = hash_hmac('sha256', $signPayload, $secretKey);
    $params['signature'] = $signature;

    // ✅ traceId (UUID không dấu gạch)
    $data = random_bytes(16);
    $data[6] = chr((ord($data[6]) & 0x0f) | 0x40);
    $data[8] = chr((ord($data[8]) & 0x3f) | 0x80);
    $traceId = str_replace('-', '', vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($data), 4)));

    // ✅ POST request
    $url = rtrim($baseUrl, '/') . '/openApi/p2p/v1/merchant/advert/modify';
    $headers = [
        'Content-Type: application/json',
        'X-BX-APIKEY: ' . $apiKey,
        'traceId: ' . $traceId,
    ];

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

    return [
        'httpCode' => $httpCode,
        'payload' => $signPayload,
        'signature' => $signature,
        'response' => $response
    ];
}

$price = rand(28000, 28100);

// 🧪 Ví dụ dùng
$payload = [
    "advertNo" => 1439768374387335172,
    "fixedPrice" => "$price",
    "totalNumber" => "100",
    "minAmount" => "200000",
    "maxAmount" => "5000000",
    "priceType" => 1,
    "paymentTimeLimit" => 2,
    "termDesc" => "Updated terms",
    "autoReplyMsg" => "Thanks for trading",
    "userPaymentMethods" => ["641856"],
    "userMatchConditions" => [
        ["conditionName" => "registryDays", "conditionValue" => "1"]
    ],
    "hidePaymentInfo" => 1
];



// $result = bingxModifyAdvertOne(
//     '9FAp3ASluuKnYy8KMu35UWwXxUuCvO966OXdH9GT9ZW0Eu5P0rE3jzV4Dt3xijNAw3E0wq0Xf8emkkFyPj4XA',
//     'P2lzTlk5UJ87Icp76qJwonJKNMS0WVNJsTGrM8TMkSEXhH63fNIqFPcU487tvvGvDpBTCcFj0u86odk7zorBw',
//     'https://open-api.bingx.com',
//     $payload
// );

echo json_encode($payload);