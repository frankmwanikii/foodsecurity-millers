<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class EnquiryController extends Controller
{
    public function contact(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'first_name' => ['required', 'string', 'max:80'],
            'last_name' => ['required', 'string', 'max:80'],
            'phone' => ['required', 'string', 'max:40'],
            'email' => ['required', 'email', 'max:120'],
            'message' => ['required', 'string', 'max:4000'],
        ]);

        $this->store('contact', $data);
        $this->notify('Contact enquiry from '.$data['first_name'].' '.$data['last_name'], $data);

        return back()->with('status', 'Thank you. We have received your message and will reply shortly.');
    }

    public function partnership(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'first_name' => ['required', 'string', 'max:80'],
            'last_name' => ['required', 'string', 'max:80'],
            'email' => ['required', 'email', 'max:120'],
            'phone' => ['required', 'string', 'max:40'],
            'residence' => ['nullable', 'string', 'max:120'],
            'partner_type' => ['required', 'in:distribution,supplier,community,technology'],
            'message' => ['nullable', 'string', 'max:4000'],
        ]);

        $this->store('partnership', $data);
        $this->notify('Partnership enquiry: '.$data['partner_type'], $data);

        return back()->with('status', 'Thank you. We have received your partnership enquiry and will respond promptly.');
    }

    public function newsletter(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email', 'max:120'],
        ]);

        $this->store('newsletter', $data);

        return back()->with('status', 'You are subscribed. We will send mill updates to that email.');
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function store(string $type, array $data): void
    {
        $payload = [
            'type' => $type,
            'submitted_at' => now()->toIso8601String(),
            'data' => $data,
        ];

        Storage::disk('local')->put(
            'submissions/'.$type.'-'.now()->format('Ymd-His').'-'.Str::lower(Str::random(6)).'.json',
            json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)
        );
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function notify(string $subject, array $data): void
    {
        $lines = collect($data)
            ->map(fn ($value, $key) => str_replace('_', ' ', (string) $key).': '.$value)
            ->implode("\n");

        try {
            Mail::raw($lines, function ($message) use ($subject): void {
                $message->to(config('site.email'))
                    ->subject($subject);
            });
        } catch (\Throwable $exception) {
            Log::warning('Enquiry mail failed', [
                'subject' => $subject,
                'error' => $exception->getMessage(),
            ]);
        }
    }
}
