@extends('contensio::admin.layout')
@section('title', 'Donations - ' . $campaign->title)

@section('content')
<div class="flex items-center gap-3 mb-6">
    <a href="{{ route('contensio-donations.admin.index') }}" class="text-gray-400 hover:text-gray-600 transition-colors"><i class="bi bi-arrow-left text-lg"></i></a>
    <h1 class="text-xl font-semibold text-gray-900">{{ $campaign->title }} - Donations</h1>
</div>

<div class="bg-white border border-gray-200 rounded-xl overflow-hidden">
    @if($donations->isEmpty())
        <div class="px-6 py-16 text-center text-gray-400">
            <i class="bi bi-heart text-4xl block mb-3"></i>
            No donations yet.
        </div>
    @else
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-gray-50 border-b border-gray-200">
                    <th class="px-4 py-3 text-left font-medium text-gray-600">Donor</th>
                    <th class="px-4 py-3 text-center font-medium text-gray-600">Amount</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-600">Method</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-600">Frequency</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-600">Status</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-600">Date</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($donations as $d)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3">
                        <span class="font-medium text-gray-900">{{ $d->displayDonor() }}</span>
                        @if($d->donor_email)
                            <div class="text-xs text-gray-400">{{ $d->donor_email }}</div>
                        @endif
                        @if($d->donor_message)
                            <div class="text-xs text-gray-500 italic mt-0.5">"{{ Str::limit($d->donor_message, 60) }}"</div>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-center font-semibold text-green-600">{{ $campaign->currencySymbol() }}{{ $d->formattedAmount() }}</td>
                    <td class="px-4 py-3">
                        <span class="text-xs {{ $d->payment_method === 'stripe' ? 'text-purple-600' : 'text-blue-600' }}">
                            <i class="bi {{ $d->payment_method === 'stripe' ? 'bi-credit-card' : 'bi-paypal' }}"></i>
                            {{ ucfirst($d->payment_method) }}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-xs text-gray-500">{{ $d->frequency === 'one_time' ? 'One-time' : ucfirst($d->frequency) }}</td>
                    <td class="px-4 py-3">
                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium {{ $d->statusBadgeClass() }}">{{ ucfirst($d->status) }}</span>
                    </td>
                    <td class="px-4 py-3 text-xs text-gray-400">{{ $d->created_at->format('M j, Y g:i A') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @if($donations->hasPages())
            <div class="px-4 py-3 border-t border-gray-100">{{ $donations->links() }}</div>
        @endif
    @endif
</div>
@endsection
