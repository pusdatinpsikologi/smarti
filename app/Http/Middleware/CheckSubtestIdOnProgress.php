<?php

namespace App\Http\Middleware;

use App\Services\MyTestServices;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckSubtestIdOnProgress
{
    public function __construct(protected MyTestServices $myTestServices)
    {
    }

    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $testId = $request->route()->parameters['id'];
        $subtestId = $this->myTestServices->getSubtestIdInProgress($testId);

        if ($subtestId !== null) {
            return redirect()->route('my-test/{id}/subtest/{subtestId}/instructions', [
                'id' => $testId,
                'subtestId' => $subtestId,
            ]);
        }

        return $next($request);
    }
}
