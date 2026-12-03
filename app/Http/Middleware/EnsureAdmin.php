<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->session()->has('profitmasstradepro_user')) {
            $request->session()->forget('profitmasstradepro_admin');

            return redirect()
                ->route('admin.login')
                ->with('error', 'Sign out of your member account before accessing the administrator area.');
        }

        $adminId = $request->session()->get('profitmasstradepro_admin.id');
        $admin = $adminId
            ? User::whereKey($adminId)->where('is_admin', true)->first()
            : null;

        if (! $admin) {
            $request->session()->forget('profitmasstradepro_admin');

            return redirect()
                ->route('admin.login')
                ->with('error', 'Administrator access required.');
        }

        $request->attributes->set('profitmasstradepro_admin_user', $admin);

        return $next($request);
    }
}
