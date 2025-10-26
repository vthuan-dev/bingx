<?php

function bingxGetOrderDetail($apiKey, $secretKey, $orderNo)
{
    $baseUrl = "https://open-api.bingx.com";
    $path = "/openApi/p2p/v1/order/detail";

    $params = [
        "orderNo"   => $orderNo,
        "timestamp" => round(microtime(true) * 1000)
    ];

    // Tạo query string và ký
    $queryString = http_build_query($params);
    $signature = hash_hmac('sha256', $queryString, $secretKey);
    $url = $baseUrl . $path . "?" . $queryString . "&signature=" . $signature;

    // Gọi API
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

    // Nếu không có data
    if (!isset($result['data'])) {
        return [
            "code"    => $result['code'] ?? -2,
            "message" => $result['msg'] ?? "No data returned",
            "data"    => null
        ];
    }

    // ===========================
    // Lấy thông tin thanh toán
    // ===========================
    $paymentInfo = [
        "name"       => null,
        "bankName"   => null,
        "bankNumber" => null
    ];

    if (isset($result['data']['userPaymentMethods'][0]['fields'])) {
        foreach ($result['data']['userPaymentMethods'][0]['fields'] as $field) {
            $fieldName = trim($field['name']);
            $value     = trim($field['value']);

            if ($fieldName === "Bank Account Number") {
                $paymentInfo['bankNumber'] = $value;
            } elseif ($fieldName === "Bank Name") {
                $paymentInfo['bankName'] = $value;
            } elseif ($fieldName === "Name") {
                $paymentInfo['name'] = $value;
            }
        }
    }

    // Gắn vào data trả về
    $result['data']['paymentInfo'] = $paymentInfo;

    // Xoá phần thừa
    unset($result['data']['userPaymentMethods']);

    return $result;
}


// ================== TEST ==================

$apiKey = '9FAp3ASluuKnYy8KMu35UWwXxUuCvO966OXdH9GT9ZW0Eu5P0rE3jzV4Dt3xijNAw3E0wq0Xf8emkkFyPj4XA';
$secretKey = 'P2lzTlk5UJ87Icp76qJwonJKNMS0WVNJsTGrM8TMkSEXhH63fNIqFPcU487tvvGvDpBTCcFj0u86odk7zorBw';

// Ví dụ: lấy chi tiết 1 order
$orderNo = "1494962936397733892";
$response = bingxGetOrderDetail($apiKey, $secretKey, $orderNo);

echo '<pre>';
print_r($response);
echo '</pre>';
