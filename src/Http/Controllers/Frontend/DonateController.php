<?php

/**
 * Donations - Contensio plugin.
 * https://contensio.com
 *
 * @copyright   Copyright (c) 2026 Iosif Gabriel Chimilevschi
 * @license     https://www.gnu.org/licenses/agpl-3.0.txt  AGPL-3.0-or-later
 */

namespace Contensio\Donations\Http\Controllers\Frontend;

use Contensio\Donations\Models\Donation;
use Contensio\Donations\Models\DonationCampaign;
use Contensio\Donations\Support\DonationsConfig;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class DonateController extends Controller
{
    /** Show campaign donation page. */
    public function show(string $slug)
    {
        $campaign = DonationCampaign::where('slug', $slug)
            ->active()
            ->firstOrFail();

        $stripeEnabled = DonationsConfig::stripeEnabled();
        $paypalEnabled = DonationsConfig::paypalEnabled();
        $stripeKey     = DonationsConfig::stripeKey();
        $paypalClientId = DonationsConfig::paypalClientId();
        $paypalMode    = DonationsConfig::paypalMode();

        return view('contensio-donations::public.donate',
            compact('campaign', 'stripeEnabled', 'paypalEnabled', 'stripeKey', 'paypalClientId', 'paypalMode'));
    }

    /** Create a Stripe Checkout session for a donation. */
    public function stripeCheckout(Request $request, string $slug)
    {
        $campaign = DonationCampaign::where('slug', $slug)->active()->firstOrFail();

        if (! DonationsConfig::stripeEnabled()) {
            return back()->with('error', 'Stripe payments are not configured.');
        }

        $request->validate([
            'amount'       => 'required|numeric|min:1',
            'frequency'    => 'required|in:one_time,monthly,yearly',
            'donor_name'   => 'nullable|string|max:200',
            'donor_email'  => 'nullable|email|max:200',
            'donor_message'=> 'nullable|string|max:1000',
            'is_anonymous' => 'sometimes',
        ]);

        $amountCents = (int) ($request->input('amount') * 100);

        // Create a pending donation record
        $donation = Donation::create([
            'campaign_id'    => $campaign->id,
            'amount'         => $amountCents,
            'currency'       => $campaign->currency,
            'frequency'      => $request->input('frequency'),
            'payment_method' => 'stripe',
            'status'         => 'pending',
            'donor_name'     => strip_tags(trim($request->input('donor_name', ''))),
            'donor_email'    => trim($request->input('donor_email', '')),
            'donor_message'  => strip_tags(trim($request->input('donor_message', ''))),
            'is_anonymous'   => $request->boolean('is_anonymous'),
        ]);

        $stripe = new \Stripe\StripeClient(DonationsConfig::stripeSecret());

        $isRecurring = in_array($request->input('frequency'), ['monthly', 'yearly']);

        if ($isRecurring) {
            $interval = $request->input('frequency') === 'monthly' ? 'month' : 'year';

            $session = $stripe->checkout->sessions->create([
                'mode'       => 'subscription',
                'line_items' => [[
                    'price_data' => [
                        'currency'     => strtolower($campaign->currency),
                        'unit_amount'  => $amountCents,
                        'recurring'    => ['interval' => $interval],
                        'product_data' => ['name' => 'Donation: ' . $campaign->title],
                    ],
                    'quantity' => 1,
                ]],
                'metadata' => ['donation_id' => $donation->id],
                'subscription_data' => ['metadata' => ['donation_id' => $donation->id]],
                'success_url' => route('contensio-donations.public.success', [$slug, 'donation_id' => $donation->id]),
                'cancel_url'  => route('contensio-donations.public.show', $slug),
            ]);
        } else {
            $session = $stripe->checkout->sessions->create([
                'mode'       => 'payment',
                'line_items' => [[
                    'price_data' => [
                        'currency'     => strtolower($campaign->currency),
                        'unit_amount'  => $amountCents,
                        'product_data' => ['name' => 'Donation: ' . $campaign->title],
                    ],
                    'quantity' => 1,
                ]],
                'metadata'    => ['donation_id' => $donation->id],
                'success_url' => route('contensio-donations.public.success', [$slug, 'donation_id' => $donation->id]),
                'cancel_url'  => route('contensio-donations.public.show', $slug),
            ]);
        }

        $donation->update(['payment_id' => $session->id]);

        return redirect($session->url);
    }

    /** Handle PayPal capture (called from client-side after PayPal approval). */
    public function paypalCapture(Request $request, string $slug)
    {
        $campaign = DonationCampaign::where('slug', $slug)->active()->firstOrFail();

        if (! DonationsConfig::paypalEnabled()) {
            return response()->json(['error' => 'PayPal is not configured.'], 400);
        }

        $request->validate([
            'order_id'     => 'required|string',
            'amount'       => 'required|numeric|min:1',
            'donor_name'   => 'nullable|string|max:200',
            'donor_email'  => 'nullable|email|max:200',
            'donor_message'=> 'nullable|string|max:1000',
            'is_anonymous' => 'sometimes',
        ]);

        $amountCents = (int) ($request->input('amount') * 100);

        $donation = Donation::create([
            'campaign_id'    => $campaign->id,
            'amount'         => $amountCents,
            'currency'       => $campaign->currency,
            'frequency'      => 'one_time',
            'payment_method' => 'paypal',
            'payment_id'     => $request->input('order_id'),
            'status'         => 'completed',
            'donor_name'     => strip_tags(trim($request->input('donor_name', ''))),
            'donor_email'    => trim($request->input('donor_email', '')),
            'donor_message'  => strip_tags(trim($request->input('donor_message', ''))),
            'is_anonymous'   => $request->boolean('is_anonymous'),
        ]);

        // Update campaign cached totals
        $campaign->increment('raised_amount', $amountCents);
        $campaign->increment('donor_count');

        return response()->json([
            'success'     => true,
            'donation_id' => $donation->id,
            'redirect'    => route('contensio-donations.public.success', [$slug, 'donation_id' => $donation->id]),
        ]);
    }

    /** Stripe webhook handler. */
    public function stripeWebhook(Request $request)
    {
        $payload   = $request->getContent();
        $sigHeader = $request->header('Stripe-Signature');
        $secret    = DonationsConfig::all()['stripe_webhook_secret'] ?? '';

        if ($secret) {
            try {
                $event = \Stripe\Webhook::constructEvent($payload, $sigHeader, $secret);
            } catch (\Throwable) {
                return response('Invalid signature.', 400);
            }
        } else {
            $event = json_decode($payload);
        }

        $type = is_object($event) ? ($event->type ?? '') : '';

        if (in_array($type, ['checkout.session.completed', 'invoice.paid'])) {
            $session    = is_object($event->data) ? $event->data->object : (object) [];
            $donationId = $session->metadata->donation_id ?? null;

            if ($donationId) {
                $donation = Donation::where('id', $donationId)->where('status', 'pending')->first();
                if ($donation) {
                    $donation->update([
                        'status'     => 'completed',
                        'payment_id' => $session->payment_intent ?? $session->id ?? $donation->payment_id,
                    ]);

                    $campaign = $donation->campaign;
                    if ($campaign) {
                        $campaign->increment('raised_amount', $donation->amount);
                        $campaign->increment('donor_count');
                    }
                }
            }
        }

        return response('OK', 200);
    }

    /** Success page. */
    public function success(Request $request, string $slug)
    {
        $campaign = DonationCampaign::where('slug', $slug)->firstOrFail();
        $donation = null;

        if ($request->query('donation_id')) {
            $donation = Donation::find($request->query('donation_id'));
        }

        return view('contensio-donations::public.success',
            compact('campaign', 'donation'));
    }
}
