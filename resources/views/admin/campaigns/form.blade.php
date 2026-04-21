@extends('contensio::admin.layout')
@section('title', $campaign ? 'Edit Campaign' : 'New Campaign')

@section('content')
<div class="flex items-center gap-3 mb-6">
    <a href="{{ route('contensio-donations.admin.index') }}" class="text-gray-400 hover:text-gray-600 transition-colors"><i class="bi bi-arrow-left text-lg"></i></a>
    <h1 class="text-xl font-semibold text-gray-900">{{ $campaign ? 'Edit Campaign' : 'New Campaign' }}</h1>
</div>

@if($errors->any())
    <div class="mb-4 px-4 py-3 bg-red-50 border border-red-200 text-red-700 rounded-lg text-sm">
        <ul class="list-disc list-inside">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
    </div>
@endif

<form method="POST"
      action="{{ $campaign ? route('contensio-donations.admin.update', $campaign->id) : route('contensio-donations.admin.store') }}"
      class="max-w-2xl space-y-6">
    @csrf
    @if($campaign) @method('PUT') @endif

    <div class="bg-white border border-gray-200 rounded-xl p-6 space-y-4">
        <h2 class="text-base font-semibold text-gray-900">Campaign Details</h2>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Title <span class="text-red-500">*</span></label>
            <input type="text" name="title" required maxlength="200" value="{{ old('title', $campaign?->title) }}"
                   class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-ember-400 focus:border-transparent">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
            <textarea name="description" rows="3" maxlength="5000"
                      class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-ember-400 focus:border-transparent">{{ old('description', $campaign?->description) }}</textarea>
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Goal Amount</label>
                <input type="number" name="goal_amount" step="0.01" min="0"
                       value="{{ old('goal_amount', $campaign?->goal_amount ? $campaign->goal_amount / 100 : '') }}"
                       placeholder="Leave blank for no goal"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-ember-400 focus:border-transparent">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Currency</label>
                <select name="currency" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-ember-400 focus:border-transparent">
                    @foreach(['USD', 'EUR', 'GBP'] as $cur)
                        <option value="{{ $cur }}" {{ old('currency', $campaign?->currency ?? 'USD') === $cur ? 'selected' : '' }}>{{ $cur }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Suggested Amounts</label>
            <input type="text" name="suggested_amounts_raw"
                   value="{{ old('suggested_amounts_raw', $campaign?->suggested_amounts ? implode(', ', array_map(fn($v) => $v / 100, $campaign->suggested_amounts)) : '5, 10, 25, 50') }}"
                   placeholder="5, 10, 25, 50"
                   class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-ember-400 focus:border-transparent">
            <p class="mt-1 text-xs text-gray-400">Comma-separated amounts in dollars/euros. Shown as quick-select buttons.</p>
        </div>
    </div>

    <div class="bg-white border border-gray-200 rounded-xl p-6 space-y-4">
        <h2 class="text-base font-semibold text-gray-900">Options</h2>
        <label class="flex items-center gap-3 cursor-pointer">
            <input type="hidden" name="is_active" value="0">
            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $campaign?->is_active ?? true) ? 'checked' : '' }}
                   class="w-4 h-4 rounded border-gray-300 text-ember-500 focus:ring-ember-400">
            <span class="text-sm text-gray-700">Active (accepting donations)</span>
        </label>
        <label class="flex items-center gap-3 cursor-pointer">
            <input type="hidden" name="show_goal" value="0">
            <input type="checkbox" name="show_goal" value="1" {{ old('show_goal', $campaign?->show_goal ?? true) ? 'checked' : '' }}
                   class="w-4 h-4 rounded border-gray-300 text-ember-500 focus:ring-ember-400">
            <span class="text-sm text-gray-700">Show goal thermometer</span>
        </label>
        <label class="flex items-center gap-3 cursor-pointer">
            <input type="hidden" name="show_donors" value="0">
            <input type="checkbox" name="show_donors" value="1" {{ old('show_donors', $campaign?->show_donors ?? true) ? 'checked' : '' }}
                   class="w-4 h-4 rounded border-gray-300 text-ember-500 focus:ring-ember-400">
            <span class="text-sm text-gray-700">Show donor wall</span>
        </label>
        <label class="flex items-center gap-3 cursor-pointer">
            <input type="hidden" name="allow_custom_amount" value="0">
            <input type="checkbox" name="allow_custom_amount" value="1" {{ old('allow_custom_amount', $campaign?->allow_custom_amount ?? true) ? 'checked' : '' }}
                   class="w-4 h-4 rounded border-gray-300 text-ember-500 focus:ring-ember-400">
            <span class="text-sm text-gray-700">Allow custom amount</span>
        </label>
        <label class="flex items-center gap-3 cursor-pointer">
            <input type="hidden" name="allow_recurring" value="0">
            <input type="checkbox" name="allow_recurring" value="1" {{ old('allow_recurring', $campaign?->allow_recurring ?? false) ? 'checked' : '' }}
                   class="w-4 h-4 rounded border-gray-300 text-ember-500 focus:ring-ember-400">
            <span class="text-sm text-gray-700">Allow recurring donations (monthly/yearly)</span>
        </label>
    </div>

    <div class="flex items-center gap-4">
        <button type="submit" class="px-5 py-2.5 bg-ember-500 hover:bg-ember-600 text-white text-sm font-medium rounded-lg transition-colors">
            {{ $campaign ? 'Save Changes' : 'Create Campaign' }}
        </button>
        <a href="{{ route('contensio-donations.admin.index') }}" class="text-sm text-gray-500 hover:text-gray-700">Cancel</a>
    </div>
</form>
@endsection
