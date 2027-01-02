<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Validation\ValidationException;

class MenuBaseController extends Controller
{
    private function path(): string
    {
        return public_path('app2/file/menu/base/menu.json');
    }

    private function settings(): ?array
    {
        $path = $this->path();
        return is_file($path) ? json_decode(file_get_contents($path), true) : null;
    }

    public function index()
    {
        return view('memu-base', ['savedSettings' => $this->settings()]);
    }

    public function setting()
    {
        return view('memu-base', ['setting' => true, 'savedSettings' => $this->settings()]);
    }

    public function save(Request $request)
    {
        $data = $request->validate([
            'height' => ['required', 'integer', 'between:100,2160'],
            'gap' => ['required', 'integer', 'between:0,100'],
            'style' => ['required', 'integer', 'between:0,14'],
            'shape' => ['required', 'integer', 'between:0,14'],
            'animation' => ['required', 'integer', 'between:0,14'],
            'tree' => ['present', 'array'],
        ]);
        $validateItems = function ($items, int $depth = 0) use (&$validateItems): bool {
            if (!is_array($items) || !array_is_list($items) || $depth > 30) return false;
            foreach ($items as $item) {
                if (!is_array($item) || !isset($item['label']) || !is_string($item['label']) || trim($item['label']) === '') return false;
                if (isset($item['url']) && (!is_string($item['url']) || !preg_match('~^(?:/[^/]|/$|\#|https?://)~i', $item['url']))) return false;
                if (array_key_exists('children', $item) && !$validateItems($item['children'], $depth + 1)) return false;
            }
            return true;
        };
        if (!$validateItems($data['tree'])) throw ValidationException::withMessages(['tree' => '選單資料格式不正確。']);
        File::ensureDirectoryExists(dirname($this->path()));
        File::replace($this->path(), json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR));
        return response()->json(['ok' => true]);
    }
}
