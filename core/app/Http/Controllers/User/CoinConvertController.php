<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\CoinConversion;
use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CoinConvertController extends Controller
{
    public function index()
    {
        $user = User::find(user_id());

        $conversions = CoinConversion::where('user_id', $user->id)
            ->latest()
            ->paginate(gs()->paginate_per_page);

        return view('user.coin-convert', compact('user', 'conversions'));
    }

    public function convert(Request $request)
    {
        if (!gs()->enable_coin_convert) {
            return back()->with('error', __('Coin conversion is currently disabled.'));
        }

        $request->validate([
            'coin_amount' => ['required', 'numeric', 'min:1'],
        ]);

        $coinAmount  = (float) $request->coin_amount;
        $minRequired = (float) gs()->min_coin_to_convert;
        $coinRate    = (float) gs()->coin_convert_coin_amount;
        $moneyRate   = (float) gs()->coin_convert_money_amount;

        if ($coinRate <= 0) {
            return back()->with('error', __('Conversion rate is not configured yet.'));
        }

        if ($coinAmount < $minRequired) {
            return back()->with('error', __('Minimum :amount Gold Coin required to convert.', ['amount' => amount($minRequired)]));
        }

        $moneyAmount = ($coinAmount / $coinRate) * $moneyRate;

        try {
            DB::transaction(function () use ($coinAmount, $moneyAmount, $coinRate, $moneyRate) {
                $user = User::where('id', user_id())->lockForUpdate()->first();

                if ($user->gold_coin < $coinAmount) {
                    throw new Exception(__('Insufficient Gold Coin balance.'));
                }

                $user->gold_coin -= $coinAmount;
                $user->balance += $moneyAmount;
                $user->save();

                CoinConversion::create([
                    'user_id'     => $user->id,
                    'coin_amount' => $coinAmount,
                    'money_amount' => $moneyAmount,
                    'rate_used'   => $moneyRate / $coinRate,
                    'status'      => CoinConversion::STATUS_COMPLETED,
                ]);
            }, 5);
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('user.coin.convert')->with('success', __('Gold Coin converted to money successfully.'));
    }
}
