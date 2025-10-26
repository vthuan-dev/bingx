<?php


function bingxGetOrders($apiKey, $secretKey, $tradeType = null, $orderStatus = null, $pageId = 0, $pageSize = 20)
{
    $baseUrl = "https://open-api.bingx.com";
    $path = "/openApi/p2p/v1/merchant/order/list";

    // Tham số bắt buộc
    $params = [
        "pageId"    => $pageId,
        "pageSize"  => $pageSize,
        "timestamp" => round(microtime(true) * 1000)
    ];

    // Tạo query string
    $queryString = http_build_query($params);

    // Ký HMAC SHA256
    $signature = hash_hmac('sha256', $queryString, $secretKey);

    // Append signature vào params
    $url = $baseUrl . $path . "?" . $queryString . "&signature=" . $signature;

    // Gọi API
    $ch = curl_init();
    curl_setopt_array($ch, [
        CURLOPT_URL            => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER     => [
            "X-BX-APIKEY: {$apiKey}"
        ],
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

    // Mapping nếu user truyền "buy"/"sell"
    if (is_string($tradeType)) {
        $tradeType = strtolower($tradeType) === "buy" ? 1 : (strtolower($tradeType) === "sell" ? 2 : null);
    }

    // Lọc theo orderStatus và tradeType sau khi lấy data
    if (isset($result["data"]["result"])) {
        $result["data"]["result"] = array_values(
            array_filter($result["data"]["result"], function ($order) use ($orderStatus, $tradeType) {
                $statusOk = $orderStatus === null || (isset($order["orderStatus"]) && $order["orderStatus"] == $orderStatus);
                $tradeOk  = $tradeType === null || (isset($order["tradeType"]) && $order["tradeType"] == $tradeType);
                return $statusOk && $tradeOk;
            })
        );
        $result["data"]["total"] = count($result["data"]["result"]);
    }

    return $result;
}


$apiKey = '9FAp3ASluuKnYy8KMu35UWwXxUuCvO966OXdH9GT9ZW0Eu5P0rE3jzV4Dt3xijNAw3E0wq0Xf8emkkFyPj4XA';
$secretKey = 'P2lzTlk5UJ87Icp76qJwonJKNMS0WVNJsTGrM8TMkSEXhH63fNIqFPcU487tvvGvDpBTCcFj0u86odk7zorBw';
/*
TradeType: 2 là bán, 1 là mua
orderStatus = 1 Đang chờ thanh toán, 4 đang chờ mở khoá, 2 đã huỷ, 5 đã hoàn tất
*/
$response = bingxGetOrders($apiKey, $secretKey, "sell", 5);

echo '<pre>';
print_r($response);
echo '</pre>';
