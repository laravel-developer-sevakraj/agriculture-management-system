<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use Illuminate\Http\Request;


class ContactController extends Controller
{
    public function index()
    {
        $contacts = Contact::latest()->paginate(10);

        return view('admin.contacts.index', compact('contacts'));
      
    }


public function edit($id)
{
    $contact = Contact::findOrFail($id);

    return view('admin.contacts.edit', compact('contact'));
}

public function update(Request $request, $id)
{
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|max:255',
        'phone' => 'required|string|max:20',
        'message' => 'required|string',
    ]);

    $contact = Contact::findOrFail($id);
    $contact->update($validated);

    return redirect()
        ->route('admin.contacts.index')
        ->with('success', 'Contact updated successfully!');
}

public function destroy($id)
{
    $contact = Contact::findOrFail($id);
    $contact->delete();

    return redirect()
        ->route('admin.contacts.index')
        ->with('success', 'Contact deleted successfully!');
}


}