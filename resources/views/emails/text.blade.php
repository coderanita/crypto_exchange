@extends('emails.layout')
@php $base = rtrim(optional(\App\Models\Config::first())->url ?? env('APP_URL') ?? '', '/'); @endphp

@section('title', $title ?? 'A message for you')
@section('preheader', 'You have a new message.')
@section('emoji', '📩')

@section('content')
    @isset($name)<p style="margin:0 0 16px;">Hi {{ $name }},</p>@endisset
    <div style="font-size:15px;line-height:1.7;color:#454a5c;">
        {!! isset($message) ? nl2br(e($message)) : (isset($body) ? nl2br(e($body)) : 'Thank you for being with us.') !!}
    </div>

    @include('emails._button', ['url' => $base . '/dashboard', 'label' => 'Open my dashboard'])
@endsection
