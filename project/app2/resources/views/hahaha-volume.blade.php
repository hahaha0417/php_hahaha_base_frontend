<!doctype html>
<html lang="zh-Hant"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>{{ $volume['title'] }} | hahaha笑話集</title>@include('hahaha-web-fonts')
<style>
nav.page-nav{height:476px;max-height:none}nav.page-nav button{height:40px;line-height:22px}@media(max-width:600px){nav.page-nav button{font-size:13px}}
.reader .page{width:100%;aspect-ratio:16/9;height:auto;min-height:0;max-height:none;overflow:auto}
.editor-toolbar .font-size-label,.editor-toolbar .font-family-label,.editor-toolbar .list-style-label{display:inline-flex;align-items:center;gap:6px;margin:0;font-size:14px}.editor-toolbar .font-size-select,.editor-toolbar .font-family-select,.editor-toolbar .list-style-select{padding:6px}
*{box-sizing:border-box}body{margin:0;min-height:100vh;background:radial-gradient(ellipse at 50% -20%,#313947,#15181e 40%,#0c0d10 80%) fixed;color:#f2f4f9;font-family:system-ui,-apple-system,"Microsoft JhengHei",sans-serif}header{padding:20px 28px;border-bottom:1px solid #363b46;background:#20242c}header a{color:#c1ceef}main{max-width:900px;margin:auto;padding:40px 24px 70px}h1{overflow-wrap:anywhere}.status{color:#b8e6cc}.reader{perspective:1600px;max-width:680px;margin:30px auto 0}.page{min-height:340px;padding:42px;background:#f8f1df;color:#342d29;border-radius:4px 14px 14px 4px;box-shadow:inset 10px 0 16px #77694b22,0 15px 35px #0006;transform-origin:left center;white-space:pre-wrap;overflow-wrap:anywhere;line-height:1.9}.page.turn-next{animation:next .48s ease}.page.turn-prev{animation:prev .48s ease}@keyframes next{0%{transform:rotateY(-65deg);opacity:.45}100%{transform:rotateY(0);opacity:1}}@keyframes prev{0%{transform:rotateY(65deg);opacity:.45}100%{transform:rotateY(0);opacity:1}}.controls{display:flex;align-items:center;justify-content:center;gap:20px;margin:18px}button{padding:10px 15px;border:0;border-radius:8px;background:#aebfe8;color:#141d30;font:inherit;font-weight:700;cursor:pointer}button:disabled{opacity:.4;cursor:default}.edit{margin-top:40px;border:1px solid #424a58;border-radius:14px;padding:24px;background:#20252e}summary{cursor:pointer;font-size:20px;font-weight:700}label{display:block;margin:20px 0 8px;font-weight:700}input,textarea{width:100%;padding:12px;border:1px solid #626d7d;border-radius:8px;background:#10141a;color:white;font:inherit}textarea{min-height:150px;resize:vertical}.page-editor{margin-top:22px}.page-editor label{display:inline-block;margin:0 12px 8px 0}.remove,.secondary{background:#535c6d;color:white}.remove{padding:6px 10px}.actions{display:flex;flex-wrap:wrap;gap:10px;margin-top:20px}.error{color:#ffb4aa}a:focus-visible,button:focus-visible,input:focus-visible,textarea:focus-visible,summary:focus-visible{outline:2px solid #fff;outline-offset:3px}@media(max-width:600px){main{padding:30px 18px}.page{min-height:280px;padding:28px}}@media(prefers-reduced-motion:reduce){.page.turn-next,.page.turn-prev{animation:none}}
header{padding:20px 24px;background:linear-gradient(180deg,#292d35,#171a20);box-shadow:0 5px 22px #0006}.brand{display:inline-flex;align-items:center;gap:12px;color:#f2f4f9;text-decoration:none;font-weight:750}.logo{width:36px;height:36px;display:grid;place-items:center;border-radius:11px;background:linear-gradient(145deg,#86aaff,#355bd0);color:#fff;box-shadow:inset 0 1px 1px #ffffff80,0 4px 14px #315bd466;font-size:22px}.volume-description{white-space:pre-wrap;overflow-wrap:anywhere;color:#c5cdd9}.updated-at{color:#aeb7c6;font-size:14px}.description-input{min-height:90px}select{max-width:100%;padding:10px;border:1px solid #626d7d;border-radius:8px;background:#10141a;color:white;font:inherit}.animation-controls{display:flex;align-items:center;flex-wrap:wrap;gap:10px;margin-top:10px}.animation-controls label{margin:0}.animation-controls button{padding:8px 12px;background:#535c6d;color:white}.animation-help{color:#b8c2d1;font-size:14px}select:focus-visible{outline:2px solid #fff;outline-offset:3px}@media(max-width:700px){header{padding:15px 18px}}
.page{background:linear-gradient(145deg,#343a43,#1a1e24);color:#fff;box-shadow:inset 0 1px #ffffff1a,0 15px 35px #0006}.page a{color:#bdceff}.editor-toolbar{display:flex;flex-wrap:wrap;gap:6px;margin:8px 0}.editor-toolbar button,.media-size-controls button{padding:7px 10px;background:#535c6d;color:white;font-size:14px}.media-size-controls{display:flex;align-items:center;gap:10px;flex-wrap:wrap;margin:10px 0}.media-size-controls label{margin:0;font-size:14px}.media-size-controls .media-width{width:70px;padding:8px}.media-size-controls select{max-width:200px}.rich-editor{min-height:150px;padding:12px;border:1px solid #626d7d;border-radius:8px;background:#10141a;color:white;white-space:pre-wrap;overflow-wrap:anywhere}.rich-editor:focus-visible{outline:2px solid #fff;outline-offset:3px}.rich-editor img,.rich-editor video,.rich-editor iframe,.page img,.page video,.page iframe{max-width:100%;height:auto}.rich-editor iframe,.page iframe{width:min(100%,560px);aspect-ratio:16/9}.editor-tip{color:#b8c2d1;font-size:13px}
</style>@include('hahaha-layout-style')<style>.rich-editor{min-height:0;padding:0;border:0;background:none}.rich-editor [data-region]{min-height:150px;padding:12px;border:1px solid #626d7d;border-radius:8px;background:#10141a;overflow-wrap:anywhere}.rich-editor [data-region]:focus-visible{outline:2px solid #fff;outline-offset:3px}.rich-editor video,.rich-editor iframe{pointer-events:none}.layout-controls{display:flex;align-items:center;gap:10px;margin:10px 0}.layout-controls label{margin:0}.resize-outline{position:fixed;z-index:1000;pointer-events:none;border:2px solid #9fbaff;box-shadow:0 0 0 1px #17223b}.resize-outline[hidden]{display:none}.resize-value{position:absolute;right:0;bottom:0;padding:3px 7px;border-radius:5px;background:#26395e;color:#fff;font-size:13px;font-weight:700}.resize-handle{position:absolute;right:-10px;bottom:-10px;width:20px;height:20px;padding:0;border:2px solid #fff;border-radius:5px;background:#5278d9;cursor:nwse-resize;pointer-events:auto;touch-action:none}.resize-handle:focus-visible{outline:2px solid #fff;outline-offset:3px}.editor-mode{display:flex;align-items:center;gap:8px;flex-wrap:wrap;margin-top:24px}.editor-mode button,.page-nav button{background:#535c6d;color:#fff;padding:8px 12px}.editor-mode button[aria-pressed="true"],.page-nav button[aria-current="page"]{background:#aebfe8;color:#141d30}.page-editor-layout.sidebar-mode{display:grid;grid-template-columns:110px minmax(0,1fr);gap:16px;align-items:start}.page-nav{display:flex;flex-direction:column;gap:8px;min-width:0;max-height:65vh;overflow-y:auto;overflow-x:hidden;scrollbar-width:thin;scrollbar-color:#7f8ba2 #20252e;scrollbar-gutter:stable;padding:2px 5px 2px 2px;margin-top:22px}.page-nav[hidden]{display:none}.page-nav button{width:100%;min-width:0;flex-shrink:0;text-align:left;white-space:nowrap}.page-editor[hidden]{display:none}@media(max-width:600px){.page-editor-layout.sidebar-mode{grid-template-columns:78px minmax(0,1fr);gap:10px}.page-nav button{padding:8px 6px;text-align:center}}</style></head><body><header><a class="brand" href="{{ route('hahaha-set.index') }}"><span class="logo" aria-hidden="true">H</span><span>hahaha笑話集</span></a></header><main>
<h1>{{ $volume['title'] }}</h1><p class="volume-description">{{ ($volume['description'] ?? '') ?: '尚無描述。' }}</p><p class="updated-at">更新日期：{{ isset($volume['updated_at']) ? \Illuminate\Support\Carbon::parse($volume['updated_at'])->format('Y-m-d H:i') : '尚無紀錄' }}</p><a href="{{ route('hahaha-set.play', ['volume' => $volume['id']]) }}" style="display:inline-block;padding:10px 15px;border-radius:8px;background:#aebfe8;color:#141d30;font-weight:700;text-decoration:none">播放</a>@if(session('status'))<p class="status" role="status">{{ session('status') }}</p>@endif
<div class="reader" aria-label="笑話集閱讀器"><div id="page" class="page" aria-live="polite"></div><div class="controls"><button id="prev" type="button">← 上一頁</button><span id="page-number"></span><button id="next" type="button">下一頁 →</button></div></div>
<details class="edit" @if(request()->query('edit') === '1' || $errors->any() || session('status') === '已新增卷，可開始編輯頁面。') open @endif><summary>展開</summary>
@if($errors->any())<p class="error" role="alert">請檢查輸入內容，每卷最多 100 頁，每頁 HTML 最多 100000 字元。</p>@endif
<form method="post" action="{{ route('hahaha-set.update', $volume['id']) }}">@csrf @method('PUT')<label for="title">卷名</label><input id="title" name="title" value="{{ old('title', $volume['title']) }}" maxlength="150" required><label for="description">描述</label><textarea class="description-input" id="description" name="description" maxlength="2000">{{ old('description', $volume['description'] ?? '') }}</textarea>
<div class="animation-controls"><label for="default-animation">預設換頁動畫</label><select id="default-animation" name="default_animation">@foreach($animations as $key => $name)<option value="{{ $key }}" @selected(old('default_animation', $volume['default_animation'] ?? 'flip') === $key)>{{ $name }}</option>@endforeach</select><button id="preview-default" type="button">預覽動畫</button></div><p class="animation-help">每頁可沿用預設動畫，或個別選擇；換到該頁時套用。</p>
<div class="editor-mode" role="group" aria-label="編輯方式"><span>編輯方式</span><button type="button" id="mode-all" aria-pressed="true">展開全部頁面</button><button type="button" id="mode-sidebar" aria-pressed="false">左側頁碼切換</button></div>
<div id="page-editor-layout" class="page-editor-layout"><nav id="page-nav" class="page-nav" aria-label="編輯頁碼" hidden></nav><div id="edit-pages">
@foreach(old('pages', $volume['pages']) as $page)<div class="page-editor"><label>第 {{ $loop->iteration }} 頁</label><button class="remove" type="button">移除</button><div class="layout-controls"><label>畫面配置</label><select class="layout-select" aria-label="第 {{ $loop->iteration }} 頁畫面配置"><option value="full">全部畫面</option><option value="halves">左右畫面</option><option value="thirds">三等份畫面</option><option value="rows">上下畫面</option><option value="quarters">四格畫面</option></select></div>@include('hahaha-editor-toolbar')<div class="rich-editor"></div><textarea name="pages[]" hidden>{{ \App\Support\HahahaHtml::sanitize($page ?? '') }}</textarea><p class="editor-tip">選取圖片或影片後，可拖曳右下角調整大小。各區塊可分別編輯；減少區塊時，內容會合併到最後一格。選取文字後可調整大小（12–96 px）。圖片及影片僅支援線上網址。</p><div class="animation-controls"><label>換頁動畫</label><select name="page_animations[]" aria-label="第 {{ $loop->iteration }} 頁換頁動畫"><option value="">沿用預設</option>@foreach($animations as $key => $name)<option value="{{ $key }}" @selected(old('page_animations.'.$loop->parent->index, $volume['page_animations'][$loop->parent->index] ?? null) === $key)>{{ $name }}</option>@endforeach</select><button class="preview-page" type="button">預覽此頁</button></div></div>@endforeach
</div></div><div class="actions"><button class="secondary" id="add-page" type="button">＋ 新增一頁</button><button type="submit">儲存</button></div></form></details></main>
<div class="resize-outline" id="resize-outline" hidden><span class="resize-value" id="resize-value" aria-live="polite"></span><button type="button" class="resize-handle" id="resize-handle" aria-label="調整媒體大小，可用左右方向鍵調整" title="拖曳調整大小"></button></div>
@include('hahaha-animations')
@include('hahaha-list-utils')
<script>
const pages = {{ Illuminate\Support\Js::from($volume['pages']) }};
let current = 0;
const page = document.getElementById('page'), prev = document.getElementById('prev'), next = document.getElementById('next');
function render(direction) {
    page.innerHTML = pages[current] || '這一頁還沒有內容。';
    updateHahahaListMarkers(page);
    document.getElementById('page-number').textContent = `${current + 1} / ${pages.length}`;
    prev.disabled = current === 0; next.disabled = current === pages.length - 1;
    if (direction) animateHahahaPage(page, ({{ Illuminate\Support\Js::from($volume['page_animations'] ?? []) }}[current] || {{ Illuminate\Support\Js::from($volume['default_animation'] ?? 'flip') }}), direction);
}
prev.addEventListener('click', () => { if (current > 0) { current--; render('prev'); } });
next.addEventListener('click', () => { if (current < pages.length - 1) { current++; render('next'); } });
render();
const editors = document.getElementById('edit-pages'), add = document.getElementById('add-page');
const pageNav = document.getElementById('page-nav'), editorLayout = document.getElementById('page-editor-layout');
const modeAll = document.getElementById('mode-all'), modeSidebar = document.getElementById('mode-sidebar');
let editorMode = 'all', activeEditorIndex = 0;
try { const savedMode = localStorage.getItem('hahaha-set-editor-mode'); if (['all', 'sidebar'].includes(savedMode)) editorMode = savedMode; } catch (error) { /* Use the default mode if storage is unavailable. */ }
const layoutCounts = {full:1, halves:2, thirds:3, rows:2, quarters:4};
const activeRegions = new WeakMap();
const selectedTextRanges = new WeakMap();
const lastEditorRanges = new WeakMap();
const fontOptions = {{ Illuminate\Support\Js::from(config('hahaha-fonts')) }};
document.addEventListener('selectionchange', () => {
    const selection = window.getSelection();
    if (!selection.rangeCount) return;
    const anchor = selection.anchorNode?.nodeType === Node.ELEMENT_NODE ? selection.anchorNode : selection.anchorNode?.parentElement;
    const region = anchor?.closest('.rich-editor [data-region]');
    if (!region || !region.contains(selection.focusNode)) return;
    const item = region.closest('.page-editor');
    activeRegions.set(item, region);
    lastEditorRanges.set(item, selection.getRangeAt(0).cloneRange());
    if (selection.isCollapsed) selectedTextRanges.delete(item);
    else selectedTextRanges.set(item, selection.getRangeAt(0).cloneRange());
});
editors.addEventListener('change', event => {
    if (!event.target.classList.contains('list-style-select')) return;
    const select = event.target, item = select.closest('.page-editor');
    const listStyle = select.value, editor = activeRegions.get(item), range = lastEditorRanges.get(item);
    select.value = '';
    const unordered = ['disc', 'circle', 'square'], ordered = ['decimal', 'lower-alpha', 'upper-alpha', 'lower-roman', 'upper-roman'];
    if (![...unordered, ...ordered].includes(listStyle)) return;
    if (!editor || !range || !editor.contains(range.commonAncestorContainer)) { alert('請先在內容區點選位置或選取文字。'); return; }
    const selection = window.getSelection();
    editor.focus(); selection.removeAllRanges(); selection.addRange(range);
    function currentList() { const node = selection.anchorNode; const element = node?.nodeType === Node.ELEMENT_NODE ? node : node?.parentElement; const list = element?.closest('ul, ol'); return list && editor.contains(list) ? list : null; }
    const tag = unordered.includes(listStyle) ? 'UL' : 'OL';
    let list = currentList();
    if (!list || list.tagName !== tag) { document.execCommand(tag === 'UL' ? 'insertUnorderedList' : 'insertOrderedList', false); list = currentList(); }
    if (list && list.tagName === tag) list.dataset.listStyle = listStyle;
    updateHahahaListMarkers(editor);
});
editors.addEventListener('change', event => {
    if (!event.target.classList.contains('font-size-select')) return;
    const select = event.target, item = select.closest('.page-editor');
    const size = Number(select.value), range = selectedTextRanges.get(item), editor = activeRegions.get(item);
    select.value = '';
    if (!Number.isInteger(size) || size < 12 || size > 96) return;
    if (!editor || !range || range.collapsed || !editor.contains(range.commonAncestorContainer)) { alert('請先選取要調整大小的文字。'); return; }
    const selection = window.getSelection();
    editor.focus(); selection.removeAllRanges(); selection.addRange(range);
    document.execCommand('fontSize', false, '7');
    editor.querySelectorAll('font[size="7"]').forEach(font => {
        const span = document.createElement('span'); span.dataset.fontSize = String(size); span.style.fontSize = `${size}px`;
        while (font.firstChild) span.appendChild(font.firstChild);
        font.replaceWith(span);
    });
    updateHahahaListMarkers(editor);
    selectedTextRanges.delete(item);
});
editors.addEventListener('change', event => {
    if (!event.target.classList.contains('font-family-select')) return;
    const select = event.target, item = select.closest('.page-editor');
    const key = select.value, range = selectedTextRanges.get(item), editor = activeRegions.get(item);
    select.value = '';
    if (!Object.hasOwn(fontOptions, key)) return;
    if (!editor || !range || range.collapsed || !editor.contains(range.commonAncestorContainer)) { alert('請先選取要調整字型的文字。'); return; }
    const selection = window.getSelection(), marker = `hahaha-font-${key}`;
    editor.focus(); selection.removeAllRanges(); selection.addRange(range);
    document.execCommand('fontName', false, marker);
    const formatted = [];
    editor.querySelectorAll('font').forEach(font => {
        if (font.getAttribute('face')?.toLowerCase() !== marker) return;
        const span = document.createElement('span'); span.dataset.fontFamily = key; span.style.fontFamily = fontOptions[key].family;
        while (font.firstChild) span.appendChild(font.firstChild);
        font.replaceWith(span); formatted.push(span);
    });
    updateHahahaListMarkers(editor);
    if (formatted.length) {
        const restored = document.createRange();
        restored.setStartBefore(formatted[0]); restored.setEndAfter(formatted[formatted.length - 1]);
        selection.removeAllRanges(); selection.addRange(restored);
        selectedTextRanges.set(item, restored.cloneRange()); lastEditorRanges.set(item, restored.cloneRange());
    }
});
function buildRegions(item, layout, contents) {
    const container = item.querySelector('.rich-editor');
    const count = layoutCounts[layout] || 1;
    const regions = contents.slice();
    if (regions.length > count) regions[count - 1] = regions.slice(count - 1).filter(Boolean).join('<br>');
    container.replaceChildren(); container.dataset.layout = layout;
    for (let i = 0; i < count; i++) {
        const region = document.createElement('div'); region.dataset.region = '1'; region.contentEditable = 'true';
        region.setAttribute('role', 'textbox'); region.setAttribute('aria-multiline', 'true');
        region.innerHTML = regions[i] || ''; container.appendChild(region);
    }
    activeRegions.set(item, container.firstElementChild);
    updateHahahaListMarkers(container);
}
function initializeEditor(item) {
    const template = document.createElement('template'); template.innerHTML = item.querySelector('textarea').value;
    const root = template.content.children.length === 1 ? template.content.firstElementChild : null;
    const layout = root && layoutCounts[root.dataset.layout] && Array.from(root.children).every(child => child.dataset.region === '1') ? root.dataset.layout : 'full';
    const contents = layout !== 'full' || (root && root.dataset.layout === 'full') ? Array.from(root.children, child => child.innerHTML) : [item.querySelector('textarea').value];
    item.querySelector('.layout-select').value = layout;
    buildRegions(item, layout, contents);
}
function pageHtml(item) {
    const container = item.querySelector('.rich-editor');
    const wrapper = document.createElement('div'); wrapper.dataset.layout = container.dataset.layout;
    container.querySelectorAll(':scope > [data-region]').forEach(region => { const cell = document.createElement('div'); cell.dataset.region = '1'; cell.innerHTML = region.innerHTML; wrapper.appendChild(cell); });
    return wrapper.outerHTML;
}
editors.querySelectorAll('.page-editor').forEach(initializeEditor);
editors.addEventListener('focusin', event => { const region = event.target.closest('.rich-editor [data-region]'); if (region) activeRegions.set(region.closest('.page-editor'), region); });
editors.addEventListener('change', event => {
    if (!event.target.classList.contains('layout-select')) return;
    const item = event.target.closest('.page-editor');
    const contents = Array.from(item.querySelectorAll('.rich-editor > [data-region]'), region => region.innerHTML);
    buildRegions(item, event.target.value, contents); renumber(); positionResizeHandle();
});
const resizeOutline = document.getElementById('resize-outline'), resizeHandle = document.getElementById('resize-handle'), resizeValue = document.getElementById('resize-value');
let selectedMedia = null, dragResize = null;
function positionResizeHandle() {
    if (!selectedMedia || !selectedMedia.isConnected) { selectedMedia = null; resizeOutline.hidden = true; return; }
    const rect = selectedMedia.getBoundingClientRect();
    if (!rect.width || !rect.height || rect.bottom < 0 || rect.top > innerHeight || rect.right < 0 || rect.left > innerWidth) { resizeOutline.hidden = true; return; }
    resizeOutline.hidden = false;
    Object.assign(resizeOutline.style, {left:`${rect.left}px`,top:`${rect.top}px`,width:`${rect.width}px`,height:`${rect.height}px`});
    const width = Number(selectedMedia.dataset.width) || Math.max(1, Math.min(100, Math.round(rect.width / mediaContainerWidth(selectedMedia) * 100)));
    resizeValue.textContent = `${width}%`;
}
function selectMedia(element) {
    selectedMedia = element;
    const item = element.closest('.page-editor');
    activeRegions.set(item, element.closest('[data-region]'));
    positionResizeHandle();
}
function mediaContainerWidth(element) {
    let parent = element.parentElement;
    while (parent && parent !== element.closest('[data-region]') && getComputedStyle(parent).display === 'inline') parent = parent.parentElement;
    const style = getComputedStyle(parent);
    return Math.max(1, parent.clientWidth - parseFloat(style.paddingLeft || 0) - parseFloat(style.paddingRight || 0));
}
function setMediaWidth(element, width) {
    const value = Math.max(1, Math.min(100, Math.round(width)));
    element.dataset.width = String(value); element.style.width = `${value}%`;
    positionResizeHandle();
}
editors.addEventListener('pointerdown', event => {
    const region = event.target.closest('.rich-editor [data-region]');
    if (!region) return;
    const media = Array.from(region.querySelectorAll('img, video, iframe')).reverse();
    const hit = media.find(element => { const rect = element.getBoundingClientRect(); return event.clientX >= rect.left && event.clientX <= rect.right && event.clientY >= rect.top && event.clientY <= rect.bottom; });
    if (hit) { event.preventDefault(); selectMedia(hit); }
    else { selectedMedia = null; resizeOutline.hidden = true; }
});
resizeHandle.addEventListener('pointerdown', event => {
    if (!selectedMedia) return;
    event.preventDefault();
    dragResize = {startX:event.clientX, width:selectedMedia.getBoundingClientRect().width, container:mediaContainerWidth(selectedMedia)};
    resizeHandle.setPointerCapture(event.pointerId);
});
resizeHandle.addEventListener('pointermove', event => {
    if (!dragResize || !selectedMedia) return;
    setMediaWidth(selectedMedia, (dragResize.width + event.clientX - dragResize.startX) / dragResize.container * 100);
});
resizeHandle.addEventListener('pointerup', () => { dragResize = null; });
resizeHandle.addEventListener('pointercancel', () => { dragResize = null; });
resizeHandle.addEventListener('keydown', event => {
    if (!selectedMedia || !['ArrowLeft', 'ArrowRight'].includes(event.key)) return;
    event.preventDefault();
    const current = Number(selectedMedia.dataset.width) || selectedMedia.getBoundingClientRect().width / mediaContainerWidth(selectedMedia) * 100;
    setMediaWidth(selectedMedia, current + (event.key === 'ArrowRight' ? 1 : -1));
});
window.addEventListener('scroll', positionResizeHandle, true);
window.addEventListener('resize', positionResizeHandle);
editors.addEventListener('load', positionResizeHandle, true);
editors.addEventListener('input', event => { if (event.target.closest('.rich-editor [data-region]')) { updateHahahaListMarkers(event.target); positionResizeHandle(); } });
function onlineUrl(value) {
    try {
        const url = new URL(value);
        const host = url.hostname.toLowerCase();
        if (!['http:', 'https:'].includes(url.protocol) || url.username || url.password || !host.includes('.') || host === 'localhost' || host.endsWith('.localhost') || host.endsWith('.local') || /^(127\.|10\.|192\.168\.|169\.254\.|172\.(1[6-9]|2\d|3[01])\.|0\.)/.test(host)) return null;
        return url;
    } catch (error) { return null; }
}
function insertVideoUrl(url) {
    const host = url.hostname.toLowerCase(); let embed = null;
    if (host === 'youtu.be') embed = url.pathname.slice(1);
    if (['youtube.com','www.youtube.com','m.youtube.com'].includes(host)) {
        embed = url.pathname === '/watch' ? url.searchParams.get('v') : url.pathname.match(/^\/(?:embed|shorts)\/([\w-]{11})$/)?.[1];
    }
    if (embed && /^[\w-]{11}$/.test(embed)) return `https://www.youtube-nocookie.com/embed/${embed}`;
    if (['vimeo.com','www.vimeo.com'].includes(host) && /^\/\d+\/?$/.test(url.pathname)) return `https://player.vimeo.com/video/${url.pathname.match(/\d+/)[0]}`;
    if (host === 'player.vimeo.com' && /^\/video\/\d+$/.test(url.pathname)) return `https://player.vimeo.com${url.pathname}`;
    return null;
}
editors.addEventListener('mousedown', event => { if (event.target.closest('.editor-toolbar button')) event.preventDefault(); });
editors.addEventListener('paste', event => {
    if (!event.target.closest('.rich-editor')) return;
    event.preventDefault(); document.execCommand('insertText', false, event.clipboardData.getData('text/plain'));
});
editors.addEventListener('drop', event => { if (event.target.closest('.rich-editor')) event.preventDefault(); });
editors.addEventListener('click', event => {
    const button = event.target.closest('.editor-toolbar button');
    if (!button) return;
    const item = button.closest('.page-editor');
    const editor = activeRegions.get(item) || item.querySelector('.rich-editor [data-region]');
    editor.focus();
    if (button.dataset.command) { document.execCommand(button.dataset.command, false); return; }
    const kind = button.dataset.insert;
    const input = window.prompt(kind === 'image' ? '請輸入線上圖片網址（http 或 https）' : kind === 'video' ? '請輸入 YouTube、Vimeo 或線上影片網址（http 或 https）' : '請輸入線上連結網址（http 或 https）');
    if (!input) return;
    const url = onlineUrl(input.trim());
    if (!url) { alert('請輸入有效的線上 http 或 https 網址。'); return; }
    if (kind === 'link') { document.execCommand('createLink', false, url.href); return; }
    let node;
    if (kind === 'image') { node = document.createElement('img'); node.src = url.href; node.alt = ''; }
    else {
        const embed = insertVideoUrl(url);
        if (embed) { node = document.createElement('iframe'); node.src = embed; node.title = '線上影片'; node.setAttribute('sandbox','allow-scripts allow-same-origin allow-presentation'); node.setAttribute('allow','fullscreen; picture-in-picture'); node.setAttribute('allowfullscreen',''); }
        else { node = document.createElement('video'); node.src = url.href; node.controls = true; node.preload = 'metadata'; }
    }
    document.execCommand('insertHTML', false, node.outerHTML);
    const inserted = item.querySelectorAll('.rich-editor img, .rich-editor video, .rich-editor iframe');
    if (inserted.length) selectMedia(inserted[inserted.length - 1]);
});
document.querySelector('.edit form').addEventListener('submit', event => {
    for (const item of editors.querySelectorAll('.page-editor')) {
        const value = pageHtml(item);
        if (value.length > 100000) { event.preventDefault(); alert('每頁 HTML 最多 100000 字元，請縮短內容。'); return; }
        item.querySelector('textarea').value = value;
    }
});
function renderEditorMode() {
    const items = Array.from(editors.querySelectorAll('.page-editor'));
    activeEditorIndex = Math.max(0, Math.min(activeEditorIndex, items.length - 1));
    editorLayout.classList.toggle('sidebar-mode', editorMode === 'sidebar');
    pageNav.hidden = editorMode !== 'sidebar';
    modeAll.setAttribute('aria-pressed', String(editorMode === 'all'));
    modeSidebar.setAttribute('aria-pressed', String(editorMode === 'sidebar'));
    const scrollTop = pageNav.scrollTop;
    pageNav.replaceChildren();
    items.forEach((item, index) => {
        item.hidden = editorMode === 'sidebar' && index !== activeEditorIndex;
        if (!item.hidden) updateHahahaListMarkers(item);
        if (editorMode !== 'sidebar') return;
        const button = document.createElement('button'); button.type = 'button'; button.textContent = `第 ${index + 1} 頁`;
        if (index === activeEditorIndex) button.setAttribute('aria-current', 'page');
        button.addEventListener('click', () => { activeEditorIndex = index; renderEditorMode(); positionResizeHandle(); });
        pageNav.appendChild(button);
    });
    pageNav.scrollTop = scrollTop;
}
function setEditorMode(mode) {
    editorMode = mode;
    try { localStorage.setItem('hahaha-set-editor-mode', mode); } catch (error) { /* Keep the current mode even if storage is unavailable. */ }
    renderEditorMode(); positionResizeHandle();
}
modeAll.addEventListener('click', () => setEditorMode('all'));
modeSidebar.addEventListener('click', () => setEditorMode('sidebar'));
function renumber() {
    const items = editors.querySelectorAll('.page-editor');
    items.forEach((item, i) => { item.querySelector('label').textContent = `第 ${i + 1} 頁`; item.querySelector('.layout-select').setAttribute('aria-label', `第 ${i + 1} 頁畫面配置`); item.querySelectorAll('.rich-editor > [data-region]').forEach((region, j) => region.setAttribute('aria-label', `第 ${i + 1} 頁第 ${j + 1} 區內容`)); item.querySelector('[name="page_animations[]"]').setAttribute('aria-label', `第 ${i + 1} 頁換頁動畫`); item.querySelector('.remove').disabled = items.length === 1; });
    add.disabled = items.length >= 100;
    renderEditorMode();
}
add.addEventListener('click', () => {
    if (editors.children.length >= 100) return;
    const item = editors.querySelector('.page-editor').cloneNode(true);
    item.querySelector('textarea').value = ''; item.querySelector('[name="page_animations[]"]').value = ''; item.querySelector('.layout-select').value = 'full';
    buildRegions(item, 'full', ['']); editors.appendChild(item); activeEditorIndex = editors.children.length - 1; renumber(); item.querySelector('.rich-editor [data-region]').focus();
});
editors.addEventListener('click', event => { if (event.target.classList.contains('remove') && editors.children.length > 1) { const item = event.target.closest('.page-editor'); const removedIndex = Array.from(editors.children).indexOf(item); if (removedIndex < activeEditorIndex) activeEditorIndex--; item.remove(); renumber(); positionResizeHandle(); } });
document.getElementById('preview-default').addEventListener('click', () => { animateHahahaPage(page, document.getElementById('default-animation').value); page.scrollIntoView({block:'center',behavior:'smooth'}); });
editors.addEventListener('click', event => {
    if (!event.target.classList.contains('preview-page')) return;
    const item = event.target.closest('.page-editor');
    page.innerHTML = pageHtml(item);
    updateHahahaListMarkers(page);
    document.getElementById('page-number').textContent = `預覽第 ${Array.from(editors.children).indexOf(item) + 1} 頁`;
    animateHahahaPage(page, item.querySelector('[name="page_animations[]"]').value || document.getElementById('default-animation').value);
    page.scrollIntoView({block:'center',behavior:'smooth'});
});
renumber();
</script></body></html>
