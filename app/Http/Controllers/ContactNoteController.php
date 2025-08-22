<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactNoteRequest;
use App\Http\Requests\UpdateContactNoteRequest;
use App\Models\Contact;
use App\Models\ContactNote;

class ContactNoteController extends Controller
{
    public function store(StoreContactNoteRequest $request, Contact $contact)
    {
        // Re-enable authorization
        $this->authorize('create', ContactNote::class);

        $note = $contact->notes()->create([
            'user_id' => auth()->id(),
            'body' => $request->body,
        ]);

        return redirect()->back()->with('success', 'Note added successfully.');
    }

    public function update(UpdateContactNoteRequest $request, ContactNote $note)
    {
        // Re-enable authorization
        $this->authorize('update', $note);

        $note->update([
            'body' => $request->body,
        ]);

        return redirect()->back()->with('success', 'Note updated successfully.');
    }

    public function destroy(ContactNote $note)
    {
        // Re-enable authorization
        $this->authorize('delete', $note);

        $note->delete();

        return redirect()->back()->with('success', 'Note deleted successfully.');
    }
}
