<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/**
 * Public pages: add loading="lazy" decoding="async" to every <img> (and <iframe>)
 * that does not set its own loading attribute, so off-screen images only download
 * when the visitor scrolls near them. Images that must load first set
 * loading="eager" or fetchpriority="high" in their markup and are left alone.
 */
class LazyImages
{
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        if (!$request->isMethod('GET') || $request->is('admin/*', 'admin', 'user/*') || $request->ajax()) {
            return $response;
        }
        $type = (string) $response->headers->get('Content-Type');
        if ($type !== '' && stripos($type, 'text/html') === false) {
            return $response;
        }
        if (!method_exists($response, 'getContent') || !method_exists($response, 'setContent')) {
            return $response;
        }
        $html = $response->getContent();
        if (!is_string($html) || stripos($html, '<img') === false) {
            return $response;
        }

        $html = preg_replace_callback('/<(img|iframe)\b([^>]*)>/i', function ($m) {
            $attrs = $m[2];
            if (preg_match('/\b(loading|fetchpriority)\s*=/i', $attrs)) {
                return $m[0];
            }
            $extra = ' loading="lazy"' . (strtolower($m[1]) === 'img' && !preg_match('/\bdecoding\s*=/i', $attrs) ? ' decoding="async"' : '');
            $selfClosing = substr(rtrim($attrs), -1) === '/';
            $attrs = $selfClosing ? rtrim(substr(rtrim($attrs), 0, -1)) . $extra . ' /' : $attrs . $extra;
            return '<' . $m[1] . $attrs . '>';
        }, $html);

        $response->setContent($html);
        return $response;
    }
}