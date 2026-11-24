<?php

namespace App\Http\Middleware;

use App\Services\LocalizationService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function __construct(
        protected LocalizationService $localizationService
    ) {}

    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $sessionLocale = $request->hasSession() ? $request->session()->get('locale') : null;

        if (is_string($sessionLocale) && $this->localizationService->isSupported($sessionLocale)) {
            $locale = strtolower(trim($sessionLocale));
        } else {
            $locale = $this->localizationService->getDefaultLocale();

            if ($request->hasSession()) {
                $request->session()->put('locale', $locale);
            }
        }

        $this->localizationService->setLocale($locale);

        // Share globally with Blade views
        View::share('currentLocale', $locale);
        View::share('currentDir', $this->localizationService->getDirection($locale));

        return $next($request);
    }
}
