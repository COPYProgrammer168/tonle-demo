<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150'],
            'message' => ['required', 'string', 'max:2000'],
            'interest' => ['nullable', 'string', 'max:50'],
            'project_id' => ['nullable', 'integer', 'exists:projects,id'],
            'website' => ['nullable', 'max:0'],
        ]);

        ContactMessage::create([
            'name' => $validated['name'],
            'email' => strtolower($validated['email']),
            'interest' => $validated['interest'] ?? null,
            'message' => $validated['message'],
            'project_id' => $validated['project_id'] ?? null,
            'ip_address' => $request->ip(),
            'user_agent' => substr((string) $request->userAgent(), 0, 255),
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => __('site.contact.form.sent'),
            ], 201);
        }

        return back()->with('success', __('site.contact.form.sent'));
    }
}
