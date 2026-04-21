<?php

/**
 * Donations - Contensio plugin.
 * https://contensio.com
 *
 * @copyright   Copyright (c) 2026 Iosif Gabriel Chimilevschi
 * @license     https://www.gnu.org/licenses/agpl-3.0.txt  AGPL-3.0-or-later
 */

namespace Contensio\Donations\Http\Controllers\Admin;

use Contensio\Donations\Support\DonationsConfig;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class SettingsController extends Controller
{
    public function index()
    {
        $settings = DonationsConfig::all();
        return view('contensio-donations::admin.settings', compact('settings'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'page_slug'        => 'nullable|string|max:100|regex:/^[a-z0-9\-]+$/',
            'stripe_key'       => 'nullable|string|max:200',
            'stripe_secret'    => 'nullable|string|max:200',
            'paypal_client_id' => 'nullable|string|max:200',
            'paypal_secret'    => 'nullable|string|max:200',
            'paypal_mode'      => 'nullable|in:sandbox,live',
        ]);

        DonationsConfig::save([
            'page_slug'        => trim($request->input('page_slug', 'donate')) ?: 'donate',
            'stripe_key'       => trim($request->input('stripe_key', '')),
            'stripe_secret'    => trim($request->input('stripe_secret', '')),
            'paypal_client_id' => trim($request->input('paypal_client_id', '')),
            'paypal_secret'    => trim($request->input('paypal_secret', '')),
            'paypal_mode'      => $request->input('paypal_mode', 'sandbox'),
        ]);

        return back()->with('success', 'Settings saved.');
    }
}
