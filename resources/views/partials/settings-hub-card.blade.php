@php
    try {
        $donationTotal  = \Contensio\Donations\Models\Donation::where('status', 'completed')->sum('amount');
        $donationCount  = \Contensio\Donations\Models\Donation::where('status', 'completed')->count();
        $campaignCount  = \Contensio\Donations\Models\DonationCampaign::count();
    } catch (\Throwable) {
        $donationTotal = 0;
        $donationCount = 0;
        $campaignCount = 0;
    }
@endphp
<div class="bg-white border border-gray-200 rounded-xl p-5">
    <div class="flex items-center justify-between mb-3">
        <h3 class="text-sm font-semibold text-gray-900 flex items-center gap-2">
            <i class="bi bi-heart text-gray-400"></i> Donations
        </h3>
        <a href="{{ route('contensio-donations.settings.index') }}" class="text-xs text-ember-500 hover:text-ember-600">Settings</a>
    </div>
    <div class="grid grid-cols-3 gap-2 mb-3 text-sm">
        <div>
            <div class="text-xl font-bold text-green-600">${{ number_format($donationTotal / 100, 0) }}</div>
            <div class="text-xs text-gray-500">Raised</div>
        </div>
        <div>
            <div class="text-xl font-bold text-gray-900">{{ $donationCount }}</div>
            <div class="text-xs text-gray-500">Donations</div>
        </div>
        <div>
            <div class="text-xl font-bold text-blue-600">{{ $campaignCount }}</div>
            <div class="text-xs text-gray-500">Campaigns</div>
        </div>
    </div>
    <a href="{{ route('contensio-donations.admin.index') }}"
       class="block w-full px-3 py-1.5 text-xs text-center border border-gray-200 text-gray-600 rounded-lg hover:bg-gray-50 transition-colors">
        Manage Donations
    </a>
</div>
