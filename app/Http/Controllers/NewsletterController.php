<?php

namespace App\Http\Controllers;

use App\Models\NewsletterSubscriber;
use Illuminate\Http\Request;

class NewsletterController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:150'],
            'website' => ['nullable', 'max:0'],
        ]);

        NewsletterSubscriber::firstOrCreate([
            'email' => strtolower($validated['email']),
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => __('site.footer.newsletter.success'),
            ], 201);
        }

        return back()->with('success', __('site.footer.newsletter.success'));
    }
}