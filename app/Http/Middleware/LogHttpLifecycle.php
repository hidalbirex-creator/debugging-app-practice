<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class LogHttpLifecycle
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // 【前処理】お客さんがお店に入ってきたとき（コントローラーが実行される前）
        \Log::info('=== Request received ===', [
            'method' => $request->method(), // GETやPOSTなどの種類
            'url' => $request->url(),       // アクセスされたURL
            'input' => $request->all(),     // 送信されてきたデータ（nameやemailなど）
        ]);

        // 💡 ここでお客さんを奥の「レジ（コントローラー）」に進ませます！
        $response = $next($request);

        // 【後処理】レジが終わって、お客さんが出ていくとき（コントローラーが実行された後）
        \Log::info('=== Response sent ===', [
            'status' => $response->status(), // 200（成功）や302（リダイレクト）などの状態コード
        ]);

        return $response;
    }
}
