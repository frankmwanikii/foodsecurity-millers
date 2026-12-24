<?php

namespace App\Http\Controllers;

use App\KenyaLocations;
use App\Mail\EnquiryConfirmation;
use App\Mail\EnquiryReceived;
use App\Rules\ValidRecaptcha;
use App\Support\Recaptcha;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class EnquiryController extends Controller
{
    public function contact(Request $request): RedirectResponse|JsonResponse
    {
        $data = $request->validate($this->withRecaptcha([
            'first_name' => ['required', 'string', 'max:80'],
            'last_name' => ['required', 'string', 'max:80'],
            'phone' => ['required', 'string', 'max:40'],
            'email' => ['required', 'email', 'max:120'],
            'message' => ['required', 'string', 'max:4000'],
        ]), $this->recaptchaMessages());

        $data = $this->withoutRecaptcha($data);

        $this->store('contact', $data);
        $this->notify('contact', $data);

        return $this->respond($request, 'Thank you. We have received your message and will reply shortly.');
    }

    public function partnership(Request $request): RedirectResponse|JsonResponse
    {
        $data = $request->validate($this->withRecaptcha([
            'first_name' => ['required', 'string', 'max:80'],
            'last_name' => ['required', 'string', 'max:80'],
            'email' => ['required', 'email', 'max:120'],
            'phone' => ['required', 'string', 'max:40'],
            'county' => ['required', 'string', Rule::in(KenyaLocations::counties())],
            'ward' => ['required', 'string', 'max:160'],
            'partner_type' => ['required', 'in:distribution,supplier,community,technology'],
            'message' => ['nullable', 'string', 'max:4000'],
        ]), $this->recaptchaMessages());

        $place = KenyaLocations::find($data['county'], $data['ward']);

        if ($place === null) {
            throw ValidationException::withMessages([
                'ward' => 'Choose an area in the selected county.',
            ]);
        }

        $data['constituency'] = $place['constituency'];
        $data['ward'] = $place['ward'];
        $data = $this->withoutRecaptcha($data);

        $this->store('partnership', $data);
        $this->notify('partnership', $data);

        return $this->respond($request, 'Thank you. We have received your partnership enquiry and will respond promptly.');
    }

    public function newsletter(Request $request): RedirectResponse|JsonResponse
    {
        $data = $request->validate($this->withRecaptcha([
            'email' => ['required', 'email', 'max:120'],
        ]), $this->recaptchaMessages());

        $this->store('newsletter', $this->withoutRecaptcha($data));

        return $this->respond($request, 'You are subscribed. We will send mill updates to that email.');
    }

    private function respond(Request $request, string $message): RedirectResponse|JsonResponse
    {
        if ($request->expectsJson()) {
            return response()->json(['message' => $message]);
        }

        return back()->with('status', $message);
    }

    /**
     * @param  array<string, mixed>  $rules
     * @return array<string, mixed>
     */
    private function withRecaptcha(array $rules): array
    {
        if (! Recaptcha::enabled()) {
            return $rules;
        }

        $rules['g-recaptcha-response'] = ['required', 'string', new ValidRecaptcha];

        return $rules;
    }

    /**
     * @return array<string, string>
     */
    private function recaptchaMessages(): array
    {
        return [
            'g-recaptcha-response.required' => 'Please complete the security check.',
        ];
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function withoutRecaptcha(array $data): array
    {
        unset($data['g-recaptcha-response']);

        return $data;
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
    private function notify(string $kind, array $data): void
    {
        try {
            Mail::to(config('site.email'))->send(new EnquiryReceived($kind, $data));
        } catch (\Throwable $exception) {
            Log::warning('Enquiry mail failed', [
                'kind' => $kind,
                'recipient' => 'staff',
                'error' => $exception->getMessage(),
            ]);
        }

        try {
            Mail::to($data['email'])->send(new EnquiryConfirmation($kind, $data));
        } catch (\Throwable $exception) {
            Log::warning('Enquiry mail failed', [
                'kind' => $kind,
                'recipient' => 'sender',
                'error' => $exception->getMessage(),
            ]);
        }
    }
}
