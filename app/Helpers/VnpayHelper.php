<?php

namespace App\Helpers;

use Illuminate\Http\Request;

class VnpayHelper
{
    private static $vnp_TmnCode;
    private static $vnp_HashSecret;
    private static $vnp_Url;
    private static $vnp_ReturnUrl;

    public static function init()
    {
        self::$vnp_TmnCode = env('VNP_TMN_CODE');
        self::$vnp_HashSecret = env('VNP_HASH_SECRET');
        self::$vnp_Url = env('VNP_URL');
        self::$vnp_ReturnUrl = env('VNP_RETURN_URL');
    }

    private static function sortParams(array $params)
    {
        ksort($params);
        $sorted = [];
        foreach ($params as $key => $val) {
            $sorted[$key] = str_replace('%20', '+', rawurlencode($val));
        }
        return $sorted;
    }


    public static function createPaymentUrl(Request $request, float $amount, string $orderId)
    {
        self::init();

        $ipAddr = $request->ip();
        $date = now();

        $vnp_Params = [
            "vnp_Version"    => "2.1.0",
            "vnp_Command"    => "pay",
            "vnp_TmnCode"    => self::$vnp_TmnCode,
            "vnp_Locale"     => $request->language ?? "vn",
            "vnp_CurrCode"   => "VND",
            "vnp_TxnRef"     => $orderId, 
            "vnp_OrderInfo"  => "Thanh toan don hang $orderId",
            "vnp_OrderType"  => $request->orderType ?? "other",
            "vnp_Amount"     => $amount * 100,
            "vnp_ReturnUrl"  => self::$vnp_ReturnUrl,
            "vnp_IpAddr"     => $ipAddr,
            "vnp_CreateDate" => $date->format('YmdHis'),
        ];

        if ($request->bankCode) {
            $vnp_Params['vnp_BankCode'] = $request->bankCode;
        }

        $vnp_Params = self::sortParams($vnp_Params);
        $vnp_Params["vnp_TxnRef"] = (string) $orderId;

        $hashData = '';
        foreach ($vnp_Params as $key => $value) {
            $hashData .= $key . '=' . $value . '&';
        }
        $hashData = rtrim($hashData, '&');

        $vnp_Params['vnp_SecureHash'] = hash_hmac('sha512', $hashData, self::$vnp_HashSecret);

        $query = '';
        foreach ($vnp_Params as $key => $value) {
            $query .= $key . '=' . $value . '&';
        }
        $query = rtrim($query, '&');

        return self::$vnp_Url . '?' . $query;
    }



    public static function verifyReturnUrl(array $query)
    {
        self::init();
        $vnp_Params = $query;
        $secureHash = $vnp_Params['vnp_SecureHash'] ?? '';
        unset($vnp_Params['vnp_SecureHash'], $vnp_Params['vnp_SecureHashType']);

        $vnp_Params = self::sortParams($vnp_Params);

        $hashData = '';
        foreach ($vnp_Params as $key => $value) {
            $hashData .= $key . '=' . $value . '&';
        }
        $hashData = rtrim($hashData, '&');

        $isValid = hash_hmac('sha512', $hashData, self::$vnp_HashSecret) === $secureHash;
        $responseCode = $vnp_Params['vnp_ResponseCode'] ?? null;
        $orderId = $vnp_Params['vnp_TxnRef'] ?? null;

        return compact('isValid', 'responseCode', 'orderId');
    }
}
