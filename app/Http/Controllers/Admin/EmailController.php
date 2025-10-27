<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class EmailController extends Controller
{
    public function create()
    {
        return view('emails.create');
    }

    public function send(Request $request)
    {
        $request->validate([
            'email'   => 'required|email',
            'subject' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        Mail::send([], [], function ($message) use ($request) {$message->to($request->email, $request->name)
            ->subject($request->subject)->html($request->content);
        });

        return redirect()->route('admin.emails.create')->with('success', 'Email sent successfully!');
    }
}
