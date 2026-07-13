@extends('layouts.app')

@section('title', 'Market News')
@section('page-title', 'Market News')
@section('page-subtitle', 'Latest headlines from the crypto markets')

@section('content')
    <div class="card p-4 sm:p-6">
        <div class="flex items-center gap-3 mb-4">
            <span class="grid h-10 w-10 place-items-center rounded-xl bg-primary-soft text-primary"><x-icon name="bell" class="h-5 w-5"/></span>
            <div>
                <h3 class="font-bold">Cryptocurrency market news</h3>
                <p class="text-xs text-muted">Live feed, powered by TradingView</p>
            </div>
        </div>

        {{-- TradingView Timeline widget (external) --}}
        <div class="tradingview-widget-container rounded-2xl overflow-hidden border border-line">
            <div class="tradingview-widget-container__widget"></div>
            <script type="text/javascript" src="https://s3.tradingview.com/external-embedding/embed-widget-timeline.js" async>
            {
              "feedMode": "market",
              "isTransparent": true,
              "displayMode": "regular",
              "width": "100%",
              "height": 600,
              "colorTheme": "dark",
              "locale": "en",
              "market": "crypto"
            }
            </script>
        </div>
    </div>
@endsection
