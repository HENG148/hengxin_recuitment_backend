<?php
namespace App\Http\Middleware;
use Closure; use Illuminate\Http\Request; use Illuminate\Support\Facades\App;
class SetLocale {
  public function handle(Request $request, Closure $next) {
    $locale = $request->query('lang') ?? $request->header('Accept-Language');
    $locale = $locale ? substr($locale, 0, 5) : config('app.locale');
    App::setLocale($locale);
    return $next($request);
  }
}