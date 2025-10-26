<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        return $request->user()->contacts;
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required',
            'email' => 'nullable|email',
            'phone_number' => 'nullable',
            'address' => 'nullable',
        ]);

        $contact = $request->user()->contacts()->create($validated);
        return response()->json($contact, 201);
    }

    public function update(Request $request, Contact $contact)
    {
        if ($contact->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $contact->update($request->all());
        return response()->json($contact);
    }

    public function destroy(Request $request, Contact $contact)
    {
        if ($contact->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $contact->delete();
        return response()->json(['message' => 'Deleted successfully']);
    }
}
