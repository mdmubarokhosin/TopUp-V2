<?php

namespace App\Services\Gateway\fentaspay;

class FentasPay
{
    private $brandKey;
    private $baseUrl;

    public function __construct($brandKey, $baseUrl)
    {
        $this->brandKey = $brandKey;
        $this->baseUrl = rtrim($baseUrl, '/');
    }

    public function initPayment($requestData)
    {
        $apiUrl = $this->baseUrl . "/payment/create"; 
        $response = $this->sendRequest('POST', $apiUrl, $requestData);

        $this->validateApiResponse($response, 'Payment request failed');
        return $response['payment_url'];
    }

    public function verifyPayment($transaction_id)
    {
        $verifyUrl = $this->baseUrl . "/payment/verify";
        
        $requestData = [
            'transaction_id' => $transaction_id,
            'brand_key'      => $this->brandKey 
        ];
        
        return $this->sendRequest('POST', $verifyUrl, $requestData);
    }

    private function sendRequest($method, $url, $data)
    {
        $headers = [
            'API-KEY: ' . $this->brandKey, 
            'Content-Type: application/json'
        ];

        $curl = curl_init();

        curl_setopt_array($curl, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_CUSTOMREQUEST => $method,
            CURLOPT_POSTFIELDS => json_encode($data),
            CURLOPT_HTTPHEADER => $headers,
        ]);

        $response = curl_exec($curl);
        $error = curl_error($curl);
        curl_close($curl);

        if ($error) {
            throw new \Exception("cURL Error: $error");
        }

        return json_decode($response, true);
    }

    private function validateApiResponse($response, $errorMessage)
    {
        if (!isset($response['payment_url'])) {
            $message = isset($response['message']) ? $response['message'] : $errorMessage;
            throw new \Exception($message);
        }
    }
}