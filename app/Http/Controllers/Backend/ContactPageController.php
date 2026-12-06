<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\UpdateContactPageRequest;
use App\Models\ContactPage;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ContactPageController extends Controller
{
    /**
     * Show the form for editing the contact page.
     */
    public function edit(): View
    {
        $contactPage = ContactPage::firstOrCreate([]);

        return view('backend.contact_page.edit_contact_page', compact('contactPage'));
    }

    /**
     * Update the contact page in storage.
     */
    public function update(UpdateContactPageRequest $request): RedirectResponse
    {
        $contactPage = ContactPage::firstOrCreate([]);
        $contactPage->update($request->validated());

        return redirect()
            ->route('contact.edit')
            ->with([
                'message' => 'Contact page updated successfully',
                'alert-type' => 'success',
            ]);
    }
}
