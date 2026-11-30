@extends('layouts.app')

@section('title', 'In-App Notifications')

@section('header')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="font-extrabold text-2xl text-slate-800 leading-tight">In-App Notifications</h2>
            <p class="text-xs text-slate-500 mt-1">Real-time alerts on consignment status updates, milestones, and exception incident logs.</p>
        </div>
        @if(Auth::user()->unreadNotifications->count() > 0)
            <form method="POST" action="{{ route('notifications.read-all') }}">
                @csrf
                <button type="submit" class="px-4 py-2 bg-matcha-600 hover:bg-matcha-700 text-white text-xs font-bold rounded-xl shadow-sm transition">
                    Mark All as Read
                </button>
            </form>
        @endif
    </div>
@endsection

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-4">
    <div class="bg-white rounded-2xl border border-matcha-200 shadow-sm overflow-hidden divide-y divide-slate-100">
        @forelse($notifications as $notif)
            @php $d = $notif->data; @endphp
            <div class="p-5 flex items-start justify-between gap-4 {{ $notif->read_at ? 'bg-white' : 'bg-matcha-50/40' }} transition">
                <div class="flex items-start space-x-3">
                    <div class="mt-0.5 w-9 h-9 rounded-xl flex items-center justify-center shrink-0
                        @if(($d['type'] ?? '') === 'EXCEPTION_RAISED') bg-rose-100 text-rose-600
                        @else bg-matcha-100 text-matcha-700 @endif">
                        @if(($d['type'] ?? '') === 'EXCEPTION_RAISED')
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                        @else
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                        @endif
                    </div>
                    <div class="space-y-1">
                        <div class="flex items-center space-x-2">
                            <span class="font-bold text-sm text-slate-900">{{ $d['title'] ?? 'Notification' }}</span>
                            @if(!$notif->read_at)
                                <span class="px-2 py-0.5 rounded-full text-[9px] font-extrabold bg-matcha-600 text-white uppercase">New</span>
                            @endif
                        </div>
                        <p class="text-xs text-slate-600">{{ $d['message'] ?? '' }}</p>
                        <div class="flex items-center space-x-3 pt-1 text-[11px]">
                            <a href="{{ route('shipments.show', $d['shipment_id']) }}" class="text-matcha-700 hover:underline font-bold">
                                View Shipment {{ $d['shipment_number'] ?? '' }} &rarr;
                            </a>
                            <span class="text-slate-400">&bull;</span>
                            <span class="text-slate-400">{{ $notif->created_at->diffForHumans() }}</span>
                        </div>
                    </div>
                </div>

                @if(!$notif->read_at)
                    <form method="POST" action="{{ route('notifications.read', $notif->id) }}">
                        @csrf
                        <button type="submit" class="text-xs font-semibold text-slate-500 hover:text-slate-800">
                            Dismiss
                        </button>
                    </form>
                @endif
            </div>
        @empty
            <div class="py-12 text-center text-slate-400 text-sm">
                No notifications right now. Everything is up to date!
            </div>
        @endforelse
    </div>

    <div>
        {{ $notifications->links() }}
    </div>
</div>
@endsection
