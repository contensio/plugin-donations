@extends(config('contensio-donations.public_layout', 'contensio::public.layout'))
@section('title', $campaign->title)

@section('content')
<div style="max-width:640px;margin:0 auto;">

    <div style="border:1px solid #e5e7eb;border-radius:14px;background:#fff;overflow:hidden;">

        {{-- Header --}}
        <div style="padding:2rem;border-bottom:1px solid #f3f4f6;">
            <h1 style="font-size:1.5rem;font-weight:800;color:#111827;margin:0 0 .5rem;">{{ $campaign->title }}</h1>
            @if($campaign->description)
                <p style="color:#6b7280;font-size:.9375rem;margin:0 0 1rem;line-height:1.6;">{{ $campaign->description }}</p>
            @endif

            {{-- Goal thermometer --}}
            @if($campaign->show_goal && $campaign->goal_amount)
            <div style="margin-top:1rem;">
                <div style="display:flex;justify-content:space-between;font-size:.875rem;margin-bottom:.5rem;">
                    <span style="font-weight:700;color:#16a34a;">{{ $campaign->currencySymbol() }}{{ $campaign->formattedRaised() }} raised</span>
                    <span style="color:#9ca3af;">of {{ $campaign->currencySymbol() }}{{ $campaign->formattedGoal() }} goal</span>
                </div>
                <div style="width:100%;background:#e5e7eb;border-radius:99px;height:12px;overflow:hidden;">
                    <div style="width:{{ $campaign->progressPercent() }}%;background:linear-gradient(90deg,#f97316,#ea580c);height:100%;border-radius:99px;transition:width .5s;"></div>
                </div>
                <div style="text-align:right;font-size:.75rem;color:#9ca3af;margin-top:.25rem;">{{ $campaign->progressPercent() }}%</div>
            </div>
            @endif
        </div>

        {{-- Donation form --}}
        <div style="padding:2rem;">

            {{-- Suggested amounts --}}
            @if($campaign->suggested_amounts)
            <div style="display:flex;flex-wrap:wrap;gap:.5rem;margin-bottom:1.25rem;">
                @foreach($campaign->suggested_amounts as $amt)
                    <button type="button" onclick="document.getElementById('donation-amount').value={{ $amt / 100 }}"
                            style="padding:.5rem 1.25rem;border:2px solid #e5e7eb;border-radius:8px;background:#fff;cursor:pointer;font-size:1rem;font-weight:600;color:#374151;transition:border-color .15s;"
                            onmouseover="this.style.borderColor='#f97316'"
                            onmouseout="this.style.borderColor='#e5e7eb'">
                        {{ $campaign->currencySymbol() }}{{ number_format($amt / 100, 0) }}
                    </button>
                @endforeach
            </div>
            @endif

            <form id="stripe-form" action="{{ route('contensio-donations.public.stripe', $campaign->slug) }}" method="POST">
                @csrf

                @if($campaign->allow_custom_amount)
                <div style="margin-bottom:1rem;">
                    <label style="display:block;font-size:.9375rem;font-weight:600;color:#374151;margin-bottom:.375rem;">Amount ({{ $campaign->currency }})</label>
                    <input type="number" name="amount" id="donation-amount" required min="1" step="0.01"
                           value="{{ $campaign->suggested_amounts ? ($campaign->suggested_amounts[1] ?? $campaign->suggested_amounts[0]) / 100 : 10 }}"
                           style="width:100%;border:1px solid #d1d5db;border-radius:8px;padding:.625rem .875rem;font-size:1.125rem;font-weight:700;box-sizing:border-box;">
                </div>
                @endif

                @if($campaign->allow_recurring)
                <div style="margin-bottom:1rem;">
                    <label style="display:block;font-size:.9375rem;font-weight:600;color:#374151;margin-bottom:.375rem;">Frequency</label>
                    <select name="frequency" style="width:100%;border:1px solid #d1d5db;border-radius:8px;padding:.5rem .875rem;font-size:.9375rem;background:#fff;box-sizing:border-box;">
                        <option value="one_time">One-time</option>
                        <option value="monthly">Monthly</option>
                        <option value="yearly">Yearly</option>
                    </select>
                </div>
                @else
                    <input type="hidden" name="frequency" value="one_time">
                @endif

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:.75rem;margin-bottom:1rem;">
                    <div>
                        <label style="display:block;font-size:.9375rem;font-weight:600;color:#374151;margin-bottom:.375rem;">Your Name</label>
                        <input type="text" name="donor_name" maxlength="200" placeholder="Optional"
                               style="width:100%;border:1px solid #d1d5db;border-radius:8px;padding:.5rem .875rem;font-size:.9375rem;box-sizing:border-box;">
                    </div>
                    <div>
                        <label style="display:block;font-size:.9375rem;font-weight:600;color:#374151;margin-bottom:.375rem;">Email</label>
                        <input type="email" name="donor_email" maxlength="200" placeholder="Optional"
                               style="width:100%;border:1px solid #d1d5db;border-radius:8px;padding:.5rem .875rem;font-size:.9375rem;box-sizing:border-box;">
                    </div>
                </div>

                <div style="margin-bottom:1rem;">
                    <label style="display:block;font-size:.9375rem;font-weight:600;color:#374151;margin-bottom:.375rem;">Message</label>
                    <textarea name="donor_message" rows="2" maxlength="1000" placeholder="Optional message..."
                              style="width:100%;border:1px solid #d1d5db;border-radius:8px;padding:.5rem .875rem;font-size:.9375rem;resize:vertical;box-sizing:border-box;"></textarea>
                </div>

                <label style="display:flex;align-items:center;gap:.5rem;font-size:.875rem;color:#6b7280;cursor:pointer;margin-bottom:1.25rem;">
                    <input type="checkbox" name="is_anonymous" value="1" style="width:1rem;height:1rem;">
                    Make my donation anonymous
                </label>

                {{-- Payment buttons --}}
                <div style="display:flex;flex-direction:column;gap:.75rem;">
                    @if($stripeEnabled)
                    <button type="submit"
                            style="width:100%;padding:.75rem;background:#635bff;color:#fff;border:none;border-radius:8px;font-size:1rem;font-weight:700;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:.5rem;">
                        <i class="bi bi-credit-card"></i> Donate with Card
                    </button>
                    @endif
                </div>
            </form>

            @if($paypalEnabled)
            <div style="margin-top:.75rem;">
                <div id="paypal-button-container"></div>
            </div>
            @endif
        </div>
    </div>

    {{-- Donor wall --}}
    @if($campaign->show_donors)
        @php $donors = $campaign->publicDonors(10); @endphp
        @if($donors->isNotEmpty())
        <div style="margin-top:2rem;">
            <h2 style="font-size:1.125rem;font-weight:700;color:#111827;margin:0 0 1rem;">Recent Donors</h2>
            <div style="display:flex;flex-direction:column;gap:.5rem;">
                @foreach($donors as $donor)
                <div style="display:flex;align-items:center;justify-content:space-between;padding:.75rem 1rem;background:#fff;border:1px solid #e5e7eb;border-radius:10px;">
                    <div>
                        <span style="font-weight:600;color:#111827;">{{ $donor->donor_name }}</span>
                        @if($donor->donor_message)
                            <span style="color:#9ca3af;font-size:.8125rem;margin-left:.5rem;">"{{ Str::limit($donor->donor_message, 40) }}"</span>
                        @endif
                    </div>
                    <span style="font-weight:700;color:#16a34a;">{{ $campaign->currencySymbol() }}{{ number_format($donor->amount / 100, 2) }}</span>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    @endif

</div>

@if($paypalEnabled)
<script src="https://www.paypal.com/sdk/js?client-id={{ $paypalClientId }}&currency={{ $campaign->currency }}"></script>
<script>
paypal.Buttons({
    createOrder: function(data, actions) {
        var amount = document.getElementById('donation-amount').value;
        return actions.order.create({
            purchase_units: [{ amount: { value: amount, currency_code: '{{ $campaign->currency }}' } }]
        });
    },
    onApprove: function(data, actions) {
        return actions.order.capture().then(function(details) {
            var form = document.getElementById('stripe-form');
            var formData = new FormData(form);
            fetch('{{ route('contensio-donations.public.paypal.capture', $campaign->slug) }}', {
                method: 'POST',
                headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                body: JSON.stringify({
                    order_id: data.orderID,
                    amount: document.getElementById('donation-amount').value,
                    donor_name: form.querySelector('[name=donor_name]').value,
                    donor_email: form.querySelector('[name=donor_email]').value,
                    donor_message: form.querySelector('[name=donor_message]').value,
                    is_anonymous: form.querySelector('[name=is_anonymous]')?.checked ? 1 : 0
                })
            }).then(function(r) { return r.json(); }).then(function(d) {
                if (d.redirect) window.location = d.redirect;
            });
        });
    }
}).render('#paypal-button-container');
</script>
@endif
@endsection
