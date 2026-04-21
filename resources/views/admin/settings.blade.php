@extends('contensio::admin.layout')
@section('title', 'Donations - Settings')

@section('content')
<div class="flex items-center gap-3 mb-6">
    <a href="{{ route('contensio-donations.admin.index') }}" class="text-gray-400 hover:text-gray-600 transition-colors"><i class="bi bi-arrow-left text-lg"></i></a>
    <h1 class="text-xl font-semibold text-gray-900">Donations - Settings</h1>
</div>

@if(session('success'))
    <div class="mb-4 px-4 py-3 bg-green-50 border border-green-200 text-green-700 rounded-lg text-sm">{{ session('success') }}</div>
@endif

<form action="{{ route('contensio-donations.settings.update') }}" method="POST" class="max-w-2xl space-y-6">
    @csrf

    <div class="bg-white border border-gray-200 rounded-xl p-6 space-y-4">
        <h2 class="text-base font-semibold text-gray-900 flex items-center gap-2"><i class="bi bi-sliders text-gray-400"></i> General</h2>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Page URL Slug</label>
            <div class="flex items-center gap-2">
                <span class="text-sm text-gray-400">{{ url('/') }}/</span>
                <input type="text" name="page_slug" maxlength="100" value="{{ old('page_slug', $settings['page_slug'] ?? 'donate') }}"
                       class="flex-1 border border-gray-300 rounded-lg px-3 py-2 text-sm font-mono focus:ring-2 focus:ring-ember-400 focus:border-transparent">
            </div>
        </div>
    </div>

    <div class="bg-white border border-gray-200 rounded-xl p-6 space-y-4">
        <h2 class="text-base font-semibold text-gray-900 flex items-center gap-2"><i class="bi bi-credit-card text-gray-400"></i> Stripe</h2>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Publishable Key</label>
            <input type="text" name="stripe_key" maxlength="200" value="{{ old('stripe_key', $settings['stripe_key'] ?? '') }}" placeholder="pk_live_..."
                   class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm font-mono focus:ring-2 focus:ring-ember-400 focus:border-transparent">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Secret Key</label>
            <input type="password" name="stripe_secret" maxlength="200" value="{{ old('stripe_secret', $settings['stripe_secret'] ?? '') }}" placeholder="sk_live_..."
                   class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm font-mono focus:ring-2 focus:ring-ember-400 focus:border-transparent">
        </div>
    </div>

    <div class="bg-white border border-gray-200 rounded-xl p-6 space-y-4">
        <h2 class="text-base font-semibold text-gray-900 flex items-center gap-2"><i class="bi bi-paypal text-gray-400"></i> PayPal</h2>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Client ID</label>
            <input type="text" name="paypal_client_id" maxlength="200" value="{{ old('paypal_client_id', $settings['paypal_client_id'] ?? '') }}"
                   class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm font-mono focus:ring-2 focus:ring-ember-400 focus:border-transparent">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Secret</label>
            <input type="password" name="paypal_secret" maxlength="200" value="{{ old('paypal_secret', $settings['paypal_secret'] ?? '') }}"
                   class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm font-mono focus:ring-2 focus:ring-ember-400 focus:border-transparent">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Mode</label>
            <select name="paypal_mode" class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-ember-400 focus:border-transparent">
                <option value="sandbox" {{ ($settings['paypal_mode'] ?? 'sandbox') === 'sandbox' ? 'selected' : '' }}>Sandbox</option>
                <option value="live"    {{ ($settings['paypal_mode'] ?? '') === 'live' ? 'selected' : '' }}>Live</option>
            </select>
        </div>
    </div>

    <button type="submit" class="px-5 py-2.5 bg-ember-500 hover:bg-ember-600 text-white text-sm font-medium rounded-lg transition-colors">Save Settings</button>
</form>
@endsection
