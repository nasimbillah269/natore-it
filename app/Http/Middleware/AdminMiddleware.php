<?php

namespace App\Http\Middleware;

use Closure;
use App\Permission;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        
        if($activerole =Permission::find(Auth::user()->permission_id)){
        if(Auth::check() && Auth::user()->role->id == 1){
            return $next($request);
        }else{
            return redirect()->route('login');
        }
        }else{
           return abort('401');
        }
    }
}
