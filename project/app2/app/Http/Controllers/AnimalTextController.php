<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class AnimalTextController extends Controller
{
    private function path(bool $effects = false, string $profile = 'default'): string
    {
        if (!$effects) return public_path('app2/file/animal_text/animal_text.josn');
        $name = $profile === 'default' ? 'splashed_text.josn' : 'splashed_text_'.$profile.'.josn';
        return public_path('app2/file/animal_text/'.$name);
    }

    private function profile(Request $request): string
    {
        $profile = $request->query('profile', 'default');
        abort_unless(is_string($profile) && preg_match('/\A[a-zA-Z0-9_-]{1,48}\z/', $profile), 400, 'Invalid profile');
        return $profile;
    }

    public function index()
    {
        return $this->show(false, 'default');
    }

    public function textIndex(Request $request)
    {
        return $this->show(true, $this->profile($request));
    }

    private function show(bool $effects, string $profile)
    {
        $path = $this->path($effects, $profile);
        $settings = is_file($path) ? json_decode(file_get_contents($path), true) : null;
        $profiles = ['default'];
        if ($effects) {
            foreach (glob(public_path('app2/file/animal_text/splashed_text_*.josn')) ?: [] as $file) {
                $name = substr(basename($file), strlen('splashed_text_'), -strlen('.josn'));
                if (preg_match('/\A[a-zA-Z0-9_-]{1,48}\z/', $name) && $name !== 'default') $profiles[] = $name;
            }
            sort($profiles, SORT_NATURAL | SORT_FLAG_CASE);
        }

        return view('background-splashed-ink', [
            'savedText' => is_array($settings) && is_string($settings['text'] ?? null) ? $settings['text'] : '',
            'effectsMode' => $effects,
            'profile' => $profile,
            'profiles' => $profiles,
            'savedEffect' => is_array($settings) && is_int($settings['effect'] ?? null) && $settings['effect'] >= 0 && $settings['effect'] < 15 ? $settings['effect'] : 0,
            'savedFontSize' => is_array($settings) && is_int($settings['fontSize'] ?? null) && $settings['fontSize'] >= 24 && $settings['fontSize'] <= 180 ? $settings['fontSize'] : 76,
            'savedTextStyle' => is_array($settings) && is_int($settings['textStyle'] ?? null) && $settings['textStyle'] >= 0 && $settings['textStyle'] < 15 ? $settings['textStyle'] : 0,
            'savedFont' => is_array($settings) && is_int($settings['font'] ?? null) && $settings['font'] >= 0 && $settings['font'] < 15 ? $settings['font'] : 0,
        ]);
    }

    public function save(Request $request)
    {
        return $this->persist($request, false);
    }

    public function saveText(Request $request)
    {
        return $this->persist($request, true);
    }

    private function persist(Request $request, bool $effects)
    {
        $rules = ['text' => ['required', 'string', 'max:20000']];
        if ($effects) {
            $rules['effect'] = ['required', 'integer', 'between:0,14'];
            $rules['fontSize'] = ['required', 'integer', 'between:24,180'];
            $rules['textStyle'] = ['required', 'integer', 'between:0,14'];
            $rules['font'] = ['required', 'integer', 'between:0,14'];
        }
        $data = $request->validate($rules);
        $path = $this->path($effects, $effects ? $this->profile($request) : 'default');
        File::ensureDirectoryExists(dirname($path));
        File::replace($path, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR));

        return response()->json(['ok' => true]);
    }
}
