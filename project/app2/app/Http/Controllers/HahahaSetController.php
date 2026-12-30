<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use App\Support\HahahaHtml;

class HahahaSetController extends Controller
{
    private function directory(): string
    {
        return config('hahaha-set.directory', base_path('../../public/app2/file/hahaha_set'));
    }

    private function path(string $id): string
    {
        abort_unless(Str::isUuid($id), 404);
        return $this->directory().'/'.$id.'.json';
    }

    private function readFile($file, string $id): array
    {
        $volume = json_decode(stream_get_contents($file), true);
        if (! is_array($volume) || ($volume['id'] ?? null) !== $id || ! is_string($volume['title'] ?? null) || ! is_array($volume['pages'] ?? null) || ! array_is_list($volume['pages']) || count($volume['pages']) < 1 || count(array_filter($volume['pages'], 'is_string')) !== count($volume['pages'])) abort(500, '笑話集資料格式錯誤。');
        $html = ($volume['content_format'] ?? '') === 'html';
        $volume['pages'] = array_map(fn ($page) => $html ? HahahaHtml::sanitize($page) : str_replace("\n", '<br>', htmlspecialchars(str_replace(["\r\n", "\r"], "\n", $page), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')), $volume['pages']);
        return $volume;
    }

    private function read(string $id): array
    {
        $path = $this->path($id);
        $file = @fopen($path, 'r');
        if (! $file) { if (! is_file($path)) abort(404); abort(500, '無法開啟笑話集。'); }
        try {
            if (! flock($file, LOCK_SH)) abort(500, '無法鎖定笑話集。');
            return $this->readFile($file, $id);
        } finally { fclose($file); }
    }

    private function save(array $volume, bool $create = false): void
    {
        $directory = $this->directory();
        if (! is_dir($directory) && ! @mkdir($directory, 0775, true) && ! is_dir($directory)) abort(500, '無法建立笑話集資料夾。');
        $path = $this->path($volume['id']);
        $file = @fopen($path, $create ? 'x+' : 'r+');
        if (! $file) { if (! $create && ! is_file($path)) abort(404); abort(500, '無法開啟笑話集。'); }
        try {
            if (! flock($file, LOCK_EX)) abort(500, '無法鎖定笑話集。');
            if (! $create) $this->readFile($file, $volume['id']);
            $json = json_encode($volume, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR);
            rewind($file);
            if (! ftruncate($file, 0) || fwrite($file, $json) !== strlen($json) || ! fflush($file)) abort(500, '無法儲存笑話集。');
        } finally { fclose($file); }
    }

    private function volumes(): array
    {
        $volumes = [];
        foreach (glob($this->directory().'/*.json') ?: [] as $path) {
            $id = pathinfo($path, PATHINFO_FILENAME);
            if (! Str::isUuid($id)) continue;
            $volumes[] = $this->read($id);
        }
        return $volumes;
    }

    public function index()
    {
        return view('hahaha-set', ['volumes' => $this->volumes()]);
    }

    public function play(Request $request)
    {
        $volumes = $this->volumes();
        $selected = $request->query('volume');
        if ($selected !== null && (! is_string($selected) || ! collect($volumes)->contains('id', $selected))) abort(404);
        return view('hahaha-play', compact('volumes', 'selected'));
    }

    public function store(Request $request)
    {
        $data = $request->validate(['title' => ['required', 'string', 'max:150']]);
        $id = (string) Str::uuid();
        $this->save(['id' => $id, 'title' => $data['title'], 'description' => '', 'updated_at' => now()->toIso8601String(), 'pages' => ['']], true);
        return redirect()->route('hahaha-set.show', $id)->with('status', '已新增卷，可開始編輯頁面。');
    }

    public function show(string $id)
    {
        $volume = $this->read($id);
        $animations = config('hahaha-animations');
        return view('hahaha-volume', compact('volume', 'animations'));
    }

    public function update(Request $request, string $id)
    {
        $choices = array_keys(config('hahaha-animations'));
        $data = $request->validate(['title' => ['required', 'string', 'max:150'], 'description' => ['nullable', 'string', 'max:2000'], 'pages' => ['required', 'array', 'min:1', 'max:100'], 'pages.*' => ['nullable', 'string', 'max:100000'], 'default_animation' => ['nullable', Rule::in($choices)], 'page_animations' => ['nullable', 'array', 'max:100'], 'page_animations.*' => ['nullable', Rule::in($choices)]]);
        $pages = array_map(fn ($page) => HahahaHtml::sanitize($page ?? ''), array_values($data['pages']));
        $overrides = array_values($data['page_animations'] ?? []);
        $overrides = array_map(fn ($index) => $overrides[$index] ?? null, array_keys($pages));
        $this->save(['id' => $id, 'title' => $data['title'], 'description' => $data['description'] ?? '', 'updated_at' => now()->toIso8601String(), 'pages' => $pages, 'content_format' => 'html', 'default_animation' => $data['default_animation'] ?? 'flip', 'page_animations' => $overrides]);
        return redirect()->route('hahaha-set.show', $id)->with('status', '已儲存這一卷。');
    }

    public function destroy(string $id)
    {
        $path = $this->path($id);
        $this->read($id);
        if (! @unlink($path)) abort(500, '無法刪除笑話集。');
        return redirect()->route('hahaha-set.index')->with('status', '已刪除笑話集。');
    }
}
