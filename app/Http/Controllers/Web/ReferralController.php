<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ReferralController extends Controller
{
    public function index(Request $request)
    {
        $token = substr(hash('sha256', config('app.key') . '|' . ($request->user()->email ?? 'guest')), 0, 16);
        $link = url('/register?ref=' . $token);
        return view('web.referral', compact('link'));
    }
}
