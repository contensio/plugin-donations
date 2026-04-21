@php
    $campaignId = $config['campaign_id'] ?? null;
    $campaign = null;
    if ($campaignId) {
        try {
            $campaign = \Contensio\Donations\Models\DonationCampaign::where('id', $campaignId)->active()->first();
        } catch (\Throwable) {}
    }
    if (! $campaign) return;

    $showGoal   = $config['show_goal'] ?? true;
    $showDonors = $config['show_donors'] ?? true;
    $donorCount = $config['donor_count'] ?? 5;
    $title      = ($config['title'] ?? '') ?: $campaign->title;
    $slug       = \Contensio\Donations\Support\DonationsConfig::pageSlug();
@endphp

<div style="border:1px solid #e5e7eb;border-radius:12px;background:#fff;overflow:hidden;padding:1.25rem;">
    <h3 style="font-size:1rem;font-weight:700;color:#111827;margin:0 0 .5rem;">{{ $title }}</h3>

    @if($showGoal && $campaign->goal_amount)
    <div style="margin-bottom:.75rem;">
        <div style="display:flex;justify-content:space-between;font-size:.8125rem;margin-bottom:.375rem;">
            <span style="font-weight:700;color:#16a34a;">{{ $campaign->currencySymbol() }}{{ $campaign->formattedRaised() }}</span>
            <span style="color:#9ca3af;">of {{ $campaign->currencySymbol() }}{{ $campaign->formattedGoal() }}</span>
        </div>
        <div style="width:100%;background:#e5e7eb;border-radius:99px;height:8px;overflow:hidden;">
            <div style="width:{{ $campaign->progressPercent() }}%;background:linear-gradient(90deg,#f97316,#ea580c);height:100%;border-radius:99px;"></div>
        </div>
    </div>
    @else
    <div style="margin-bottom:.75rem;">
        <span style="font-size:1.25rem;font-weight:800;color:#16a34a;">{{ $campaign->currencySymbol() }}{{ $campaign->formattedRaised() }}</span>
        <span style="font-size:.8125rem;color:#9ca3af;margin-left:.25rem;">raised</span>
    </div>
    @endif

    @if($showDonors)
        @php $donors = $campaign->publicDonors($donorCount); @endphp
        @if($donors->isNotEmpty())
        <div style="margin-bottom:.75rem;display:flex;flex-direction:column;gap:.375rem;">
            @foreach($donors as $donor)
            <div style="display:flex;justify-content:space-between;font-size:.8125rem;">
                <span style="color:#374151;">{{ $donor->donor_name }}</span>
                <span style="font-weight:600;color:#16a34a;">{{ $campaign->currencySymbol() }}{{ number_format($donor->amount / 100, 0) }}</span>
            </div>
            @endforeach
        </div>
        @endif
    @endif

    <a href="{{ url('/' . $slug . '/' . $campaign->slug) }}"
       style="display:block;text-align:center;padding:.625rem;background:#f97316;color:#fff;border-radius:8px;font-size:.9375rem;font-weight:700;text-decoration:none;">
        Donate Now
    </a>
</div>
