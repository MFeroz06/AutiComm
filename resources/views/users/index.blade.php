@extends('layouts.app')

@section('title', 'Users & Families — AutiComm')
@section('header_title', 'Users & Families Management')
@section('header_subtitle', 'View registered Parents/Guardians, NGO Administrators, and manage account access')

@section('content')
<div class="bg-white border border-[#E2EBF2] rounded-xl shadow-sm overflow-hidden">
    <div class="px-6 py-4 border-b border-[#E2EBF2] flex items-center justify-between">
        <div>
            <h2 class="text-sm font-bold text-slate-800">Registered System Users</h2>
            <p class="text-xs text-slate-500 mt-0.5">Total accounts: {{ $users->count() }}</p>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-[#F4F8FB] text-xs uppercase text-slate-500 border-b border-[#E2EBF2]">
                <tr>
                    <th class="px-5 py-3">Name</th>
                    <th class="px-5 py-3">Email</th>
                    <th class="px-5 py-3">Role</th>
                    <th class="px-5 py-3">Details (MyKad / Staff No.)</th>
                    <th class="px-5 py-3">Contact No.</th>
                    <th class="px-5 py-3">Account Status</th>
                    <th class="px-5 py-3 text-right">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E2EBF2]">
                @forelse ($users as $account)
                    @php
                        $isParentRole = $account->isParent();
                        $identifier = $isParentRole
                            ? ($account->parentGuardian->mykad_passport_number ?? 'N/A')
                            : ($account->ngoAdministrator->staff_no ?? 'N/A');
                        $phone = $isParentRole
                            ? ($account->parentGuardian->mobile_no ?? 'N/A')
                            : ($account->ngoAdministrator->mobile_no ?? 'N/A');
                    @endphp
                    <tr class="hover:bg-slate-50">
                        <td class="px-5 py-3.5 font-semibold text-slate-900">{{ $account->name }}</td>
                        <td class="px-5 py-3.5 text-slate-600">{{ $account->email }}</td>
                        <td class="px-5 py-3.5">
                            @if ($account->isAdmin())
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-purple-100 text-purple-700">
                                    NGO Administrator
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-sky-100 text-[#1B6B93]">
                                    Parents/Guardian
                                </span>
                            @endif
                        </td>
                        <td class="px-5 py-3.5 text-slate-600">{{ $identifier }}</td>
                        <td class="px-5 py-3.5 text-slate-600">{{ $phone }}</td>
                        <td class="px-5 py-3.5">
                            @if ($account->account_status === 'Active')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-700">
                                    Active
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-red-100 text-red-700">
                                    Inactive
                                </span>
                            @endif
                        </td>
                        <td class="px-5 py-3.5 text-right">
                            @if ($account->id !== Auth::id())
                                <form action="{{ route('users.toggleStatus', $account) }}" method="POST" class="inline"
                                      onsubmit="return confirm('Change account status for {{ $account->name }}?');">
                                    @csrf
                                    @method('PATCH')
                                    @if ($account->account_status === 'Active')
                                        <button type="submit" class="text-xs font-semibold text-red-600 hover:underline">
                                            Deactivate
                                        </button>
                                    @else
                                        <button type="submit" class="text-xs font-semibold text-emerald-600 hover:underline">
                                            Activate
                                        </button>
                                    @endif
                                </form>
                            @else
                                <span class="text-xs text-slate-400 italic">Current User</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-5 py-10 text-center text-sm text-slate-500">
                            No user accounts found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection