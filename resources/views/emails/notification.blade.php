@extends('emails.layout')
@php
    $company = \App\Models\Config::first();
    $base = rtrim($company->url ?? env('APP_URL') ?? '', '/');
    $co = $company->name ?? 'our platform';
@endphp

@section('title', 'A new update from ' . $co)
@section('preheader', 'You have a new announcement.')
@section('emoji', '🔔')

@section('content')
    <div style="font-size:15px;line-height:1.7;color:#c3c7d4;">
        {!! nl2br(e($msg ?? '')) !!}
    </div>

    @include('emails._button', ['url' => $base . '/dashboard', 'label' => 'Open my dashboard'])
@endsection
