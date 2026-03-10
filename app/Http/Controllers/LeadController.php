<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use Illuminate\Http\Request;

class LeadController extends Controller
{
    /**
     * Store lead from home page form
     */
    public function storeHome(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'nullable|string|max:255',
            'email' => 'required|email|max:255',
            'company_name' => 'nullable|string|max:255',
            'interest' => 'nullable|string|max:255',
        ]);

        $validated['source_page'] = 'home';

        $lead = Lead::create($validated);

        // Debug: browser console me lead data log karo (non-production only)
        Lead::logToConsole($lead);

        // Check if request is AJAX
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'status' => 1,
                'message' => 'Your request has been submitted successfully. Expect a callback from our expert shortly.'
            ]);
        }

        // Normal form submission - redirect back with success message
        return back()->with('success', 'Thank you! We will contact you soon.');
    }

    /**
     * Store lead from contact page form
     */
    public function storeContact(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'nullable|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:50',
            'company_name' => 'nullable|string|max:255',
            'interest' => 'nullable|string|max:255',
            'message' => 'nullable|string',
        ]);

        $validated['source_page'] = 'contact';

        $lead = Lead::create($validated);

        // Debug: browser console me lead data log karo (non-production only)
        Lead::logToConsole($lead);

        // Check if request is AJAX
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'status' => 1,
                'message' => 'Your request has been submitted successfully. Expect a callback from our expert shortly.'
            ]);
        }

        // Normal form submission - redirect back with success message
        return back()->with('success', 'Your message has been submitted successfully!');
    }
}
