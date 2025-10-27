<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Campaign;
use App\Models\EmailTemplate;
use App\Models\Recipient;
use Illuminate\Support\Facades\Mail;
use App\Mail\CampaignMail;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class CampaignController extends Controller
{
    /**
     * Show all campaigns
     */
    public function index()
    {
        $campaigns = Campaign::latest()->paginate(5);
        return view('admin.campaigns.index', compact('campaigns'));
    }

    /**
     * Show create campaign form
     */
    public function create()
    {
        $templates = EmailTemplate::all();
        $recipients = Recipient::all();
        return view('admin.campaigns.create', compact('templates', 'recipients'));
    }

    /**
     * Store new campaign & send if published
     */
    public function store(Request $request)
    {
        // Validate input
        $validated = $request->validate([
            'title'        => 'required|string|max:255',
            'template_id'  => 'required|exists:email_templates,id',
            'recipients'   => 'required|array',
            'recipients.*' => 'exists:recipients,id',
            'status'       => 'required|in:draft,scheduled,published',
            'scheduled_at' => 'nullable|date',
        ]);

        $template = EmailTemplate::findOrFail($validated['template_id']);

        // Check that the template has HTML content
        if (empty($template->html)) {
            return back()->withErrors([
                'template_id' => 'The selected template has no HTML content.'])->withInput();
    }

        //  Create the campaign
        $campaign = Campaign::create([
            'template_id'  => $validated['template_id'],
            'subject'      => $template->subject,
            'recipients'   => json_encode(array_values($validated['recipients'])),
            'status'       => $validated['status'],
            'scheduled_at' => $validated['status'] === 'scheduled' ? $validated['scheduled_at'] : null,
            'name'         => $validated['title'], 
            'content'      => $template->html,
        ]);

        //  Send immediately if published
        if ($campaign->status === 'published') {
            $this->sendCampaignImmediately($campaign);
        }

        return redirect()->route('admin.campaigns.index')
                        ->with('success', 'Campaign created successfully.');
    }

    /**
     * Update campaign
     */
    public function update(Request $request, Campaign $campaign)
    {
        $request->validate([
            'template_id'  => 'required|exists:email_templates,id',
            'recipients'   => 'required|array',
        ]);

        $campaign->update([
            'template_id' => $request->template_id,
            'recipients'  => json_encode($request->recipients),
            'status'      => $request->status ?? $campaign->status,
        ]);

        return redirect()->route('admin.campaigns.index')
                        ->with('success', 'Campaign updated successfully.');
    }

       public function edit(Campaign $campaign)
{
    $templates = EmailTemplate::all();
    $recipients = Recipient::all();

    // Ensure recipients are always an array
    if (is_string($campaign->recipients)) {
        $campaign->recipients = json_decode($campaign->recipients, true) ?? [];
    }

    return view('admin.campaigns.edit', compact('campaign', 'templates', 'recipients'));
}
    /**
     * Delete campaign
     */
    public function destroy(Campaign $campaign)
    {
        $campaign->delete();
        return redirect()->route('admin.campaigns.index')
                        ->with('success', 'Campaign deleted successfully.');
    }

    /**
     * Send campaign emails immediately when published
     */
    protected function sendCampaignImmediately(Campaign $campaign)
    {
        Log::info('Sending campaign immediately', ['campaign_id' => $campaign->id]);

        // Get template content for sending
        $template = EmailTemplate::find($campaign->template_id);
        if (!$template) {
            Log::error(' Template not found for campaign', ['campaign_id' => $campaign->id]);
            return;
        }

        // Convert recipient IDs to integers
        $recipientIds = array_map('intval', json_decode($campaign->recipients, true));
        Log::info(' Decoded recipients', ['recipient_ids' => $recipientIds]);

        if (!is_array($recipientIds) || empty($recipientIds)) {
            Log::error('Invalid or empty recipient list', ['campaign_id' => $campaign->id]);
            return;
        }

        $emails = Recipient::whereIn('id', $recipientIds)->pluck('email', 'id')->toArray();

        // Log missing recipient IDs
        $missing = array_diff($recipientIds, array_keys($emails));
        if (!empty($missing)) {
            Log::warning(' Missing recipient IDs', ['missing_ids' => $missing]);
        }

        // Send emails one by one
        foreach ($emails as $email) {
            try {
                Log::info('✉ Sending email to', ['email' => $email]);
                Mail::to($email)->send(new CampaignMail($campaign->subject, $template->html));
                Log::info('Campaign email sent successfully', ['email' => $email]);
            } catch (\Exception $e) {
                Log::error(' Failed to send campaign email', [
                    'email' => $email,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        $campaign->update(['status' => 'published']);
        Log::info(' Campaign sending completed', ['campaign_id' => $campaign->id]);
    }

    /**
     * Send scheduled campaigns that are due
     */
    public function sendScheduledCampaigns()
    {
        $now = Carbon::now();

        $scheduledCampaigns = Campaign::where('status', 'scheduled')
            ->where('scheduled_at', '<=', $now)->get();

        if ($scheduledCampaigns->isEmpty()) {
            Log::info(' No scheduled campaigns to send at this time.');
            return;
        }

        foreach ($scheduledCampaigns as $campaign) {
            Log::info('Sending scheduled campaign', ['campaign_id' => $campaign->id]);
            $this->sendCampaignImmediately($campaign);
        }
    }
}
