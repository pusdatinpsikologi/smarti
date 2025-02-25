<?php

namespace App\Http\Middleware;

use App\Models\PurchasedTest;
use Closure;
use DateTime;
use DateTimeZone;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckParticipantVoucherStatus
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $company_id = Auth::user()->company_id;
        $user_id = Auth::user()->id;

        $testId = $request->route()->parameters['id'];
        $purchased_test_query = PurchasedTest::with(['users', 'participantTests'])
            ->whereCuid($testId)
            ->whereHas('users.companies', function ($query) use ($company_id, $user_id) {
                $query->where('company_id', $company_id)->where('user_id', $user_id);
            })
            ->first();

        // update voucher status for creator purchased test.
        $purchased_test_query->users()->updateExistingPivot($user_id, ['voucher_status' => 'expired']);

        $existing_participant_at_company = $purchased_test_query->users()->where('user_id', '!=', $user_id);
        $participantTests = $purchased_test_query->participantTests;

        if ($existing_participant_at_company->get()->isNotEmpty()) {
            foreach ($existing_participant_at_company->get() as $existing_participant) {
                $test_is_expired =  new DateTime('now', new DateTimeZone('Asia/Jakarta')) > new DateTime($existing_participant->pivot->end_date, new DateTimeZone('Asia/Jakarta'));

                if ($test_is_expired && ($existing_participant->pivot->voucher_status === 'active' || $existing_participant->pivot->voucher_status === 'sent')) {
                    $existing_participant->pivot->voucher_status = 'expired';
                    $existing_participant->pivot->updated_by = Auth::user()->name;
                    $existing_participant->pivot->save();
                }
            }
        }

        if ($participantTests->isNotEmpty()) {
            foreach ($participantTests as $participantTest) {
                $test_is_expired =  new DateTime('now', new DateTimeZone('Asia/Jakarta')) > new DateTime($participantTest->pivot->end_date, new DateTimeZone('Asia/Jakarta'));

                if ($test_is_expired && ($participantTest->pivot->voucher_status === 'active' || $participantTest->pivot->voucher_status === 'sent')) {
                    $participantTest->pivot->voucher_status = 'expired';
                    $participantTest->pivot->updated_by = Auth::user()->name;
                    $participantTest->pivot->save();
                }
            }
        }
        return $next($request);
    }
}
