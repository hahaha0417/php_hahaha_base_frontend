<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FbPostController extends Controller
{
    public function saveTags(Request $request)
    {
        $data = $request->validate([
            'post_id' => ['required', 'string', 'max:150', 'regex:/^[0-9_]+$/'],
            'tags' => ['present', 'array', 'max:30'],
            'tags.*' => ['required', 'string', 'max:50'],
        ]);
        $tags = array_values(array_unique(array_filter(array_map('trim', $data['tags']), fn ($tag) => $tag !== '')));
        $path = config('fb-post.tags_file', base_path('../../public/app2/file/fb-post-tags.json'));
        $file = @fopen($path, 'c+');
        if (! $file) abort(500, '無法開啟標籤檔案。');
        try {
            if (! flock($file, LOCK_EX)) abort(500, '無法鎖定標籤檔案。');
            rewind($file);
            $contents = stream_get_contents($file);
            $all = $contents === '' ? [] : json_decode($contents, true);
            if (! is_array($all)) abort(500, '標籤檔案格式錯誤，請檢查檔案。');
            foreach ($all as $tag => $postIds) {
                if (! is_array($postIds)) abort(500, '標籤檔案格式錯誤，請檢查檔案。');
                $all[$tag] = array_values(array_filter($postIds, fn ($id) => (string) $id !== $data['post_id']));
                if (! $all[$tag]) unset($all[$tag]);
            }
            foreach ($tags as $tag) {
                $all[$tag] ??= [];
                $all[$tag][] = $data['post_id'];
            }
            $json = json_encode((object) $all, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR);
            rewind($file);
            if (! ftruncate($file, 0) || fwrite($file, $json) !== strlen($json) || ! fflush($file)) abort(500, '無法儲存標籤。');
            flock($file, LOCK_UN);
        } finally {
            fclose($file);
        }
        return response()->json(['tags' => $tags]);
    }

    public function index(Request $request)
    {
        return $this->browse($request, 'fb-post');
    }

    public function calendar(Request $request)
    {
        return $this->browse($request, 'fb-post-calendar');
    }

    public function search(Request $request)
    {
        return $this->browse($request, 'fb-post-search');
    }

    public function bulkTags(Request $request)
    {
        $data = $request->validate([
            'scope' => ['required', 'in:page,all'],
            'operation' => ['sometimes', 'in:add,remove'],
            'source' => ['sometimes', 'in:search,month'],
            'tags' => ['required', 'array', 'min:1', 'max:30'],
            'tags.*' => ['required', 'string', 'max:50'],
        ]);
        $tags = array_values(array_unique(array_filter(array_map('trim', $data['tags']), fn ($tag) => $tag !== '')));
        if (! $tags) return response()->json(['message' => '請輸入標籤。'], 422);
        $source = $data['source'] ?? 'search';
        if ($source === 'month') $request->validate(['month' => ['required', 'regex:/^\d{4}-(0[1-9]|1[0-2])$/']]);
        $posts = $this->browse($request, $source === 'month' ? 'fb-post-calendar' : 'fb-post-search', true);
        if ($data['scope'] === 'page') {
            $page = max(1, (int) $request->query('page', 1));
            $posts = array_slice($posts, ($page - 1) * 30, 30);
        }
        $ids = [];
        foreach ($posts as $post) {
            if (preg_match('/^[0-9_]+$/', $post['id'])) $ids[$post['id']] = $post['id'];
        }
        if (! $ids) return response()->json(['count' => 0]);
        $path = config('fb-post.tags_file', base_path('../../public/app2/file/fb-post-tags.json'));
        $file = @fopen($path, 'c+');
        if (! $file) abort(500, '無法開啟標籤檔案。');
        try {
            if (! flock($file, LOCK_EX)) abort(500, '無法鎖定標籤檔案。');
            rewind($file);
            $contents = stream_get_contents($file);
            $all = $contents === '' ? [] : json_decode($contents, true);
            if (! is_array($all)) abort(500, '標籤檔案格式錯誤。');
            $affected = [];
            $remove = ($data['operation'] ?? 'add') === 'remove';
            foreach ($tags as $tag) {
                if (isset($all[$tag]) && ! is_array($all[$tag])) abort(500, '標籤檔案格式錯誤。');
                $existing = $all[$tag] ?? [];
                if ($remove) {
                    $existing = array_values(array_filter($existing, function ($id) use ($ids, &$affected) {
                        if (isset($ids[(string) $id])) { $affected[(string) $id] = true; return false; }
                        return true;
                    }));
                    if ($existing) $all[$tag] = $existing;
                    else unset($all[$tag]);
                } else {
                    $seen = array_fill_keys(array_map('strval', $existing), true);
                    foreach ($ids as $id) if (! isset($seen[$id])) { $existing[] = $id; $seen[$id] = true; $affected[$id] = true; }
                    $all[$tag] = $existing;
                }
            }
            $json = json_encode((object) $all, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR);
            rewind($file);
            if (! ftruncate($file, 0) || fwrite($file, $json) !== strlen($json) || ! fflush($file)) abort(500, '無法儲存標籤。');
            flock($file, LOCK_UN);
        } finally {
            fclose($file);
        }
        return response()->json(['count' => $remove ? count($affected) : count($ids)]);
    }

    private function browse(Request $request, string $view, bool $returnSearchPosts = false)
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
                    'date' => $data['發布時間'] ?? '',
                    'text' => $data['文字'] ?? '',
                    'url' => $this->safeUrl($data['貼文網址'] ?? ''),
                    'media' => is_array($media) ? $media : [],
                ];
            }
            fclose($handle);
        }
        krsort($months);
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
        $tagsPath = config('fb-post.tags_file', base_path('../../public/app2/file/fb-post-tags.json'));
        $tags = [];
        if (is_file($tagsPath)) {
            $handle = @fopen($tagsPath, 'r');
            if ($handle) {
                if (flock($handle, LOCK_SH)) {
                    $byTag = json_decode(stream_get_contents($handle), true) ?: [];
                    foreach ($byTag as $tag => $postIds) {
                        if (! is_array($postIds)) continue;
                        foreach ($postIds as $postId) {
                            if (is_string($postId) || is_int($postId)) $tags[(string) $postId][] = (string) $tag;
                        }
                    }
                    flock($handle, LOCK_UN);
                }
                fclose($handle);
            }
        }
        $showAll = ! $returnSearchPosts && $view === 'fb-post-calendar' && $request->query('show_all') === '1';
        $matchCount = 0;
        foreach ($posts as &$post) {
            $post['matches'] = false;
            if ($query !== '') {
                if ($searchType === 'post') {
                    $post['matches'] = mb_stripos($post['text'], $query) !== false;
                } else {
                    foreach ($tags[$post['id']] ?? [] as $tag) {
                        if (mb_stripos($tag, $query) !== false) { $post['matches'] = true; break; }
                    }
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
            return view($view, compact('posts', 'query', 'tags', 'searchType', 'from', 'to'));
        }
        if ($returnSearchPosts) return $posts;
        if ($view === 'fb-post') {
            $page = max(1, (int) $request->query('page', 1));
            $posts = new \Illuminate\Pagination\LengthAwarePaginator(array_slice($posts, ($page - 1) * 30, 30), count($posts), 30, $page, ['path' => $request->url(), 'query' => $request->query()]);
        }

        return view($view, [
            'posts' => $posts, 'counts' => $counts, 'month' => $month, 'query' => $query, 'tags' => $tags, 'searchType' => $searchType, 'showAll' => $showAll, 'matchCount' => $matchCount,
            'previous' => $index !== false ? ($keys[$index + 1] ?? null) : null,
            'next' => $index !== false && $index > 0 ? $keys[$index - 1] : null,
        ]);
    }

    private function safeUrl($url): string
    {
        return is_string($url) && in_array(strtolower((string) parse_url($url, PHP_URL_SCHEME)), ['http', 'https'], true) ? $url : '';
    }
}
