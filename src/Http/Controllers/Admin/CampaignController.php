<?php

/**
 * Donations - Contensio plugin.
 * https://contensio.com
 *
 * @copyright   Copyright (c) 2026 Iosif Gabriel Chimilevschi
 * @license     https://www.gnu.org/licenses/agpl-3.0.txt  AGPL-3.0-or-later
 */

namespace Contensio\Donations\Http\Controllers\Admin;

use Contensio\Donations\Models\Donation;
use Contensio\Donations\Models\DonationCampaign;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class CampaignController extends Controller
{
    public function index()
    {
        $campaigns = DonationCampaign::withCount(['donations' => fn ($q) => $q->where('status', 'completed')])
            ->latest()
            ->get();

        $totalRaised = DonationCampaign::sum('raised_amount');
        $totalDonors = Donation::where('status', 'completed')->count();

        return view('contensio-donations::admin.campaigns.index',
            compact('campaigns', 'totalRaised', 'totalDonors'));
    }

    public function create()
    {
        return view('contensio-donations::admin.campaigns.form', ['campaign' => null]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        DonationCampaign::create($data);

        return redirect()->route('contensio-donations.admin.index')
            ->with('success', 'Campaign created.');
    }

    public function edit(int $id)
    {
        $campaign = DonationCampaign::findOrFail($id);
        return view('contensio-donations::admin.campaigns.form', compact('campaign'));
    }

    public function update(Request $request, int $id)
    {
        $campaign = DonationCampaign::findOrFail($id);
        $campaign->update($this->validated($request));

        return redirect()->route('contensio-donations.admin.index')
            ->with('success', 'Campaign updated.');
    }

    public function destroy(int $id)
    {
        DonationCampaign::findOrFail($id)->delete();
        return back()->with('success', 'Campaign deleted.');
    }

    /** View donations for a campaign. */
    public function donations(int $id)
    {
        $campaign  = DonationCampaign::findOrFail($id);
        $donations = $campaign->donations()
            ->latest()
            ->paginate(30);

        return view('contensio-donations::admin.donations.index',
            compact('campaign', 'donations'));
    }

    private function validated(Request $request): array
    {
        $request->validate([
            'title'         => 'required|string|max:200',
            'description'   => 'nullable|string|max:5000',
            'goal_amount'   => 'nullable|numeric|min:0',
            'currency'      => 'required|in:USD,EUR,GBP',
            'suggested_amounts_raw' => 'nullable|string|max:200',
        ]);

        $suggestedAmounts = null;
        if ($request->filled('suggested_amounts_raw')) {
            $suggestedAmounts = array_values(array_filter(
                array_map(fn ($v) => (int) (floatval(trim($v)) * 100),
                    explode(',', $request->input('suggested_amounts_raw')))
            ));
        }

        return [
            'title'               => strip_tags(trim($request->input('title'))),
            'description'         => trim($request->input('description', '')),
            'is_active'           => $request->boolean('is_active', true),
            'goal_amount'         => $request->filled('goal_amount') ? (int) ($request->input('goal_amount') * 100) : null,
            'currency'            => $request->input('currency', 'USD'),
            'show_goal'           => $request->boolean('show_goal', true),
            'show_donors'         => $request->boolean('show_donors', true),
            'suggested_amounts'   => $suggestedAmounts,
            'allow_custom_amount' => $request->boolean('allow_custom_amount', true),
            'allow_recurring'     => $request->boolean('allow_recurring'),
        ];
    }
}
