<?php

namespace App\Http\Controllers;

use Carbon\CarbonImmutable;
use Illuminate\Http\Request;

class AvPapaController extends Controller
{
    private function path(): string
    {
        return config('av-papa.file', base_path('../../public/app2/file/av_papa/av_papa.json'));
    }

    private function tagsPath(): string
    {
        return config('av-papa.tags_file', base_path('../../public/app2/file/av-papa-tags.json'));
    }

    private function legacyTags(array $records): array
    {
        $byTag = [];
        foreach ($records as $record) foreach (($record['tags'] ?? []) as $tag) $byTag[$tag][] = (string) $record['id'];
        return $byTag;
    }

    private function tagStore(array $records, ?callable $update = null)
    {
        $directory = config('av-papa.tags_directory', base_path('../../public/app2/file/av_papa_tag'));
        $marker = $directory.'/.initialized';
        if ($update && ! is_dir($directory) && ! @mkdir($directory, 0775, true) && ! is_dir($directory)) abort(500, '無法建立 AV 標籤資料夾。');
        $lock = null;
        if (is_dir($directory)) {
            $lock = @fopen($directory.'/.lock', $update ? 'c+' : 'r');
            if ($lock && ! flock($lock, $update ? LOCK_EX : LOCK_SH)) abort(500, '無法鎖定 AV 標籤資料夾。');
            if (! $lock && ($update || is_file($marker))) abort(500, '無法開啟 AV 標籤鎖定檔。');
        }
        try {
            $byTag = []; $original = [];
            if (is_file($marker)) {
                foreach (glob($directory.'/*.json') ?: [] as $path) {
                    if (! preg_match('/^(\d{4}-(?:0[1-9]|1[0-2]))\.json$/', basename($path), $match)) continue;
                    $data = json_decode(file_get_contents($path), true);
                    if (! is_array($data)) abort(500, 'AV 標籤檔案格式錯誤。');
                    foreach ($data as $tag => $groups) {
                        if (! is_array($groups) || array_keys($groups) !== [$match[1]] || ! is_array($groups[$match[1]]) || ! array_is_list($groups[$match[1]])) abort(500, 'AV 標籤檔案格式錯誤。');
                        foreach ($groups[$match[1]] as $id) {
                            if (! is_string($id) && ! is_int($id)) abort(500, 'AV 標籤檔案格式錯誤。');
                            $byTag[$tag][] = (string) $id;
                        }
                    }
                    $original[$match[1]] = $data;
                }
            } else {
                $path = $this->tagsPath();
                if (! is_file($path)) $byTag = $this->legacyTags($records);
                else {
                    $file = @fopen($path, 'r');
                    if (! $file || ! flock($file, LOCK_SH)) abort(500, '無法讀取舊 AV 標籤檔案。');
                    try { $contents = stream_get_contents($file); } finally { fclose($file); }
                    $byTag = $contents === '' ? $this->legacyTags($records) : json_decode($contents, true);
                }
                if ($update && (glob($directory.'/*.json') ?: [])) abort(500, 'AV 標籤資料夾已有 JSON 檔案，請先檢查以避免覆寫。');
            }
            if (! is_array($byTag)) abort(500, 'AV 標籤檔案格式錯誤。');
            foreach ($byTag as $ids) if (! is_array($ids)) abort(500, 'AV 標籤檔案格式錯誤。');
            if (! $update) return $byTag;
            $result = $update($byTag, $records);
            $index = [];
            foreach ($records as $record) $index[(string) $record['id']] = substr($record['date'] ?? '', 0, 7);
            $byMonth = [];
            foreach ($byTag as $tag => $ids) foreach ($ids as $id) {
                $month = $index[(string) $id] ?? '';
                if (! preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $month)) abort(422, 'AV 標籤中有無法對應月份的紀錄。');
                $byMonth[$month][$tag][$month][] = (string) $id;
            }
            foreach (array_unique(array_merge(array_keys($original), array_keys($byMonth))) as $month) {
                if (is_file($marker) && ($original[$month] ?? []) === ($byMonth[$month] ?? [])) continue;
                $json = json_encode((object) ($byMonth[$month] ?? []), JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR);
                if (file_put_contents($directory.'/'.$month.'.json', $json) !== strlen($json)) abort(500, '無法儲存 AV 標籤檔案。');
            }
            if (! is_file($marker) && file_put_contents($marker, '1') === false) abort(500, '無法完成 AV 標籤轉換。');
            return $result;
        } finally { if ($lock) fclose($lock); }
    }

    private function tagsByPost(array $records): array
    {
        $tags = [];
        foreach ($this->tagStore($records) as $tag => $ids) foreach ($ids as $id) $tags[(string) $id][] = (string) $tag;
        return $tags;
    }

    private function updateTags(callable $update)
    {
        return $this->tagStore($this->records(), $update);
    }

    private function records(): array
    {
        $path = $this->path();
        if (! is_file($path)) return [];
        $file = @fopen($path, 'r');
        if (! $file) abort(500, '無法讀取 AV陪伴史檔案。');
        try {
            if (! flock($file, LOCK_SH)) abort(500, '無法鎖定 AV陪伴史檔案。');
            $contents = stream_get_contents($file);
            $records = json_decode($contents, true);
            if (! is_array($records) || ! array_is_list($records)) abort(500, 'AV陪伴史檔案格式錯誤。');
            return $records;
        } finally { fclose($file); }
    }

    private function updateRecords(callable $update)
    {
        $path = $this->path();
        $directory = dirname($path);
        if (! is_dir($directory) && ! @mkdir($directory, 0775, true) && ! is_dir($directory)) abort(500, '無法建立 AV陪伴史資料夾。');
        $file = @fopen($path, 'c+');
        if (! $file) abort(500, '無法開啟 AV陪伴史檔案。');
        try {
            if (! flock($file, LOCK_EX)) abort(500, '無法鎖定 AV陪伴史檔案。');
            $contents = stream_get_contents($file);
            $records = $contents === '' ? [] : json_decode($contents, true);
            if (! is_array($records) || ! array_is_list($records)) abort(500, 'AV陪伴史檔案格式錯誤。');
            $result = $update($records);
            $json = json_encode($records, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR);
            rewind($file);
            if (! ftruncate($file, 0) || fwrite($file, $json) !== strlen($json) || ! fflush($file)) abort(500, '無法儲存 AV陪伴史。');
            return $result;
        } finally { fclose($file); }
    }

    private function matches(array $record, string $query, string $searchType, string $tagLogic = 'or'): bool
    {
        if ($query === '') return false;
        if ($searchType !== 'tag') return mb_stripos(implode("\n", [$record['title'] ?? '', $record['content'] ?? '', $record['note'] ?? '']), $query) !== false;
        $terms = array_values(array_filter(array_map('trim', preg_split('/[,，]+/u', $query)), fn ($term) => $term !== ''));
        if (! $terms) return false;
        $matches = array_map(function ($term) use ($record) {
            foreach ($record['tags'] ?? [] as $tag) if (mb_stripos($tag, $term) !== false) return true;
            return false;
        }, $terms);
        return $tagLogic === 'and' ? ! in_array(false, $matches, true) : in_array(true, $matches, true);
    }

    public function calendar(Request $request)
    {
        $records = $this->records();
        $recordTags = $this->tagsByPost($records);
        $month = (string) $request->query('month', now()->format('Y-m'));
        if (! preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $month) || substr($month, 0, 4) === '0000') $month = now()->format('Y-m');
        $date = CarbonImmutable::createFromFormat('!Y-m-d', $month.'-01');
        $query = trim((string) $request->query('q', ''));
        $searchType = $request->query('search_type') === 'tag' ? 'tag' : 'post';
        $tagLogic = $request->query('tag_logic') === 'and' ? 'and' : 'or';
        $source = in_array($request->query('source'), ['fb', 'av'], true) ? $request->query('source') : 'all';
        $showAll = $request->query('show_all') === '1';
        $counts = [$month => 0]; $posts = []; $tags = []; $matchCount = 0;
        foreach ($records as $record) {
            $record['tags'] = $recordTags[(string) $record['id']] ?? [];
            $recordMonth = substr($record['date'] ?? '', 0, 7);
            if (! preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $recordMonth)) continue;
            $counts[$recordMonth] = ($counts[$recordMonth] ?? 0) + 1;
            if ($recordMonth !== $month || $source === 'fb') continue;
            $matched = $this->matches($record, $query, $searchType, $tagLogic);
            if ($matched) $matchCount++;
            if ($query !== '' && ! $showAll && ! $matched) continue;
            $id = (string) $record['id'];
            $tags[$id] = $record['tags'] ?? [];
            $posts[] = ['id' => $id, 'date' => $record['date'], 'title' => $record['title'], 'content' => $record['content'], 'note' => $record['note'], 'text' => implode("\n", array_filter([$record['title'], $record['content'], $record['note']], fn ($value) => $value !== '')), 'media' => [], 'url' => '', 'matches' => $matched];
        }
        $fbRequest = $request->duplicate(array_merge($request->query(), ['month' => $month, 'tag_multi' => '1']));
        $fbData = app(FbPostController::class)->calendarData($fbRequest);
        foreach ($fbData['counts'] as $fbMonth => $count) $counts[$fbMonth] = ($counts[$fbMonth] ?? 0) + $count;
        if ($fbData['month'] === $month && $source !== 'av') {
            foreach ($fbData['posts'] as $post) {
                $post['source'] = 'fb';
                $post['tags'] = $fbData['tags'][$post['id']] ?? [];
                $posts[] = $post;
            }
            $matchCount += $fbData['matchCount'];
        }
        krsort($counts);
        usort($posts, fn ($a, $b) => strcmp($b['date'], $a['date']));
        return view('av-papa-calendar', ['posts' => $posts, 'counts' => $counts, 'month' => $month, 'query' => $query, 'tags' => $tags, 'searchType' => $searchType, 'tagLogic' => $tagLogic, 'source' => $source, 'showAll' => $showAll, 'matchCount' => $matchCount, 'previous' => $date->subMonth()->format('Y-m'), 'next' => $date->addMonth()->format('Y-m')]);
    }

    public function store(Request $request)
    {
        $data = $request->validate(['date' => ['required', 'date_format:Y-m-d'], 'title' => ['required', 'string', 'max:200'], 'content' => ['nullable', 'string', 'max:20000'], 'note' => ['nullable', 'string', 'max:20000']]);
        $this->updateRecords(function (&$records) use ($data) {
            $records[] = ['id' => (string) (int) (microtime(true) * 1000000), 'date' => $data['date'].'T'.now()->format('H:i:s'), 'title' => trim($data['title']), 'content' => $data['content'] ?? '', 'note' => $data['note'] ?? ''];
        });
        return redirect()->route('av-papa.calendar', ['month' => substr($data['date'], 0, 7)])->with('av_status', '已新增 AV陪伴史紀錄。');
    }

    public function saveTags(Request $request)
    {
        $data = $request->validate(['post_id' => ['required', 'string', 'regex:/^[0-9]+$/'], 'tags' => ['present', 'array', 'max:30'], 'tags.*' => ['required', 'string', 'max:50'], 'mode' => ['sometimes', 'in:add,replace']]);
        $tags = array_values(array_unique(array_filter(array_map('trim', $data['tags']), fn ($tag) => $tag !== '')));
        $tags = $this->updateTags(function (&$byTag, $records) use ($data, $tags) {
            if (! collect($records)->contains(fn ($record) => (string) $record['id'] === $data['post_id'])) abort(404);
            if (($data['mode'] ?? 'replace') === 'add') {
                $existing = [];
                foreach ($byTag as $tag => $ids) if (in_array($data['post_id'], array_map('strval', $ids), true)) $existing[] = (string) $tag;
                $tags = array_values(array_unique(array_merge($existing, $tags)));
                if (count($tags) > 30) abort(422, '每篇紀錄最多可有 30 個標籤。');
            }
            foreach ($byTag as $tag => $ids) {
                $byTag[$tag] = array_values(array_filter($ids, fn ($id) => (string) $id !== $data['post_id']));
                if (! $byTag[$tag]) unset($byTag[$tag]);
            }
            foreach ($tags as $tag) $byTag[$tag][] = $data['post_id'];
            return $tags;
        });
        return response()->json(['tags' => $tags]);
    }

    public function update(Request $request, string $id)
    {
        $data = $request->validate(['date' => ['required', 'date_format:Y-m-d'], 'title' => ['required', 'string', 'max:200'], 'content' => ['nullable', 'string', 'max:20000'], 'note' => ['nullable', 'string', 'max:20000']]);
        $this->updateRecords(function (&$records) use ($id, $data) {
            foreach ($records as &$record) {
                if ((string) $record['id'] !== $id) continue;
                $record['date'] = $data['date'].'T'.(substr($record['date'], 11, 8) ?: '00:00:00');
                $record['title'] = trim($data['title']);
                $record['content'] = $data['content'] ?? '';
                $record['note'] = $data['note'] ?? '';
                return;
            }
            abort(404);
        });
        $this->updateTags(function (&$byTag) {});
        return redirect()->route('av-papa.calendar', ['month' => substr($data['date'], 0, 7)])->with('av_status', '已修改 AV陪伴史紀錄。');
    }

    public function destroy(Request $request, string $id)
    {
        $month = $request->validate(['month' => ['required', 'date_format:Y-m']])['month'];
        $this->updateTags(function (&$byTag, $records) use ($id) {
            if (! collect($records)->contains(fn ($record) => (string) $record['id'] === $id)) abort(404);
        });
        $this->updateRecords(function (&$records) use ($id) {
            foreach ($records as $index => $record) {
                if ((string) $record['id'] !== $id) continue;
                array_splice($records, $index, 1);
                return;
            }
            abort(404);
        });
        $this->updateTags(function (&$byTag) use ($id) {
            foreach ($byTag as $tag => $ids) {
                $byTag[$tag] = array_values(array_filter($ids, fn ($item) => (string) $item !== $id));
                if (! $byTag[$tag]) unset($byTag[$tag]);
            }
        });
        return redirect()->route('av-papa.calendar', ['month' => $month])->with('av_status', '已刪除 AV陪伴史紀錄。');
    }

    public function bulkTags(Request $request)
    {
        $data = $request->validate(['month' => ['required', 'regex:/^\d{4}-(0[1-9]|1[0-2])$/'], 'tags' => ['required', 'array', 'min:1', 'max:30'], 'tags.*' => ['required', 'string', 'max:50'], 'operation' => ['required', 'in:add,remove'], 'day' => ['sometimes', 'date_format:Y-m-d'], 'ids' => ['required_with:day', 'array', 'max:1000'], 'ids.*' => ['required', 'string', 'regex:/^[0-9]+$/']]);
        if (isset($data['day']) && substr($data['day'], 0, 7) !== $data['month']) abort(422, '日期與月份不符。');
        $tags = array_values(array_unique(array_filter(array_map('trim', $data['tags']), fn ($tag) => $tag !== '')));
        if (! $tags) return response()->json(['message' => '請輸入標籤。'], 422);
        $query = trim((string) $request->query('q', ''));
        $searchType = $request->query('search_type') === 'tag' ? 'tag' : 'post';
        $tagLogic = $request->query('tag_logic') === 'and' ? 'and' : 'or';
        $showAll = $request->query('show_all') === '1';
        $count = $this->updateTags(function (&$byTag, $records) use ($data, $tags, $query, $searchType, $tagLogic, $showAll) {
            $recordTags = [];
            foreach ($byTag as $tag => $ids) foreach ($ids as $id) $recordTags[(string) $id][] = (string) $tag;
            $count = 0;
            foreach ($records as $record) {
                $id = (string) $record['id'];
                $record['tags'] = $recordTags[$id] ?? [];
                if (isset($data['day']) && (substr($record['date'] ?? '', 0, 10) !== $data['day'] || ! in_array($id, $data['ids'], true))) continue;
                if (substr($record['date'] ?? '', 0, 7) !== $data['month'] || ($query !== '' && ! $showAll && ! $this->matches($record, $query, $searchType, $tagLogic))) continue;
                $changed = false;
                foreach ($tags as $tag) {
                    $ids = $byTag[$tag] ?? [];
                    $present = in_array($id, array_map('strval', $ids), true);
                    if ($data['operation'] === 'add' && ! $present) { $byTag[$tag][] = $id; $changed = true; }
                    if ($data['operation'] === 'remove' && $present) {
                        $byTag[$tag] = array_values(array_filter($ids, fn ($item) => (string) $item !== $id));
                        if (! $byTag[$tag]) unset($byTag[$tag]);
                        $changed = true;
                    }
                }
                if ($changed) $count++;
            }
            return $count;
        });
        return response()->json(['count' => $count]);
    }
}
