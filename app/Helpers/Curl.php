<?php

if (!function_exists('executeCurlRequest')) {
    function executeCurlRequest(string $method, string $url, $params = null, array $header = [], int $timeout = 30)
    {
        $isGet = strtoupper($method) === 'GET';
        $headers = [
            $isGet ? 'Content-Type: application/x-www-form-urlencoded' : 'Content-Type: application/json',
        ];

        if (!empty($header)) {
            $headers = array_merge($headers, $header);
        }

        if ($isGet && !empty($params)) {
            $separator = str_contains($url, '?') ? '&' : '?';
            $url .= $separator . http_build_query($params);
        }

        $ch = curl_init();

        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 10);
        curl_setopt($ch, CURLOPT_TIMEOUT, $timeout);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);

        if (!$isGet) {
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, strtoupper($method));
            if ($params !== null && $params !== '') {
                curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($params));
            }
        }

        $output = curl_exec($ch);

        if ($output === false) {
            return null;
        }

        return json_decode($output);
    }
}

if (!function_exists('postCurl')) {
    function postCurl($url = '', $params = '', $header = [])
    {
        return executeCurlRequest('POST', (string) $url, $params, (array) $header);
    }
}

if (!function_exists('getCurl')) {
    function getCurl($url = '', $params = '', $header = [])
    {
        return executeCurlRequest('GET', (string) $url, $params, (array) $header);
    }
}

if (!function_exists('putCurl')) {
    function putCurl($url = '', $params = '', $header = [])
    {
        return executeCurlRequest('PUT', (string) $url, $params, (array) $header);
    }
}

if (!function_exists('deleteCurl')) {
    function deleteCurl($url = '', $params = '', $header = [])
    {
        return executeCurlRequest('DELETE', (string) $url, $params, (array) $header);
    }
}
