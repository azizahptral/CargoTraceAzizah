@extends('layouts.app')

@section('title', 'Manage System Users')

@section('header')
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h2 class="font-extrabold text-2xl text-slate-800 leading-tight">User Accounts & Role Permissions</h2>
            <p class="text-xs text-slate-500 mt-1">Configure user roles (Admin, Operator, Customer) and manage platform access.</p>
        </div>
    </div>
@endsection

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- Create User Form (Admin Privileged) -->
        <div class="bg-white p-6 rounded-2xl border border-matcha-200 shadow-sm space-y-4">
            <div>
                <h4 class="font-bold text-slate-800 text-sm uppercase tracking-wider text-matcha-700">Register Staff / User</h4>
                <p class="text-xs text-slate-500">Privileged user creation (Only Admins can assign Roles)</p>
            </div>
            
            <form method="POST" action="{{ route('admin.users.store') }}" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Full Name *</label>
                    <input type="text" name="name" required placeholder="e.g. Azizah Staff" class="w-full text-xs rounded-xl border-slate-300 focus:border-matcha-500 focus:ring-matcha-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Email Address *</label>
                    <input type="email" name="email" required placeholder="staff@cargotrace.com" class="w-full text-xs rounded-xl border-slate-300 focus:border-matcha-500 focus:ring-matcha-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Password * (Min 8 chars)</label>
                    <input type="password" name="password" required placeholder="••••••••" class="w-full text-xs rounded-xl border-slate-300 focus:border-matcha-500 focus:ring-matcha-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Assigned Role *</label>
                    <select name="role" required class="w-full text-xs rounded-xl border-slate-300 focus:border-matcha-500 focus:ring-matcha-500">
                        <option value="customer">Customer (Consignee)</option>
                        <option value="operator">Logistics Operator</option>
                        <option value="admin">Administrator</option>
                    </select>
                </div>
                <button type="submit" class="w-full bg-matcha-600 hover:bg-matcha-700 text-white font-semibold text-xs py-2 px-4 rounded-xl shadow-sm transition">
                    Create User
                </button>
            </form>
        </div>

        <!-- Users List Table -->
        <div class="bg-white rounded-2xl border border-matcha-200 shadow-sm overflow-hidden lg:col-span-2 space-y-4 p-5">
            <div class="flex flex-col sm:flex-row items-center justify-between gap-3">
                <h4 class="font-bold text-slate-800 text-base">All Platform Users</h4>
                
                <form method="GET" action="{{ route('admin.users.index') }}" class="flex items-center space-x-2 w-full sm:w-auto">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search name/email..." class="text-xs rounded-xl border-slate-300 py-1.5 focus:border-matcha-500">
                    <select name="role" class="text-xs rounded-xl border-slate-300 py-1.5 focus:border-matcha-500">
                        <option value="">All Roles</option>
                        <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                        <option value="operator" {{ request('role') === 'operator' ? 'selected' : '' }}>Operator</option>
                        <option value="customer" {{ request('role') === 'customer' ? 'selected' : '' }}>Customer</option>
                    </select>
                    <button type="submit" class="bg-matcha-600 text-white text-xs px-3 py-1.5 rounded-xl font-semibold">Filter</button>
                </form>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-left text-xs text-slate-600">
                    <thead class="bg-matcha-50/70 font-bold text-slate-700 uppercase tracking-wider text-[11px]">
                        <tr>
                            <th class="py-3 px-4">User</th>
                            <th class="py-3 px-4">Role</th>
                            <th class="py-3 px-4">Shipments</th>
                            <th class="py-3 px-4">Joined</th>
                            <th class="py-3 px-4 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 font-medium">
                        @forelse($users as $u)
                            <tr class="hover:bg-matcha-50/30 transition">
                                <td class="py-3 px-4">
                                    <div class="font-bold text-slate-800">{{ $u->name }}</div>
                                    <div class="text-[11px] text-slate-400">{{ $u->email }}</div>
                                </td>
                                <td class="py-3 px-4">
                                    <form method="POST" action="{{ route('admin.users.update-role', $u) }}" class="inline-flex items-center space-x-1">
                                        @csrf
                                        @method('PATCH')
                                        <select name="role" onchange="this.form.submit()" class="text-xs font-semibold rounded-lg py-1 px-2 border-slate-200
                                            @if($u->role === 'admin') text-purple-700 bg-purple-50
                                            @elseif($u->role === 'operator') text-blue-700 bg-blue-50
                                            @else text-matcha-800 bg-matcha-50 @endif">
                                            <option value="admin" {{ $u->role === 'admin' ? 'selected' : '' }}>Admin</option>
                                            <option value="operator" {{ $u->role === 'operator' ? 'selected' : '' }}>Operator</option>
                                            <option value="customer" {{ $u->role === 'customer' ? 'selected' : '' }}>Customer</option>
                                        </select>
                                    </form>
                                </td>
                                <td class="py-3 px-4">
                                    <span class="px-2 py-0.5 rounded-full bg-slate-100 text-slate-700 font-bold text-[10px]">
                                        {{ $u->shipments_count }} consigned
                                    </span>
                                </td>
                                <td class="py-3 px-4 text-slate-400 font-mono text-[11px]">
                                    {{ $u->created_at->format('d M Y') }}
                                </td>
                                <td class="py-3 px-4 text-right">
                                    @if($u->id !== Auth::id())
                                        <form method="POST" action="{{ route('admin.users.destroy', $u) }}" onsubmit="return confirm('Remove user {{ $u->name }}?');" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-rose-600 hover:text-rose-800 font-semibold text-xs">
                                                Delete
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-[11px] text-slate-400 italic">Current User</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-8 text-center text-slate-400">No users found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="border-t border-matcha-200 pt-3">
                {{ $users->links() }}
            </div>
        </div>

    </div>
</div>
@endsection
