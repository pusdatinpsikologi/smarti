<?php

namespace App\Http\Middleware;

use App\Models\ParticipantPurchasedTest;
use Closure;
use DateTime;
use DateTimeZone;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckTestParticipants
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // $test_id = request()->query('test_id') ?? request()->route()->parameter('id');
        // $test_code = request()->query('test_code');

        // $participant_test = ParticipantPurchasedTest::whereCuid($test_id)->first();

        // if ($participant_test === null) {
        //     return abort(404);
        // }

        // if ($participant_test !== null) {
        //     if (new DateTime('now', new DateTimeZone('Asia/Jakarta')) > new DateTime($participant_test->end_date, new DateTimeZone('Asia/Jakarta'))) {
        //         return abort(404);
        //     }

        //     if ($test_code !== $participant_test->voucher_code) {
        //         return abort(403);
        //     }
        // }

        return $next($request);
    }
}
