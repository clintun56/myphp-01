<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class SetLocale
{
    public function handle(Request $request, Closure $next)
    {
        // เซตค่าเริ่มต้น
        $locale = 'th';
        
        // ถ้ามี lang parameter ใน URL ให้ใช้
        if ($request->has('lang') && in_array($request->input('lang'), ['en', 'th'])) {
            $locale = $request->input('lang');
        }
        // มิฉะนั้นอ่านจาก cookie
        elseif ($request->hasCookie('language')) {
            $locale = $request->cookie('language');
        }
        
        // เซต locale ตั้งแต่ต้น
        app()->setLocale($locale);
        
        return $next($request);
    }
}