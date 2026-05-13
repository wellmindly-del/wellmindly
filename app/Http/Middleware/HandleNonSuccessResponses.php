<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class HandleNonSuccessResponses
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
            // Process the request first
            $response = $next($request);

            if ($request->isMethod('post') && !$request->ajax()) {
    
                $status = $response->getStatusCode();
                if ($status < 200 || $status >= 300) {

                    $errorMessage = match (true) {
                        $status >= 500 => 'A server error occurred. Please try again later.',
                        $status == 404 => 'The requested resource was not found.',
                        $status == 403 => 'You are not authorized to perform this action.',
                        default => 'An unexpected error occurred. Please try again.',
                    };


                  // Determine redirect target
                  $previousUrl = url()->previous();
                  $currentUrl = $request->fullUrl();
  
                  $sameRoute = $previousUrl === $currentUrl;

                }
            }

            if ($request->isMethod('get') && !$request->ajax()) {
    
                $status = $response->getStatusCode();
                if ($status == 404) {
                    return response()->view('errors.404', [], 404);
                }
                if ($status == 419 ) {
                    return response()->view('errors.419', [], 419);
                }
            }

    
            return $response;
    }
}
