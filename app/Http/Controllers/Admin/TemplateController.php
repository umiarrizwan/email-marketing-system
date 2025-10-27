<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\EmailTemplate;
use Illuminate\Support\Facades\Mail;
use App\Mail\CampaignMail;

class TemplateController extends Controller
{
    public function index()
    {
        $templates = EmailTemplate::latest()->paginate(10);
        return view('admin.templates.index', compact('templates'));
    }

    public function create()
    {
        return view('admin.templates.create');
    }

    public function store(Request $request)
{
    $request->validate([
        'name'    => 'required|string|max:255',
        'subject' => 'required|string|max:255',
        'html'    => 'required|string',   
        'design'  => 'required|string',   
    ]);

    // Save template
    EmailTemplate::create([
        'name'    => $request->name,
        'subject' => $request->subject,
        'html'    => $request->html,
        'design'  => $request->design,
    ]);

    return redirect()
        ->route('admin.templates.index')
        ->with('success', 'Template created successfully.');
}

    public function edit(EmailTemplate $template)
    {
        return view('admin.templates.edit', compact('template'));
    }

    public function update(Request $request, EmailTemplate $template)
    {
        $request->validate([
            'name'    => 'required|string|max:255',
            'subject' => 'required|string|max:255',
            'html'    => 'required|string',
            'design'  => 'required|string',
        ]);

        $template->update([
            'name'    => $request->name,
            'subject' => $request->subject,
            'html'    => $request->html,
            'design'  => $request->design,
        ]);

        return redirect()->route('admin.templates.index')->with('success', 'Template updated successfully.');
    }

    public function destroy(EmailTemplate $template)
    {
        $template->delete();
        return redirect()->route('admin.templates.index')->with('success', 'Template deleted successfully.');
    }

    public function sendTest(Request $request, EmailTemplate $template)
    {
        $request->validate(['email' => 'required|email']);

        Mail::to($request->email)->send(new CampaignMail((object)[
            'subject' => $template->subject,
            'content' => $template->html,
        ]));

        return redirect()->back()->with('success', 'Test email sent to '.$request->email);
    }
}
