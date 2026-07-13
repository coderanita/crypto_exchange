@extends('layouts.app')

@section('title', 'Markets')
@section('page-title', 'Markets')
@section('page-subtitle', 'Live prices and market capitalization')

@section('content')
    {{-- Ticker tape --}}
    <div class="card overflow-hidden mb-5">
        <div class="tradingview-widget-container">
            <div class="tradingview-widget-container__widget"></div>
            <script type="text/javascript" src="https://s3.tradingview.com/external-embedding/embed-widget-ticker-tape.js" async>
            {
                "symbols": [
                    { "proName": "BITSTAMP:BTCUSD", "title": "Bitcoin" },
                    { "description": "BTC", "proName": "CME:BTC1!" },
                    { "description": "ETH", "proName": "MARKETSCOM:ETHEREUM" },
                    { "description": "ETHF", "proName": "CME:ETH1!" },
                    { "description": "USDT", "proName": "CRYPTOCAP:USDT" },
                    { "description": "USDT.D", "proName": "CRYPTOCAP:USDT.D" }
                ],
                "showSymbolLogo": true,
                "isTransparent": true,
                "displayMode": "adaptive",
                "colorTheme": "dark",
                "locale": "en"
            }
            </script>
        </div>
    </div>

    {{-- Screener --}}
    <div class="card p-4 sm:p-6">
        <div class="flex items-center gap-3 mb-4">
            <span class="grid h-10 w-10 place-items-center rounded-xl bg-primary-soft text-primary"><x-icon name="chart" class="h-5 w-5"/></span>
            <div>
                <h3 class="font-bold">Cryptocurrency market cap</h3>
                <p class="text-xs text-muted">Live market data, powered by TradingView</p>
            </div>
        </div>
        <div class="tradingview-widget-container rounded-2xl overflow-hidden border border-line">
            <div class="tradingview-widget-container__widget"></div>
            <script type="text/javascript" src="https://s3.tradingview.com/external-embedding/embed-widget-screener.js" async>
            {
                "width": "100%",
                "height": 600,
                "defaultColumn": "overview",
                "screener_type": "crypto_mkt",
                "displayCurrency": "USD",
                "isTransparent": true,
                "colorTheme": "dark",
                "locale": "en"
            }
            </script>
        </div>
    </div>
@endsection
