<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FbPostController extends Controller
{
    private function monthIndex(array $months): array
    {
        $index = [];
        foreach ($months as $month => $posts) foreach ($posts as $post) {
            if ($post['id'] !== '') $index[$post['id']][$month] = true;
        }
        return $index;
    }

    private function monthlyTags(array $all, array $index): array
    {
        $result = [];
        foreach ($all as $tag => $groups) {
            if (! is_array($groups)) abort(500, '標籤檔案格式錯誤。');
            if (array_is_list($groups)) {
                foreach ($groups as $id) {
                    if ((! is_string($id) && ! is_int($id)) || ! isset($index[(string) $id])) abort(422, '舊標籤中有無法對應月份的貼文 ID，請檢查來源 CSV。');
                    foreach (array_keys($index[(string) $id]) as $month) $result[$tag][$month][] = (string) $id;
                }
            } else {
                foreach ($groups as $month => $ids) {
                    if (! preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', (string) $month) || ! is_array($ids) || ! array_is_list($ids)) abort(500, '標籤檔案格式錯誤。');
                    foreach ($ids as $id) {
                        if (! is_string($id) && ! is_int($id)) abort(500, '標籤檔案格式錯誤。');
                        $result[$tag][$month][] = (string) $id;
                    }
                }
            }
        }
        return $result;
    }

    private function tagStore(array $index, ?callable $update = null): array
    {
        $directory = config('fb-post.tags_directory', base_path('../../public/app2/file/fb_post_tag'));
        $marker = $directory.'/.initialized';
        if ($update && ! is_dir($directory) && ! @mkdir($directory, 0775, true) && ! is_dir($directory)) abort(500, '無法建立標籤資料夾。');
        $lock = null;
        if (is_dir($directory)) {
            $lock = @fopen($directory.'/.lock', $update ? 'c+' : 'r');
            if ($lock && ! flock($lock, $update ? LOCK_EX : LOCK_SH)) abort(500, '無法鎖定標籤資料夾。');
            if (! $lock && ($update || is_file($marker))) abort(500, '無法開啟標籤鎖定檔。');
        }
        try {
            $all = [];
            if (is_file($marker)) {
                foreach (glob($directory.'/*.json') ?: [] as $path) {
                    if (! preg_match('/^(\d{4}-(?:0[1-9]|1[0-2]))\.json$/', basename($path), $match)) continue;
                    $data = json_decode(file_get_contents($path), true);
                    if (! is_array($data)) abort(500, '標籤檔案格式錯誤。');
                    $groups = $this->monthlyTags($data, $index);
                    foreach ($groups as $tag => $months) foreach ($months as $month => $ids) {
                        if ($month !== $match[1]) abort(500, '標籤檔案包含錯誤的月份。');
                        $all[$tag][$month] = $ids;
                    }
                }
            } else {
                $legacy = config('fb-post.tags_file', base_path('../../public/app2/file/fb-post-tags.json'));
                if (is_file($legacy)) {
                    $file = @fopen($legacy, 'r');
                    if (! $file || ! flock($file, LOCK_SH)) abort(500, '無法讀取舊標籤檔案。');
                    try { $content = stream_get_contents($file); } finally { fclose($file); }
                    $data = $content === '' ? [] : json_decode($content, true);
                    if (! is_array($data)) abort(500, '標籤檔案格式錯誤。');
                    $all = $this->monthlyTags($data, $index);
                }
                if ($update && (glob($directory.'/*.json') ?: [])) abort(500, '標籤資料夾已有 JSON 檔案，請先檢查以避免覆寫。');
            }
            if ($update) {
                $original = [];
                foreach ($all as $tag => $groups) foreach ($groups as $month => $ids) $original[$month][$tag][$month] = $ids;
                $update($all);
                $byMonth = [];
                foreach ($all as $tag => $groups) foreach ($groups as $month => $ids) $byMonth[$month][$tag][$month] = $ids;
                foreach (array_unique(array_merge(array_keys($original), array_keys($byMonth))) as $month) {
                    if (is_file($marker) && ($original[$month] ?? []) === ($byMonth[$month] ?? [])) continue;
                    $json = json_encode((object) ($byMonth[$month] ?? []), JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR);
                    if (file_put_contents($directory.'/'.$month.'.json', $json) !== strlen($json)) abort(500, '無法儲存標籤檔案。');
                }
                if (! is_file($marker) && file_put_contents($marker, '1') === false) abort(500, '無法完成標籤資料轉換。');
            }
            return $all;
        } finally { if ($lock) fclose($lock); }
    }

    public function saveTags(Request $request)
    {
        $data = $request->validate([
            'post_id' => ['required', 'string', 'max:150', 'regex:/^[0-9_]+$/'],
            'tags' => ['present', 'array', 'max:30'],
            'tags.*' => ['required', 'string', 'max:50'],
        ]);
        $tags = array_values(array_unique(array_filter(array_map('trim', $data['tags']), fn ($tag) => $tag !== '')));
        $index = $this->monthIndex($this->loadMonths());
        if (! isset($index[$data['post_id']])) abort(422, '找不到貼文所屬月份。');
        $this->tagStore($index, function (&$all) use ($data, $tags, $index) {
            foreach ($all as $tag => $groups) {
                foreach ($groups as $month => $ids) {
                    $all[$tag][$month] = array_values(array_filter($ids, fn ($id) => (string) $id !== $data['post_id']));
                    if (! $all[$tag][$month]) unset($all[$tag][$month]);
                }
                if (! $all[$tag]) unset($all[$tag]);
            }
            foreach ($tags as $tag) {
                foreach (array_keys($index[$data['post_id']]) as $month) $all[$tag][$month][] = $data['post_id'];
            }
        });
        return response()->json(['tags' => $tags]);
    }

    public function index(Request $request)
    {
        return $this->browse($request->duplicate(array_merge($request->query(), ['tag_multi' => '1'])), 'fb-post');
    }

    public function calendar(Request $request)
    {
        return $this->browse($request->duplicate(array_merge($request->query(), ['tag_multi' => '1'])), 'fb-post-calendar');
    }

    public function calendarData(Request $request): array
    {
        return $this->browse($request, 'fb-post-calendar', false, true);
    }

    public function search(Request $request)
    {
        return $this->browse($request->duplicate(array_merge($request->query(), ['tag_multi' => '1'])), 'fb-post-search');
    }

    public function bulkTags(Request $request)
    {
        $data = $request->validate([
            'scope' => ['required', 'in:page,all,ids'],
            'operation' => ['sometimes', 'in:add,remove'],
            'source' => ['sometimes', 'in:search,month,day'],
            'ids' => ['required_if:scope,ids', 'array', 'max:1000'],
            'ids.*' => ['required', 'string', 'max:150', 'regex:/^[0-9_]+$/'],
            'day' => ['required_if:source,day', 'date_format:Y-m-d'],
            'tags' => ['required', 'array', 'min:1', 'max:30'],
            'tags.*' => ['required', 'string', 'max:50'],
        ]);
        $tags = array_values(array_unique(array_filter(array_map('trim', $data['tags']), fn ($tag) => $tag !== '')));
        if (! $tags) return response()->json(['message' => '請輸入標籤。'], 422);
        $source = $data['source'] ?? 'search';
        if ($source === 'day' && $data['scope'] !== 'ids') abort(422, '日期批次操作需要指定貼文。');
        if ($data['scope'] === 'ids' && $source !== 'day') abort(422, '指定貼文需要指定日期。');
        if ($source === 'month') $request->validate(['month' => ['required', 'regex:/^\d{4}-(0[1-9]|1[0-2])$/']]);
        if ($source === 'day') {
            $day = $data['day'];
            $dayRequest = $request->duplicate(['month' => substr($day, 0, 7)]);
            $posts = $this->browse($dayRequest, 'fb-post-calendar', true);
            $selected = array_fill_keys($data['ids'], true);
            $posts = array_values(array_filter($posts, fn ($post) => substr($post['date'], 0, 10) === $day && isset($selected[$post['id']])));
        } else {
            $posts = $this->browse($request, $source === 'month' ? 'fb-post-calendar' : 'fb-post-search', true);
        }
        if ($data['scope'] === 'page') {
            $page = max(1, (int) $request->query('page', 1));
            $posts = array_slice($posts, ($page - 1) * 30, 30);
        }
        $ids = [];
        foreach ($posts as $post) {
            if (preg_match('/^[0-9_]+$/', $post['id'])) $ids[$post['month']][$post['id']] = $post['id'];
        }
        if (! $ids) return response()->json(['count' => 0]);
        $index = $this->monthIndex($this->loadMonths());
        $affected = [];
        $remove = ($data['operation'] ?? 'add') === 'remove';
        $this->tagStore($index, function (&$all) use ($tags, $ids, $remove, &$affected) {
            foreach ($tags as $tag) {
                foreach ($ids as $month => $selected) {
                    $existing = $all[$tag][$month] ?? [];
                    if ($remove) {
                        $existing = array_values(array_filter($existing, function ($id) use ($selected, &$affected) {
                            if (isset($selected[(string) $id])) { $affected[(string) $id] = true; return false; }
                            return true;
                        }));
                        if ($existing) $all[$tag][$month] = $existing;
                        else unset($all[$tag][$month]);
                    } else {
                        $seen = array_fill_keys(array_map('strval', $existing), true);
                        foreach ($selected as $id) if (! isset($seen[$id])) { $existing[] = $id; $seen[$id] = true; $affected[$id] = true; }
                        $all[$tag][$month] = $existing;
                    }
                }
                if (empty($all[$tag])) unset($all[$tag]);
            }
        });
        $selectedIds = [];
        foreach ($ids as $selected) foreach ($selected as $id) $selectedIds[$id] = true;
        return response()->json(['count' => $remove ? count($affected) : count($selectedIds)]);
    }

    private function loadMonths(): array
    {
        $directory = config('fb-post.directory', base_path('../../public/app2/file/fb_post'));
        $months = [];
        foreach (glob($directory.'/*.csv') ?: [] as $file) {
            if (! preg_match('/(\d{4}-(?:0[1-9]|1[0-2]))\.csv$/i', basename($file), $match)) {
                continue;
            }
            $handle = @fopen($file, 'r');
            if (! $handle) continue;
            $header = fgetcsv($handle, 0, ',', '"', '');
            if (! is_array($header)) { fclose($handle); continue; }
            $header[0] = trim(preg_replace('/^\xEF\xBB\xBF/', '', $header[0]), '"');
            $months[$match[1]] ??= [];
            while (($row = fgetcsv($handle, 0, ',', '"', '')) !== false) {
                if (count($header) !== count($row)) continue;
                $data = array_combine($header, $row);
                $media = json_decode($data['媒體資料 JSON'] ?? '[]', true);
                $months[$match[1]][] = [
                    'id' => (string) ($data['貼文 ID'] ?? ''),
                    'month' => $match[1],
                    'date' => $data['發布時間'] ?? '',
                    'text' => $data['文字'] ?? '',
                    'url' => $this->safeUrl($data['貼文網址'] ?? ''),
                    'media' => is_array($media) ? $media : [],
                ];
            }
            fclose($handle);
        }
        krsort($months);
        return $months;
    }

    private function browse(Request $request, string $view, bool $returnSearchPosts = false, bool $returnData = false)
    {
        $months = $this->loadMonths();
        $month = (string) $request->query('month', '');
        if ($returnSearchPosts && $view === 'fb-post-calendar' && ! array_key_exists($month, $months)) abort(422, '找不到指定月份。');
        if (! array_key_exists($month, $months)) {
            $month = array_key_first(array_filter($months)) ?? array_key_first($months) ?? '';
        }
        $posts = $view === 'fb-post-search' ? array_merge(...array_values($months)) : ($months[$month] ?? []);
        usort($posts, fn ($a, $b) => strcmp($b['date'], $a['date']));
        $query = trim((string) $request->query('q', ''));
        $searchType = $request->query('search_type') === 'tag' ? 'tag' : 'post';
        $counts = array_map('count', $months);
        $keys = array_keys($months);
        $index = array_search($month, $keys, true);
        $tags = [];
        $byTag = $this->tagStore($this->monthIndex($months));
        foreach ($byTag as $tag => $groups) foreach ($groups as $ids) foreach ($ids as $postId) {
            if (! in_array((string) $tag, $tags[(string) $postId] ?? [], true)) $tags[(string) $postId][] = (string) $tag;
        }
        $showAll = $view === 'fb-post-calendar' && $request->query('show_all') === '1';
        $matchCount = 0;
        foreach ($posts as &$post) {
            $post['matches'] = false;
            if ($query !== '') {
                if ($searchType === 'post') {
                    $post['matches'] = mb_stripos($post['text'], $query) !== false;
                } else {
                    $terms = $request->query('tag_multi') === '1' ? array_values(array_filter(array_map('trim', preg_split('/[,，]+/u', $query)), fn ($term) => $term !== '')) : [$query];
                    $termMatches = array_map(function ($term) use ($tags, $post) {
                        foreach ($tags[$post['id']] ?? [] as $tag) if (mb_stripos($tag, $term) !== false) return true;
                        return false;
                    }, $terms);
                    $post['matches'] = $termMatches && ($request->query('tag_logic') === 'and' ? ! in_array(false, $termMatches, true) : in_array(true, $termMatches, true));
                }
                if ($post['matches']) $matchCount++;
            }
        }
        unset($post);
        if ($query !== '' && ! $showAll) $posts = array_values(array_filter($posts, fn ($post) => $post['matches']));
        if ($view === 'fb-post-search') {
            $data = $request->validate([
                'date_from' => ['nullable', 'date_format:Y-m-d'],
                'date_to' => array_merge(['nullable', 'date_format:Y-m-d'], $request->filled('date_from') ? ['after_or_equal:date_from'] : []),
            ]);
            $from = $data['date_from'] ?? '';
            $to = $data['date_to'] ?? '';
            if ($from !== '' || $to !== '') {
                $posts = array_values(array_filter($posts, function ($post) use ($from, $to) {
                    $date = substr($post['date'], 0, 10);
                    return preg_match('/^\d{4}-\d{2}-\d{2}$/', $date) && ($from === '' || $date >= $from) && ($to === '' || $date <= $to);
                }));
            }
            if ($returnSearchPosts) return $posts;
            $page = max(1, (int) $request->query('page', 1));
            $posts = new \Illuminate\Pagination\LengthAwarePaginator(array_slice($posts, ($page - 1) * 30, 30), count($posts), 30, $page, ['path' => $request->url(), 'query' => $request->query()]);
            $tagLogic = $request->query('tag_logic') === 'and' ? 'and' : 'or';
            return view($view, compact('posts', 'query', 'tags', 'searchType', 'tagLogic', 'from', 'to'));
        }
        if ($returnSearchPosts) return $posts;
        if ($view === 'fb-post') {
            $page = max(1, (int) $request->query('page', 1));
            $posts = new \Illuminate\Pagination\LengthAwarePaginator(array_slice($posts, ($page - 1) * 30, 30), count($posts), 30, $page, ['path' => $request->url(), 'query' => $request->query()]);
        }

        $data = [
            'posts' => $posts, 'counts' => $counts, 'month' => $month, 'query' => $query, 'tags' => $tags, 'searchType' => $searchType, 'tagLogic' => $request->query('tag_logic') === 'and' ? 'and' : 'or', 'showAll' => $showAll, 'matchCount' => $matchCount,
            'previous' => $index !== false ? ($keys[$index + 1] ?? null) : null,
            'next' => $index !== false && $index > 0 ? $keys[$index - 1] : null,
        ];
        return $returnData ? $data : view($view, $data);
    }

    private function safeUrl($url): string
    {
        return is_string($url) && in_array(strtolower((string) parse_url($url, PHP_URL_SCHEME)), ['http', 'https'], true) ? $url : '';
    }
}
