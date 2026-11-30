<?php

namespace App\Http\Controllers;

use App\Services\CurrencyService;
use Illuminate\Http\Request;

class CurrencyConverterController extends Controller
{
    protected CurrencyService $currencyService;

    public function __construct(CurrencyService $currencyService)
    {
        $this->currencyService = $currencyService;
    }

    public function index(Request $request)
    {
        $data = $this->currencyService->getAseanRates();

        $amount = $request->float('amount', 1000.0);
        $from = strtoupper($request->input('from', 'USD'));
        $to = strtoupper($request->input('to', 'IDR'));

        if (!array_key_exists($from, $data['rates'])) {
            $from = 'USD';
        }
        if (!array_key_exists($to, $data['rates'])) {
            $to = 'IDR';
        }

        $result = $this->currencyService->convert($amount, $from, $to, $data['rates']);

        return view('currency.index', compact('data', 'amount', 'from', 'to', 'result'));
    }
}
