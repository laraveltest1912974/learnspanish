<?php

namespace App\Support;

use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cookie;

/**
 * How the list of topics is shown: as thumbnail cards (paginated) or as a compact list.
 * The choice is made with ?layout=grid|list and remembered in a cookie.
 */
class TopicLayout
{
    public const GRID = 'grid';

    public const LIST = 'list';

    public const PER_PAGE = 12;

    public const LIST_PER_PAGE = 30;

    public const COOKIE = 'topics_layout';

    /**
     * The layout asked for in the query string, else the remembered one, else the thumbnails.
     */
    public static function resolve(Request $request): string
    {
        $requested = $request->query('layout');

        if (is_string($requested) && in_array($requested, [self::GRID, self::LIST], true)) {
            Cookie::queue(self::COOKIE, $requested, 60 * 24 * 365);

            return $requested;
        }

        $remembered = $request->cookie(self::COOKIE);

        return $remembered === self::LIST ? self::LIST : self::GRID;
    }

    /**
     * Both layouts are split into pages: PER_PAGE thumbnails or LIST_PER_PAGE list rows.
     *
     * @template TTopic
     *
     * @param  Collection<int, TTopic>  $topics
     * @return LengthAwarePaginator<int, TTopic>
     */
    public static function present(Collection $topics, string $layout, Request $request): LengthAwarePaginator
    {
        $perPage = $layout === self::LIST ? self::LIST_PER_PAGE : self::PER_PAGE;
        $lastPage = max(1, (int) ceil($topics->count() / $perPage));
        $page = min(max(1, Paginator::resolveCurrentPage()), $lastPage);

        return new LengthAwarePaginator(
            $topics->forPage($page, $perPage)->values(),
            $topics->count(),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => Arr::except($request->query(), 'page')],
        );
    }
}
