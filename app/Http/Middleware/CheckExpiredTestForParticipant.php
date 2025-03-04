<?php

namespace App\Http\Middleware;

use App\Models\PurchasedTest;
use Closure;
use DateTime;
use DateTimeZone;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckExpiredTestForParticipant
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        $purchased_test_query = PurchasedTest::with('users')
            ->whereHas('users', function ($query) use ($user) {
                $query
                    ->where('user_id', $user->id)
                    ->where('end_date', '<', new DateTime('now', new DateTimeZone('Asia/Jakarta')))
                    ->whereIn('status', ['available on condition', 'available']);
            });

        if ($purchased_test_query->get()->isNotEmpty()) {
            $purchased_test_query->update(['status' => 'expired', 'updated_by' => $user->email]);

            $purchased_test_query->get()->each(function ($purchased_test) use ($user) {
                $status = '';
                if ($purchased_test->users()->wherePivot('actual_start_date', '=', null)->get()->isNotEmpty()) {
                    $status = 'expired';
                }

                if ($purchased_test->users()->wherePivot('actual_start_date', '!=', null)->get()->isNotEmpty()) {
                    $status = 'done';
                }

                $purchased_test->users()->updateExistingPivot($user->id, ['status' => $status, 'updated_by' => $user->email]);
            });
        }

        return $next($request);
    }
}
