@extends('layouts.app')

@section('title', 'Manage Shipping Carriers')

@section('header')
    <h2 class="font-extrabold text-2xl text-slate-800 leading-tight">Master Data: Logistics Carriers</h2>
@endsection

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- New Carrier Form -->
        <div class="bg-white p-6 rounded-2xl border border-matcha-200 shadow-sm space-y-4">
            <h4 class="font-bold text-slate-800 text-sm uppercase tracking-wider text-matcha-700">Add New Carrier</h4>
            
            <form method="POST" action="{{ route('admin.carriers.store') }}" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Carrier Name *</label>
                    <input type="text" name="name" required placeholder="e.g. Evergreen Marine" class="w-full text-xs rounded-xl border-slate-300 focus:border-matcha-500 focus:ring-matcha-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Code (Unique) *</label>
                    <input type="text" name="code" required placeholder="e.g. EMC" class="w-full text-xs rounded-xl border-slate-300 focus:border-matcha-500 focus:ring-matcha-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Contact Email</label>
                    <input type="email" name="contact_email" placeholder="ops@evergreen.example" class="w-full text-xs rounded-xl border-slate-300 focus:border-matcha-500 focus:ring-matcha-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Phone</label>
                    <input type="text" name="phone" placeholder="+62-21-..." class="w-full text-xs rounded-xl border-slate-300 focus:border-matcha-500 focus:ring-matcha-500">
                </div>
                <button type="submit" class="w-full bg-matcha-600 hover:bg-matcha-700 text-white font-semibold text-xs py-2 px-4 rounded-xl shadow-sm transition">
                    Register Carrier
                </button>
            </form>
        </div>

        <!-- Carrier List Table -->
        <div class="bg-white rounded-2xl border border-matcha-200 shadow-sm overflow-hidden lg:col-span-2">
            <table class="min-w-full divide-y divide-slate-200 text-left text-xs text-slate-600">
                <thead class="bg-matcha-50/70 font-bold text-slate-700 uppercase tracking-wider text-[11px]">
                    <tr>
                        <th class="py-3 px-4">Carrier Name</th>
                        <th class="py-3 px-4">Code</th>
                        <th class="py-3 px-4">Contact Info</th>
                        <th class="py-3 px-4">Active Shipments</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium">
                    @forelse($carriers as $carrier)
                        <tr class="hover:bg-matcha-50/30 transition">
                            <td class="py-3 px-4 font-bold text-slate-800">{{ $carrier->name }}</td>
                            <td class="py-3 px-4 font-mono text-matcha-700 font-bold">{{ $carrier->code }}</td>
                            <td class="py-3 px-4">
                                <div>{{ $carrier->contact_email ?? '-' }}</div>
                                <div class="text-[10px] text-slate-400">{{ $carrier->phone ?? '' }}</div>
                            </td>
                            <td class="py-3 px-4">
                                <span class="px-2 py-0.5 rounded-full bg-matcha-100 text-matcha-800 font-bold text-[10px]">
                                    {{ $carrier->shipments_count }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-8 text-center text-slate-400">No carriers registered.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            <div class="p-4 border-t border-matcha-200">
                {{ $carriers->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
