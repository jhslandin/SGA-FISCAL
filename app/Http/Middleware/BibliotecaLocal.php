<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
class BibliotecaLocal {
 public function handle(Request $request, Closure $next){
  abort_unless(app()->environment('local') && in_array($request->ip(), ['127.0.0.1','::1'],true),403);
  return $next($request);
 }
}
