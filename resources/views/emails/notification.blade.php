@extends('emails.layout')
@php
    $company = \App\Models\Config::first();
    $base = rtrim($company->url ?? env('APP_URL') ?? '', '/');
    $co = config('app.name') ?? ($company->name ?? 'BRICS');
@endphp

@section('title', 'A new update from ' . $co)
@section('preheader', 'You have a new announcement.')
@section('emoji', '🔔')

@section('content')
    <div style="font-size:15px;line-height:1.7;color:#454a5c;">
        {!! nl2br(e($msg ?? '')) !!}
    </div>

    @include('emails._button', ['url' => $base . '/dashboard', 'label' => 'Open my dashboard'])
@endsection
