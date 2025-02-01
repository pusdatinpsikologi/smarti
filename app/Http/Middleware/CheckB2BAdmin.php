<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckB2BAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $psychology_ui_id = 'zgbckyfrrcl58n9';

        $authenticated_user = Auth::user();
        $administrator = User::with('companies')->find($authenticated_user->id);

        $admin_role = $authenticated_user->roles->pluck('name')->first();
        $admin_company_id = $administrator->companies->app_id;

        if ($admin_company_id !== $psychology_ui_id && ($admin_role === 'B2B Admin' || $admin_role === 'Practitioner')) {
            return redirect()->route('access/company/{id}/staff-list', ['id' => $admin_company_id]);
        }

        return $next($request);
    }
}
