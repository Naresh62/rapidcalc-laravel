<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
class RapidCalcAdmin {
 public function handle(Request $request,Closure $next) {
  if (!auth()->check()) return redirect()->route('rapidcalc.admin.login');
  abort_unless((bool)auth()->user()->getRawOriginal('is_rapidcalc_admin'),403);
  return $next($request)->header('X-Robots-Tag','noindex, nofollow')->header('Cache-Control','no-store');
 }
}
