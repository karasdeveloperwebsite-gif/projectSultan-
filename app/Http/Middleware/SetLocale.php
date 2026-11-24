<?php

namespace App\Http\Middleware;

use App\Services\LocalizationService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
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
        // For the manual locale switcher route (/locale/{locale}), let LocaleController handle its own validation
        if ($request->routeIs('locale.switch')) {
            $sessionLocale = $request->hasSession() ? $request->session()->get('locale') : null;
            $locale = (is_string($sessionLocale) && $this->localizationService->isSupported($sessionLocale))
                ? strtolower(trim($sessionLocale))
                : $this->localizationService->getDefaultLocale();

            $this->localizationService->setLocale($locale);
            URL::defaults(['locale' => $locale]);

            View::share('currentLocale', $locale);
            View::share('currentDir', $this->localizationService->getDirection($locale));

            return $next($request);
        }

        $routeLocale = $request->route('locale');

        if ($routeLocale !== null) {
            // URL-based locale is authoritative for localized routes
            if (! $this->localizationService->isSupported($routeLocale)) {
                abort(404, 'Language not supported.');
            }

            $locale = strtolower(trim($routeLocale));
            $this->localizationService->setLocale($locale);

            if ($request->hasSession()) {
                $request->session()->put('locale', $locale);
            }

            URL::defaults(['locale' => $locale]);
        } else {
            // Non-prefixed routes (admin, api, auth, root) use session or default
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
            URL::defaults(['locale' => $locale]);
        }

        // Share globally with Blade views
        View::share('currentLocale', $locale);
        View::share('currentDir', $this->localizationService->getDirection($locale));

        return $next($request);
    }
}
