<?php

function bingxGetMyAdverts($apiKey, $secretKey, $advertNo = null)
{
    $baseUrl = "https://open-api.bingx.com";
    $path = "/openApi/p2p/v1/merchant/myAdvert";

    $params = [
        "pageId" => 0,
        "pageSize" => 20,
        "timestamp" => round(microtime(true) * 1000)
    ];

    $queryString = http_build_query($params);
    $signature = hash_hmac('sha256', $queryString, $secretKey);

    $url = $baseUrl . $path . "?" . $queryString . "&signature=" . $signature;

    $ch = curl_init();
    curl_setopt_array($ch, [
        CURLOPT_URL            => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER     => ["X-BX-APIKEY: {$apiKey}"],
    ]);

    $response = curl_exec($ch);
    if (curl_errno($ch)) {
        return [
            "code"    => -1,
            "message" => curl_error($ch),
            "data"    => null
        ];
    }
    curl_close($ch);

    $result = json_decode($response, true);

    // Nếu có truyền advertNo thì lọc ra
    if ($advertNo && isset($result['data']['result'])) {
        $result['data']['result'] = array_values(array_filter(
            $result['data']['result'],
            fn($ad) => $ad['advertNo'] == $advertNo
        ));
        $result['data']['total'] = count($result['data']['result']);
    }

    return $result;
}

// ================== TEST ==================
$apiKey = '9FAp3ASluuKnYy8KMu35UWwXxUuCvO966OXdH9GT9ZW0Eu5P0rE3jzV4Dt3xijNAw3E0wq0Xf8emkkFyPj4XA';
$secretKey = 'P2lzTlk5UJ87Icp76qJwonJKNMS0WVNJsTGrM8TMkSEXhH63fNIqFPcU487tvvGvDpBTCcFj0u86odk7zorBw';

$advertNo = '1434351058080800768'; // Ví dụ từ order bạn test trước
$response = bingxGetMyAdverts($apiKey, $secretKey, $advertNo);

echo '<pre>';
print_r($response);
echo '</pre>';