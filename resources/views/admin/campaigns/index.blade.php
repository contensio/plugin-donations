@extends('contensio::admin.layout')
@section('title', 'Donations')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-xl font-semibold text-gray-900">Donations</h1>
    <div class="flex items-center gap-2">
        <a href="{{ route('contensio-donations.settings.index') }}"
           class="inline-flex items-center gap-1.5 px-3 py-1.5 text-sm text-gray-600 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">
            <i class="bi bi-gear"></i> Settings
        </a>
        <a href="{{ route('contensio-donations.admin.create') }}"
           class="inline-flex items-center gap-1.5 px-4 py-2 bg-ember-500 hover:bg-ember-600 text-white text-sm font-medium rounded-lg transition-colors">
            <i class="bi bi-plus-lg"></i> New Campaign
        </a>
    </div>
</div>

@if(session('success'))
    <div class="mb-4 px-4 py-3 bg-green-50 border border-green-200 text-green-700 rounded-lg text-sm">{{ session('success') }}</div>
@endif

{{-- Stats --}}
<div class="grid grid-cols-2 gap-4 mb-6">
    <div class="bg-white border border-gray-200 rounded-xl p-5">
        <div class="text-sm text-gray-500">Total Raised</div>
        <div class="text-2xl font-bold text-green-600">${{ number_format($totalRaised / 100, 2) }}</div>
    </div>
    <div class="bg-white border border-gray-200 rounded-xl p-5">
        <div class="text-sm text-gray-500">Total Donations</div>
        <div class="text-2xl font-bold text-gray-900">{{ number_format($totalDonors) }}</div>
    </div>
</div>

<div class="bg-white border border-gray-200 rounded-xl overflow-hidden">
    @if($campaigns->isEmpty())
        <div class="px-6 py-16 text-center text-gray-400">
            <i class="bi bi-heart text-4xl block mb-3"></i>
            No campaigns yet. Create one to start accepting donations.
        </div>
    @else
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-gray-50 border-b border-gray-200">
                    <th class="px-4 py-3 text-left font-medium text-gray-600">Campaign</th>
                    <th class="px-4 py-3 text-center font-medium text-gray-600">Raised</th>
                    <th class="px-4 py-3 text-center font-medium text-gray-600">Goal</th>
                    <th class="px-4 py-3 text-center font-medium text-gray-600">Donations</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-600">Status</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($campaigns as $c)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3">
                        <span class="font-medium text-gray-900">{{ $c->title }}</span>
                        <div class="text-xs text-gray-400 font-mono">/{{ \Contensio\Donations\Support\DonationsConfig::pageSlug() }}/{{ $c->slug }}</div>
                    </td>
                    <td class="px-4 py-3 text-center font-semibold text-green-600">{{ $c->currencySymbol() }}{{ $c->formattedRaised() }}</td>
                    <td class="px-4 py-3 text-center text-gray-500">
                        @if($c->goal_amount)
                            {{ $c->currencySymbol() }}{{ $c->formattedGoal() }}
                            <div class="w-full bg-gray-200 rounded-full h-1.5 mt-1">
                                <div class="bg-ember-500 h-1.5 rounded-full" style="width:{{ $c->progressPercent() }}%"></div>
                            </div>
                        @else
                            -
                        @endif
                    </td>
                    <td class="px-4 py-3 text-center">
                        <a href="{{ route('contensio-donations.admin.donations', $c->id) }}" class="text-blue-600 hover:text-blue-700 font-semibold">{{ $c->donations_count }}</a>
                    </td>
                    <td class="px-4 py-3">
                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium {{ $c->is_active ? 'bg-green-50 text-green-700 border border-green-200' : 'bg-gray-100 text-gray-500 border border-gray-200' }}">
                            {{ $c->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-right">
                        <div class="flex items-center justify-end gap-1">
                            <a href="{{ route('contensio-donations.admin.edit', $c->id) }}"
                               class="inline-flex items-center px-2.5 py-1.5 text-xs font-medium text-gray-600 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">Edit</a>
                            <form action="{{ route('contensio-donations.admin.destroy', $c->id) }}" method="POST" onsubmit="return confirm('Delete this campaign and all its donations?')">
                                @csrf @method('DELETE')
                                <button class="inline-flex items-center px-2 py-1.5 text-xs text-red-600 border border-red-200 rounded-lg hover:bg-red-50 transition-colors"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
