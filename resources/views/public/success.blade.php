@extends(config('contensio-donations.public_layout', 'contensio::public.layout'))
@section('title', 'Thank You - ' . $campaign->title)

@section('content')
<div style="max-width:520px;margin:0 auto;text-align:center;padding:4rem 1rem;">
    <div style="width:64px;height:64px;background:#f0fdf4;border:2px solid #86efac;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 1.5rem;">
        <span style="font-size:2rem;color:#16a34a;">&#10003;</span>
    </div>
    <h1 style="font-size:1.75rem;font-weight:800;color:#111827;margin:0 0 .5rem;">Thank You!</h1>
    <p style="color:#6b7280;font-size:1rem;margin:0 0 1.5rem;line-height:1.6;">
        Your donation to <strong>{{ $campaign->title }}</strong> has been received. Your generosity makes a difference.
    </p>
    @if($donation)
    <div style="background:#f9fafb;border:1px solid #e5e7eb;border-radius:12px;padding:1.25rem;margin-bottom:1.5rem;">
        <div style="font-size:2rem;font-weight:800;color:#16a34a;">{{ $campaign->currencySymbol() }}{{ $donation->formattedAmount() }}</div>
        <div style="font-size:.875rem;color:#9ca3af;">{{ $donation->frequency === 'one_time' ? 'One-time donation' : ucfirst($donation->frequency) . ' donation' }}</div>
    </div>
    @endif
    <a href="{{ route('contensio-donations.public.show', $campaign->slug) }}"
       style="display:inline-block;padding:.625rem 1.5rem;background:#f97316;color:#fff;border-radius:8px;font-size:.9375rem;font-weight:700;text-decoration:none;">
        Back to Campaign
    </a>
</div>
@endsection
