<?php

namespace App\Http\Controllers;

use App\Models\QuoteRequest;
use Illuminate\Http\Request;

class QuoteController extends Controller
{
    public function store(Request $request)
    {
        \Illuminate\Support\Facades\Log::info('Quote Request Submission:', $request->all());

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'company' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:50',
            'product_interest' => 'required|string|max:255',
            'message' => 'required|string',
        ]);
        
        $validated['status'] = 'pending';
        $validated['is_read'] = false;
        
        $quote = QuoteRequest::create($validated);
        \Illuminate\Support\Facades\Log::info('Quote Request Created:', $quote->toArray());
        
        return back()->with('success', 'Your quote request has been submitted successfully! We will contact you soon.');
    }
}
