<?php

namespace App\Http\Middleware;

use App\Models\PurchasedTest;
use Closure;
use DateTime;
use DateTimeZone;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckExpiredTestForAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user_id = Auth::user()->id;

        $purchased_test_id = $request->route()->parameters['id'];

        $purchased_test_query = PurchasedTest::with(['users', 'participantTests'])
            ->where('app_id', $purchased_test_id)
            ->whereHas('users', function ($query) {
                $query
                    ->where('end_date', '<', new DateTime('now', new DateTimeZone('Asia/Jakarta')))
                    ->whereIn('status', ['available on condition', 'available']);
            })
            ->orWhereHas('participantTests', function ($query) {
                $query
                    ->where('end_date', '<', new DateTime('now', new DateTimeZone('Asia/Jakarta')))
                    ->whereIn('status', ['available on condition', 'available']);
            });

        $no_participant = false;
        if ($purchased_test_query->get()->isNotEmpty()) {
            $purchased_test_query->get()->each(function ($purchased_test) use ($user_id, &$no_participant) {

                $existing_participant_at_company = $purchased_test->users->where('id', '!=', $user_id)->count();
                $invitation_participant_at_company = $purchased_test->participantTests->count();

                if ($existing_participant_at_company + $invitation_participant_at_company === 0) {
                    $no_participant = true;
                }

                if ($purchased_test->users()->get()->isNotEmpty()) {
                    $purchased_test->users()->each(function ($user) {
                        if ($user->pivot->actual_start_date === null) {
                            $user->pivot->status = 'expired';
                        }

                        if ($user->pivot->actual_start_date !== null) {
                            $user->pivot->status = 'done';
                        }

                        $user->pivot->updated_by = Auth::user()->email;
                        $user->pivot->save();
                    });
                }

                if ($purchased_test->participantTests()->get()->isNotEmpty()) {
                    $purchased_test->participantTests()->each(function ($guest) {
                        if ($guest->pivot->actual_start_date === null) {
                            $guest->pivot->status = 'expired';
                        }

                        if ($guest->pivot->actual_start_date !== null) {
                            $guest->pivot->status = 'done';
                        }

                        $guest->pivot->updated_by = Auth::user()->email;
                        $guest->pivot->save();
                    });
                }
            });
        }

        $purchased_test = PurchasedTest::whereCuid($purchased_test_id);
        if ($no_participant) {
            $purchased_test->update(['status' => 'expired', 'updated_by' => Auth::user()->email]);
        }

        return $next($request);
    }
}
