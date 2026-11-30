<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Roles;
use Session;
use Symfony\Component\HttpKernel\Exception\HttpException;
class CheckUserRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next, $role_slug = null)
    {
        if($role_slug == null){
            throw new HttpException(403);
        }
        $roles = Session::get('roles');
        // $priv = Roles::is_allowed($role_slug, Session::get('role'));
        // $is_admin = Roles::is_admin(Session::get('role'));
        if($roles[$role_slug] || $roles['is_admin']){
            return $next($request);
        }
        throw new HttpException(403);
    }
}
