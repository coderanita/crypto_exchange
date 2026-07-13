<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use App\Services\CryptoPriceService;

class Api_user extends CompanyController
{
    public function api_header_notification()
    {
        $userId = session('s_user')['user_id'];
        return Notification::where('user_id', $userId)
            ->latest()
            ->limit(8)
            ->get(['id', 'message', 'created_at']);
    }

    public function api_btc_price(CryptoPriceService $prices)
    {
        return response()->json(['price' => $prices->current()]);
    }
}
