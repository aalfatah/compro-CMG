<?php

namespace App\Features\Contact\Controllers;

use App\Features\Contact\Models\ContactInquiry;
use App\Features\Solutions\Models\SolutionCategory;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContactPublicController extends Controller
{
    public function index(): View
    {
        $categories = SolutionCategory::query()->active()->ordered()->get();

        return view('frontend.contact.index', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        // Honeypot spam protection
        if ($request->filled('website_hp')) {
            return redirect()->back()->with('contact_success', true);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'company_name' => ['nullable', 'string', 'max:160'],
            'email' => ['required', 'email', 'max:160'],
            'phone' => ['nullable', 'string', 'max:60'],
            'subject' => ['required', 'string', 'max:200'],
            'solution_interest' => ['nullable', 'string', 'max:160'],
            'message' => ['required', 'string', 'min:10', 'max:3000'],
        ]);

        ContactInquiry::query()->create(array_merge($validated, [
            'status' => 'unread',
            'ip_address' => $request->ip(),
        ]));

        $successMessage = app()->getLocale() === 'id'
            ? 'Terima kasih. Pesan Anda telah kami terima dan akan segera ditindaklanjuti oleh tim engineering kami.'
            : 'Thank you. Your inquiry has been received and our engineering team will contact you shortly.';

        return redirect()->back()->with('contact_success', $successMessage);
    }
}
