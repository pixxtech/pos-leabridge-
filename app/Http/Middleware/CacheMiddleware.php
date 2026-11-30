<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;


class CacheMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        if(Cache::has($this->cacheKey($request))){
            return Cache::get($this->cacheKey($request));
        }
        return $next($request);
    }

    public function terminate($request, $response)
    {
        if(Cache::has($this->cacheKey($request))){
            return ;
        }
        Cache::put($this->cacheKey($request), $resposnse->getContent(), Carbon::now()->addDays(10));
    }


    private function cacheKey($request): string{
        return md5($request->fullUrl());
    }
}
