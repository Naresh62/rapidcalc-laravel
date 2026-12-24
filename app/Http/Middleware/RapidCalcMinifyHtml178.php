<?php
namespace App\Http\Middleware;
use App\Support\RapidCalcHtml178;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
final class RapidCalcMinifyHtml178
{
    public function handle(Request $request, Closure $next): Response
    {
        $response=$next($request);
        if (!config('rapidcalc_assets178.html_minify',true) || !$request->isMethod('GET') || $request->is('admin','admin/*') || $request->expectsJson()) return $response;
        if ($response->getStatusCode()!==200 || !str_starts_with(strtolower($response->headers->get('Content-Type','')),'text/html') || $response->headers->has('Content-Disposition') || $response->headers->has('Content-Encoding') || str_contains(strtolower($response->headers->get('Cache-Control','')),'no-transform')) return $response;
        $html=$response->getContent(); if (!is_string($html) || $html==='') return $response;
        $minified=RapidCalcHtml178::minify($html);
        if ($minified!==$html) {
            $response->setContent($minified);
            foreach (['Content-Length','ETag','Content-MD5','Digest'] as $header) $response->headers->remove($header);
        }
        return $response;
    }
}
