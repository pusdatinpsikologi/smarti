<?php

namespace App\Http\Middleware;

use App\Models\ParticipantPurchasedTest;
use Closure;
use DateTime;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckTestResult
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $test_id = request()->query('test_id') ?? request()->route()->parameter('id');
        $participant_test = ParticipantPurchasedTest::whereCuid($test_id)->first();

        $today = new DateTime();
        $today_date_without_time = new DateTime($today->format('Y-m-d'));

        $start_date = new DateTime($participant_test->purchasedTest->start_date);
        $start_date_without_time = new DateTime($start_date->format('Y-m-d'));

        $interval = $today_date_without_time->diff($start_date_without_time);
        $months = $interval->m + ($interval->y * 12);

        if ($months > 0) {
            return abort(404);
        }

        return $next($request);
    }
}
