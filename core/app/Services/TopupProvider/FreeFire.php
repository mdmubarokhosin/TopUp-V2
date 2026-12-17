<?php

namespace App\Services\TopupProvider;

use App\Constants\OrderStatus;
use App\Constants\Status;
use App\Models\AutoVoucher;
use App\Models\Shell;
use App\Services\TopupProvider\TopupProviderService;
use Exception;
use Illuminate\Support\Facades\Http;

class FreeFire extends TopupProviderService
{
    public function placeOrder(?AutoVoucher $autoVoucher = null)
    {
        try {
            $shell = Shell::find($this->order->product->shell_id);
            $payload = [
                'api' => gs()->free_fire_server_api_key,
                'orderid' => $this->order->id,
                'playerid' => $this->order->account_info['player_id'],
                'url' => route('auto.topup.webhook'),
            ];

            if ($autoVoucher) {
                $payload['code'] = $this->getCode($autoVoucher->code);
            } else {
                $payload['code'] = "shell";
                $payload['username'] = $shell->username;
                $payload['password'] = $shell->password;
                $payload['autocode'] = $shell->autocode;
                $payload['shell_balance'] = $shell->shellbalance;
                $payload['tgbotid'] = $shell->tgbotid;
            }
            $response = Http::withHeaders(
                [
                    'Content-Type'  => 'application/json',
                ]
            )->post(gs()->free_fire_server_url, $payload);

            if ($response->successful() && $response['status'] == 'success') {
                
            } else {
                $this->order->voucher_code = null;
                $this->order->status = OrderStatus::PROCESSING;
                $this->order->save();

                if($autoVoucher) {
                    $autoVoucher->order_id = null;
                    $autoVoucher->status = Status::AVAILABLE;
                    $autoVoucher->save();
                }
            }
        } catch (Exception $e) {
            $this->order->voucher_code = null;
            $this->order->status = OrderStatus::PROCESSING;
            $this->order->save();

            $autoVoucher->order_id = null;
            $autoVoucher->status = Status::AVAILABLE;
            $autoVoucher->save();
        }
    }

    private function getCode($code)
    {
         if (is_array($code)) {
        $code = $code[0]; 
    }
        return $code;
    }
}