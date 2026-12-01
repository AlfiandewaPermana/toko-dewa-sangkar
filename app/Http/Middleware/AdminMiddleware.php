<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $adminId = $request->session()->get('admin_id');

        $admin = $adminId
            ? User::find($adminId)
            : null;

        if (!$admin || $admin->role !== 'admin') {
            $request->session()->forget([
                'admin_id',
                'admin_name',
            ]);

            return redirect()
                ->route('admin.login')
                ->with('error', 'Silakan login sebagai administrator.');
        }

        return $next($request);
    }
}
