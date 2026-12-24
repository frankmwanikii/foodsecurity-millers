<?php

namespace App\View\Components;

use App\Support\Recaptcha as RecaptchaVerifier;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Recaptcha extends Component
{
    public function shouldRender(): bool
    {
        return RecaptchaVerifier::enabled();
    }

    public function render(): View|Closure|string
    {
        return view('components.recaptcha', [
            'siteKey' => (string) config('services.recaptcha.site_key'),
        ]);
    }
}
