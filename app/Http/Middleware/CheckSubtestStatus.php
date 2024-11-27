<?php

namespace App\Http\Middleware;

use App\Services\MyTestServices;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckSubtestStatus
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
        $subtestId = $request->route()->parameters['subtestId'];
        $test = $this->myTestServices->getTestById($testId);

        $subtest = array_values(
            array_filter($test->subtests, function ($item) use ($subtestId) {
                return $item->id === $subtestId;
            })
        )[0];

        if ($subtest->isComplete) {
            return redirect()->route('my-test');
        }

        return $next($request);
    }
}
