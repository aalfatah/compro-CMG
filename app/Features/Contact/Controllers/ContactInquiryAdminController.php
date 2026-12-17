<?php

namespace App\Features\Contact\Controllers;

use App\Features\Contact\Models\ContactInquiry;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContactInquiryAdminController extends Controller
{
    public function index(): View
    {
        return view('admin.inquiries.index', [
            'inquiries' => ContactInquiry::query()->latest()->paginate(15),
        ]);
    }

    public function show(ContactInquiry $inquiry): View
    {
        if ($inquiry->status === 'unread') {
            $inquiry->update(['status' => 'read']);
        }

        return view('admin.inquiries.show', compact('inquiry'));
    }

    public function updateStatus(Request $request, ContactInquiry $inquiry): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:unread,read,replied'],
        ]);
        $inquiry->update($validated);

        return redirect()->back()->with('success', 'Inquiry status updated.');
    }

    public function destroy(ContactInquiry $inquiry): RedirectResponse
    {
        $inquiry->delete();

        return redirect()->route('admin.inquiries.index')->with('success', 'Inquiry deleted.');
    }
}
