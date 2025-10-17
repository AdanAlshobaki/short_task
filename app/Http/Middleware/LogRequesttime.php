<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class LogRequesttime
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    protected $start;
    public function handle(Request $request, Closure $next): Response
    {
        $this->start=microtime(true);
        return $next($request);
    }
    public function terminate($request,$response){
        $time=microtime(true)-$this->start;
       \Log::info("{$request->method()}{$request->path()}took{$time} s");
    }
}
