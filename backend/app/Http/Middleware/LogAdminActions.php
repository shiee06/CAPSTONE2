<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Spatie\Activitylog\Models\Activity;
use Symfony\Component\HttpFoundation\Response;

class LogAdminActions
{
	public function handle(Request $request, Closure $next): Response
	{
		$response = $next($request);

		$user = $request->user();
		if ($user && $user->hasRole('Admin')) {
			activity()
				->causedBy($user)
				->withProperties([
					'ip' => $request->ip(),
					'path' => $request->path(),
					'method' => $request->method(),
					'status' => $response->getStatusCode(),
				])
				->event('admin_action')
				->log('Admin action performed');
		}

		return $response;
	}
}
