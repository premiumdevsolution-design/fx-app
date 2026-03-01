<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;

class AiTradeController extends Controller
{
    public function index()
    {
        return view('web.ai-trade');
    }
}
