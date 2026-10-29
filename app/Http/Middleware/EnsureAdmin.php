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
        if ($request->session()->has('orbitx_user')) {
            $request->session()->forget('orbitx_admin');

            return redirect()
                ->route('admin.login')
                ->with('error', 'Sign out of your member account before accessing the administrator area.');
        }

        $adminId = $request->session()->get('orbitx_admin.id');
        $admin = $adminId
            ? User::whereKey($adminId)->where('is_admin', true)->first()
            : null;

        if (! $admin) {
            $request->session()->forget('orbitx_admin');

            return redirect()
                ->route('admin.login')
                ->with('error', 'Administrator access required.');
        }

        $request->attributes->set('orbitx_admin_user', $admin);

        return $next($request);
    }
}
