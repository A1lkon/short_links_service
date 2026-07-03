<?php

namespace App\Http\Controllers;

use App\Models\ShortLink;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class RedirectShortLinkController extends Controller
{
    /**
     * Метод __invoke() вызывается, когда контроллер указан
     * в маршруте без названия конкретного метода.
     */
    public function __invoke(
        Request $request,
        string $code,
    ): RedirectResponse {
        /**
         * Логируем сам факт попытки перейти по короткой ссылке.
         */
        Log::channel('short_links')->info('Short link redirect requested.', [
            'code' => $code,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'referer' => $request->headers->get('referer'),
        ]);

        /**
         * Ищем ссылку по короткому коду.
         *
         * firstOrFail() автоматически вернёт страницу 404,
         * если такого кода нет.
         */
        $shortLink = ShortLink::query()
            ->where('code', $code)
            ->firstOrFail();

        /**
         * Создаём переход через связь visits().
         *
         * short_link_id Laravel подставит автоматически,
         * потому что create() вызывается через связь.
         */
        $visit = $shortLink->visits()->create([
            'ip_address' => $request->ip(),
            'visited_at' => now(),
        ]);

        /**
         * Логируем успешную запись перехода.
         */
        Log::channel('short_links')->info('Short link visit recorded.', [
            'short_link_id' => $shortLink->id,
            'visit_id' => $visit->id,
            'code' => $shortLink->code,
            'original_url' => $shortLink->original_url,
            'ip_address' => $visit->ip_address,
            'visited_at' => $visit->visited_at?->toDateTimeString(),
        ]);

        /**
         * away() разрешает перенаправлять пользователя
         * на внешний сайт.
         */
        return redirect()->away($shortLink->original_url);
    }
}