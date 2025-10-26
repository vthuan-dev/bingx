<?php

function bingxGetMarketAdverts($apiKey, $secretKey, $tradeType = 1)
{
    $baseUrl = 'https://open-api.bingx.com';
    $path = '/openApi/p2p/v1/advert/list';

    // ✅ Tham số mặc định
    $params = array_merge([
        "pageId"   => 0,
        "pageSize" => 1,
        "asset"    => "USDT",
        "fiatUnit" => "VND",
        "tradeType"=> $tradeType,  // 1 = cột mua, 2 = cột bán
        "timestamp"=> round(microtime(true) * 1000)
    ]);

    // ✅ Sắp xếp theo alphabet
    ksort($params);

    // ✅ Tạo payload ký (không urlencode)
    $pairs = [];
    foreach ($params as $k => $v) {
        $pairs[] = $k . '=' . $v;
    }
    $signPayload = implode('&', $pairs);

    // ✅ Tạo chữ ký lowercase HMAC SHA256
    $signature = hash_hmac('sha256', $signPayload, $secretKey);
    $params['signature'] = $signature;

    // ✅ Tạo traceId (UUID v4)
    $data = random_bytes(16);
    $data[6] = chr((ord($data[6]) & 0x0f) | 0x40);
    $data[8] = chr((ord($data[8]) & 0x3f) | 0x80);
    $traceId = str_replace('-', '', vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($data), 4)));

    // ✅ Xây URL query
    $query = http_build_query($params, '', '&', PHP_QUERY_RFC3986);
    $url = rtrim($baseUrl, '/') . $path . '?' . $query;

    // ✅ Header cần có
    $headers = [
        'X-BX-APIKEY: ' . $apiKey,
        'traceId: ' . $traceId,
        'Content-Type: application/json'
    ];

    // ✅ Gửi request
    $ch = curl_init();
    curl_setopt_array($ch, [
        CURLOPT_URL            => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER     => $headers,
        CURLOPT_TIMEOUT        => 15,
    ]);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlErr = curl_error($ch);
    curl_close($ch);

    if ($curlErr) {
        return [
            'code' => -1,
            'message' => 'cURL Error: ' . $curlErr,
            'response' => null
        ];
    }

    $data = json_decode($response, true);

    return $data;
}

// ================= TEST =================
$apiKey = '9FAp3ASluuKnYy8KMu35UWwXxUuCvO966OXdH9GT9ZW0Eu5P0rE3jzV4Dt3xijNAw3E0wq0Xf8emkkFyPj4XA';
$secretKey = 'P2lzTlk5UJ87Icp76qJwonJKNMS0WVNJsTGrM8TMkSEXhH63fNIqFPcU487tvvGvDpBTCcFj0u86odk7zorBw';

$result = bingxGetMarketAdverts($apiKey, $secretKey, 1);

header('Content-Type: application/json; charset=utf-8');
echo json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
