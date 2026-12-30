<!doctype html>
<html lang="zh-Hant">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
    <title>播放 | hahaha笑話集</title>
    @include('hahaha-web-fonts')
    <style>
        *{box-sizing:border-box}body{margin:0;background:#11141b;color:#f2f4f9;font-family:system-ui,-apple-system,"Microsoft JhengHei",sans-serif}.stage{min-height:100vh;min-height:100dvh;display:grid;place-items:center;padding:30px 24px 125px;perspective:1600px;background:radial-gradient(ellipse at 50% 10%,#323946,#151820 55%,#0c0d10)}.book{width:min(900px,100%)}.title{color:#bfc9dc;font-size:14px;letter-spacing:.08em;margin:0 0 14px;overflow-wrap:anywhere}.page{min-height:min(62vh,600px);max-height:70vh;overflow:auto;white-space:pre-wrap;overflow-wrap:anywhere;background:#f8f1df;color:#342d29;border-radius:4px 14px 14px 4px;box-shadow:inset 12px 0 20px #77694b29,0 22px 60px #0009;padding:clamp(26px,6vw,70px);font-size:clamp(18px,2.5vw,28px);line-height:1.9;transform-origin:left center}.page.next{animation:next .48s ease}.page.prev{animation:prev .48s ease}@keyframes next{from{transform:rotateY(-65deg);opacity:.45}to{transform:rotateY(0);opacity:1}}@keyframes prev{from{transform:rotateY(65deg);opacity:.45}to{transform:rotateY(0);opacity:1}}.bottom-zone{position:fixed;z-index:2;bottom:0;left:0;right:0;height:130px;display:flex;align-items:end;justify-content:center}.controls{width:100%;padding:16px 20px 22px;background:linear-gradient(transparent,#121722 28%);display:flex;flex-wrap:wrap;align-items:center;justify-content:center;gap:10px;opacity:0;visibility:hidden;transform:translateY(12px);transition:opacity .2s,transform .2s,visibility .2s}.bottom-zone:hover .controls,.bottom-zone:focus-within .controls,.bottom-zone.open .controls{opacity:1;visibility:visible;transform:none}button,select,.back{padding:10px 13px;border:1px solid #727f95;border-radius:8px;background:#303a4a;color:#fff;font:inherit;text-decoration:none}button{cursor:pointer}button:disabled{opacity:.4;cursor:default}select{max-width:220px}.count{min-width:64px;text-align:center}.hint{color:#c4cddd;font-size:12px}.empty{text-align:center;color:#c4cddd}.empty a{color:#c1ceef}.controls :focus-visible,.empty a:focus-visible{outline:2px solid white;outline-offset:3px}@media(max-width:600px){.stage{padding:20px 15px 145px}.page{min-height:55vh}.bottom-zone{height:160px}.controls{gap:7px;padding:20px 10px 12px}.hint{width:100%;text-align:center}}@media(prefers-reduced-motion:reduce){.page.next,.page.prev{animation:none}.controls{transition:none}}
        .page{display:grid;align-content:safe center;justify-items:center;text-align:left;background:linear-gradient(145deg,#343a43,#1a1e24);color:#fff;box-shadow:inset 0 1px #ffffff1a,0 22px 60px #0009}.page a{color:#bdceff}
        .page-text{width:fit-content;max-width:100%;min-width:0}.page-text img,.page-text video,.page-text iframe{display:block;max-width:100%;height:auto}.page-text iframe{width:min(560px,80vw);aspect-ratio:16/9}
        :fullscreen .stage{width:100vw;height:100vh;height:100dvh;min-height:0;display:block;padding:0;background:#1a1e24}
        :fullscreen .book{width:100%;height:100%;position:relative}
        :fullscreen .page{width:100%;height:100%;min-height:0;max-height:none;border-radius:0;box-shadow:none;padding:70px clamp(26px,6vw,90px) 120px}
    </style>
@include('hahaha-layout-style')
</head>
<body>
<main class="stage">
    @if(count($volumes))
        <div class="book"><div class="page" id="page" aria-live="polite"><div class="page-text" id="page-text"></div></div></div>
    @else
        <div class="empty"><h1>還沒有笑話集</h1><p>先新增一卷，再來播放吧。</p><a href="{{ route('hahaha-set.index') }}">返回笑話集</a></div>
    @endif
</main>
<div class="bottom-zone" id="bottom-zone">
    <nav class="controls" aria-label="播放控制">
        <a class="back" href="{{ route('hahaha-set.index') }}">返回</a>
        @if(count($volumes))
            <label for="volume" class="hint">選擇卷</label><select id="volume" aria-label="選擇卷">@foreach($volumes as $volume)<option value="{{ $volume['id'] }}" @selected($selected === $volume['id'])>{{ $volume['title'] }}</option>@endforeach</select>
            <button id="prev" type="button">← 上一頁</button><span class="count" id="count" aria-live="polite"></span><button id="next" type="button">下一頁 →</button>
        @endif
        <button id="fullscreen" type="button">全螢幕</button><span class="hint">← → 翻頁 · F12 全螢幕</span>
    </nav>
</div>
@include('hahaha-animations')
@include('hahaha-list-utils')
<script>
const volumes = {{ Illuminate\Support\Js::from($volumes) }};
const zone = document.getElementById('bottom-zone');
const fullscreen = document.getElementById('fullscreen');
document.addEventListener('keydown', event => { if (event.key === 'Tab') zone.classList.add('open'); });
zone.addEventListener('focusout', event => { if (!zone.contains(event.relatedTarget)) zone.classList.remove('open'); });
async function toggleFullscreen() {
    try { if (document.fullscreenElement) await document.exitFullscreen(); else await document.documentElement.requestFullscreen(); }
    catch (error) { fullscreen.textContent = '無法切換全螢幕'; }
}
fullscreen.addEventListener('click', toggleFullscreen);
document.addEventListener('fullscreenchange', () => { fullscreen.textContent = document.fullscreenElement ? '離開全螢幕' : '全螢幕'; });
zone.addEventListener('touchstart', () => zone.classList.add('open'), {passive:true});
document.addEventListener('touchstart', event => { if (!zone.contains(event.target)) zone.classList.remove('open'); }, {passive:true});
let current = 0;
if (volumes.length) {
    const select = document.getElementById('volume'), page = document.getElementById('page'), pageText = document.getElementById('page-text'), prev = document.getElementById('prev'), next = document.getElementById('next');
    function active() { return volumes.find(volume => volume.id === select.value); }
    function savedPage(volume) {
        try {
            const value = localStorage.getItem(`hahaha-set-page:${volume.id}`);
            const index = Number(value);
            return value !== null && Number.isInteger(index) && index >= 0 ? Math.min(index, volume.pages.length - 1) : 0;
        } catch (error) { return 0; }
    }
    function render(direction) {
        const volume = active();
        pageText.innerHTML = volume.pages[current] || '這一頁還沒有內容。';
        updateHahahaListMarkers(pageText);
        page.scrollTop = 0;
        document.getElementById('count').textContent = `${current + 1} / ${volume.pages.length}`;
        prev.disabled = current === 0; next.disabled = current === volume.pages.length - 1;
        try { localStorage.setItem(`hahaha-set-page:${volume.id}`, String(current)); } catch (error) { /* Playback still works without storage. */ }
        if (direction) animateHahahaPage(page, volume.page_animations?.[current] || volume.default_animation || 'flip', direction);
    }
    function turn(delta) { const target = current + delta; if (target < 0 || target >= active().pages.length) return; current = target; render(delta > 0 ? 'next' : 'prev'); }
    prev.addEventListener('click', () => turn(-1)); next.addEventListener('click', () => turn(1));
    select.addEventListener('change', () => { current = savedPage(active()); render(); });
    document.addEventListener('keydown', event => {
        if (event.key === 'F12') { event.preventDefault(); toggleFullscreen(); return; }
        if (event.target.closest('select, input, textarea, [contenteditable="true"]')) return;
        if (event.key === 'ArrowLeft' || event.key === 'ArrowRight') { event.preventDefault(); turn(event.key === 'ArrowLeft' ? -1 : 1); }
    });
    current = savedPage(active());
    render();
} else {
    document.addEventListener('keydown', event => { if (event.key === 'F12') { event.preventDefault(); toggleFullscreen(); } });
}
</script>
</body>
</html>
