<?php

namespace App\Http\Middleware;

use App\Models\Admin;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Hanya admin kelurahan (sudah login) yang boleh lewat.
 * Dipasang pada semua route /admin/* kecuali halaman login.
 */
class AdminOnly
{
    public function handle(Request $request, Closure $next): Response
    {
        $id = $request->session()->get('admin_id');
        $admin = $id ? Admin::find($id) : null;

        if (! $admin) {
            $request->session()->forget('admin_id');

            return redirect()->guest(route('admin.login'))
                ->withErrors(['password' => 'Silakan masuk sebagai admin terlebih dahulu.']);
        }

        $request->attributes->set('admin', $admin);

        return $next($request);
    }
}