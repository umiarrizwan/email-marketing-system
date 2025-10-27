<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Recipient;
use Illuminate\Http\Request;

class RecipientController extends Controller
{
    public function index()
    {
        $recipients = Recipient::latest()->paginate(10);
        return view('admin.recipients.index', compact('recipients'));
    }

    public function create()
    {
        return view('admin.recipients.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'  => 'required|string|max:100',
            'email' => 'required|email|unique:recipients,email',
        ]);

        Recipient::create($request->only('name', 'email'));
        return redirect()->route('admin.recipients.index')->with('success', 'Recipient added successfully!');
    }

    public function destroy($id)
    {
        $recipient = Recipient::findOrFail($id);
        $recipient->delete();

        return back()->with('success', 'Recipient deleted.');
    }
}
