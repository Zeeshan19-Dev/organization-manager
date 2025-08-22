<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactMetaRequest;
use App\Models\Contact;
use App\Models\ContactMeta;

class ContactMetaController extends Controller
{
    public function store(StoreContactMetaRequest $request, Contact $contact)
    {
        // Re-enable authorization
        $this->authorize('create', ContactMeta::class);

        // Check if contact already has maximum meta fields
        if ($contact->meta()->count() >= Contact::MAX_META_FIELDS) {
            return redirect()->back()->with('error', 'Maximum of '.Contact::MAX_META_FIELDS.' custom fields allowed per contact.');
        }

        $contact->meta()->create([
            'key' => $request->key,
            'value' => $request->value,
        ]);

        return redirect()->back()->with('success', 'Custom field added successfully.');
    }

    public function destroy(ContactMeta $meta)
    {
        // Re-enable authorization
        $this->authorize('delete', $meta);

        $meta->delete();

        return redirect()->back()->with('success', 'Custom field removed successfully.');
    }
}
