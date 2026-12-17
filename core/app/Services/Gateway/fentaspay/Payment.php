<?php

namespace App\Services\Gateway\fentaspay;

use Exception;
use App\Models\Order;
use App\Models\Deposit;
use Illuminate\Http\Request;
use App\Services\OrderService;
use App\Services\DepositService;
use App\Services\Gateway\GatewayInterface;
use App\Services\Gateway\fentaspay\FentasPay;

class Payment implements GatewayInterface
{
    public static function prepareDepositData(Deposit $deposit, $gateway): array | Exception
    {
        // 🔥 ডাটাবেস থেকে শুধু Brand Key এবং URL নেওয়া হচ্ছে
        $brandKey = gs()->fentaspay_brand_key;
        $baseUrl  = gs()->fentaspay_url; // ডাটাবেসে এই কলাম থাকতে হবে
        
        $fentasPay = new FentasPay($brandKey, $baseUrl);

        $requestData = [
            'cus_name'    => $deposit->user->name ?? 'Test User',
            'cus_email'   => $deposit->user->email ?? 'test@test.com',
            'amount'      => $deposit->amount,
            'metadata'    => [
                'track_id' => $deposit->track_id,
            ],
            'success_url' => depositRedirectUrl($deposit, $gateway),
            'cancel_url'  => depositCancelUrl(),
        ];

        try {
            $paymentUrl = $fentasPay->initPayment($requestData);
            $response = [
                'redirect_url' => $paymentUrl,
            ];
        } catch (Exception $e) {
            throw new Exception("Initialization Error: " . $e->getMessage());
        }
        return $response;
    }

    public static function depositIpn(Request $request, Deposit $deposit, $gateway): array | Exception
    {
        $brandKey = gs()->fentaspay_brand_key;
        $baseUrl  = gs()->fentaspay_url;
        
        $fentasPay = new FentasPay($brandKey, $baseUrl);

        try {
            $response = $fentasPay->verifyPayment($request->query('transactionId'));
        } catch (Exception $e) {
            throw new Exception("Verification Error: " . $e->getMessage());
        }

        try {
            if (isset($response['status']) && $response['status'] === 'COMPLETED') {
                $depositService = new DepositService();
                $depositService->completeDeposit($deposit, $response['payment_method'] ?? 'FentasPay', $response['transaction_id']);
            }
        } catch (Exception $e) {
            throw new Exception($e->getMessage());
        }

        return [
            'status'   => 'success',
            'message'  => __('Add Fund Successful.'),
            'redirect' => depositIpnRedirectUrl()
        ];
    }

    public static function prepareOrderData(Order $order, $gateway): array | Exception
    {
        $brandKey = gs()->fentaspay_brand_key;
        $baseUrl  = gs()->fentaspay_url;
        
        $fentasPay = new FentasPay($brandKey, $baseUrl);

        $requestData = [
            'cus_name'    => $order->user->name ?? 'Test User',
            'cus_email'   => $order->user->email ?? 'test@test.com',
            'amount'      => $order->amount,
            'metadata'    => [
                'order_id' => $order->id,
                'track_id' => $order->track_id,
            ],
            'success_url' => orderRedirectUrl($order, $gateway),
            'cancel_url'  => orderCancelUrl($order),
        ];

        try {
            $paymentUrl = $fentasPay->initPayment($requestData);
            $response = [
                'redirect_url' => $paymentUrl,
            ];
        } catch (Exception $e) {
            throw new Exception("Initialization Error: " . $e->getMessage());
        }

        return $response;
    }

    public static function orderIpn(Request $request, Order $order, $gateway): array | Exception
    {
        $brandKey = gs()->fentaspay_brand_key;
        $baseUrl  = gs()->fentaspay_url;
        
        $fentasPay = new FentasPay($brandKey, $baseUrl);

        try {
            $response = $fentasPay->verifyPayment($request->query('transactionId'));
        } catch (Exception $e) {
            throw new Exception("Verification Error: " . $e->getMessage());
        }

        try {
            if (isset($response['status']) && $response['status'] === 'COMPLETED') {
                $orderService = new OrderService();
                $orderService->completeOrder($order, $response['payment_method'] ?? 'FentasPay', $response['transaction_id']);
            }
        } catch (Exception $e) {
            throw new Exception($e->getMessage());
        }

        return [
            'status'   => 'success',
            'message'  => __('Order Successful.'),
            'redirect' => orderIpnRedirectUrl($order)
        ];
    }
}