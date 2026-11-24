<?php

namespace App\Http\Controllers;

use App\Services\LocalizationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LocaleController extends Controller
{
    public function __construct(
        protected LocalizationService $localizationService
    ) {}

    /**
     * Switch active language and store choice in session.
     */
    public function switch(Request $request, string $locale): RedirectResponse
    {
        if (! $this->localizationService->isSupported($locale)) {
            return redirect()->back(fallback: '/')->with('error', __('common.invalid_locale'));
        }

        $code = strtolower(trim($locale));
        $request->session()->put('locale', $code);
        $this->localizationService->setLocale($code);

        return redirect()->back(fallback: '/');
    }
}
