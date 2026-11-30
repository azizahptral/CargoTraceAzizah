@extends('layouts.app')

@section('title', 'System Audit Trail')

@section('header')
    <h2 class="font-extrabold text-2xl text-slate-800 leading-tight">System Audit & Security Logs</h2>
@endsection

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    <div class="bg-white rounded-2xl border border-matcha-200 shadow-sm overflow-hidden">
        <div class="p-5 border-b border-matcha-200">
            <h4 class="font-bold text-slate-800 text-base">Immutable Activity Trail</h4>
            <p class="text-xs text-slate-500">Every sensitive action, shipment modification, exception, and status transition is recorded.</p>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-left text-xs text-slate-600">
                <thead class="bg-matcha-50/70 font-bold text-slate-700 uppercase tracking-wider text-[11px]">
                    <tr>
                        <th class="py-3 px-4">Timestamp</th>
                        <th class="py-3 px-4">User / Actor</th>
                        <th class="py-3 px-4">Action</th>
                        <th class="py-3 px-4">Entity</th>
                        <th class="py-3 px-4">Description</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium">
                    @forelse($logs as $log)
                        <tr class="hover:bg-matcha-50/30 transition">
                            <td class="py-3 px-4 font-mono text-slate-500 whitespace-nowrap">
                                {{ $log->created_at->format('Y-m-d H:i:s') }}
                            </td>
                            <td class="py-3 px-4">
                                <span class="font-bold text-slate-800">{{ $log->user->name ?? 'System' }}</span>
                                <div class="text-[10px] text-slate-400">{{ $log->user->role ?? '' }}</div>
                            </td>
                            <td class="py-3 px-4">
                                <span class="font-mono px-2 py-0.5 rounded bg-slate-100 text-slate-800 font-semibold text-[10px]">
                                    {{ $log->action }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-slate-500">
                                {{ class_basename($log->entity_type) }} #{{ $log->entity_id }}
                            </td>
                            <td class="py-3 px-4 text-slate-700 max-w-md">
                                {{ $log->description }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-slate-400">No audit logs recorded yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-matcha-200">
            {{ $logs->links() }}
        </div>
    </div>
</div>
@endsection
