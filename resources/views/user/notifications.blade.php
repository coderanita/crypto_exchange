@extends('layouts.app')

@section('title', 'Notifications')
@section('page-title', 'Notifications')
@section('page-subtitle', 'Updates, alerts and announcements')

@section('content')
    <div class="mx-auto max-w-2xl">
        <div class="card overflow-hidden">
            <div class="flex items-center justify-between px-5 py-4 border-b border-line">
                <h2 class="text-base font-semibold">Your notifications</h2>
                @if($data->count())
                    <span class="badge-muted">{{ $data->count() }}</span>
                @endif
            </div>

            @if ($data->count())
                <ul class="divide-y divide-line">
                    @foreach ($data as $n)
                        @php $when = $n->created_at ? \Carbon\Carbon::parse($n->created_at) : null; @endphp
                        <li class="flex gap-4 px-5 py-4 hover:bg-surface transition-colors">
                            <span class="mt-0.5 grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-primary-soft text-primary">
                                <x-icon name="bell" class="h-5 w-5" />
                            </span>
                            <div class="min-w-0 flex-1">
                                <p class="text-sm text-content leading-relaxed">{{ $n->message }}</p>
                                @if($when)
                                    <p class="text-xs text-faint mt-1" title="{{ $when->format('M d, Y H:i') }}">{{ $when->diffForHumans() }}</p>
                                @endif
                            </div>
                        </li>
                    @endforeach
                </ul>
            @else
                <div class="flex flex-col items-center justify-center py-16 text-center">
                    <span class="grid h-14 w-14 place-items-center rounded-2xl bg-primary-soft text-primary mb-3"><x-icon name="bell" class="h-7 w-7"/></span>
                    <p class="text-sm font-medium">You're all caught up</p>
                    <p class="text-xs text-muted mt-1">New notifications will show up here.</p>
                </div>
            @endif
        </div>
    </div>
@endsection
