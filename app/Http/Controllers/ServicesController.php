<?php

namespace App\Http\Controllers;

use Auth;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\Validator;

class ServicesController extends Controller
{

    public function web_development(Request $request)
    {
       return view("frontend.services.web-development.index");
    }

    public function software_development(Request $request)
    {
       return view("frontend.services.software-development.index");
    }

    public function api_bridge(Request $request)
    {
       return view("frontend.services.api-bridge.index");
    }

    public function algo_trading(Request $request)
    {
       return view("frontend.services.algo-trading.index");
    }

    public function auto_buy_sell_signal(Request $request)
    {
       return view("frontend.services.auto-buy-sell-signal.index");
    }

    public function strategy_development(Request $request)
    {
       return view("frontend.services.strategy-development.index");
    }

}
