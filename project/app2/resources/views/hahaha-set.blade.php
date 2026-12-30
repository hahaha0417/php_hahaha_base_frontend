<!doctype html>
<html lang="zh-Hant"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>hahaha笑話集</title>
<style>
*{box-sizing:border-box}body{margin:0;min-height:100vh;background:radial-gradient(ellipse at 50% -20%,#313947,#15181e 40%,#0c0d10 80%) fixed;color:#f2f4f9;font-family:system-ui,-apple-system,"Microsoft JhengHei",sans-serif}header{padding:20px 28px;border-bottom:1px solid #363b46;background:#20242c}a{color:#c1ceef}main{max-width:1000px;margin:auto;padding:55px 24px}h1{font-size:36px;margin:0 0 10px}p{color:#aeb7c6;line-height:1.7}form,article{border:1px solid #424a58;border-radius:15px;background:#20252e;padding:24px}form{margin:30px 0}label{display:block;margin-bottom:10px;font-weight:700}input{width:min(100%,400px);padding:11px;border:1px solid #626d7d;border-radius:8px;background:#10141a;color:white;font:inherit}button,.open{display:inline-block;padding:11px 16px;border:0;border-radius:8px;background:#aebfe8;color:#141d30;font:inherit;font-weight:700;text-decoration:none;cursor:pointer}button{margin-top:8px}.volumes{display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:16px}article h2{overflow-wrap:anywhere;margin:0}a:focus-visible,button:focus-visible,input:focus-visible{outline:2px solid white;outline-offset:3px}.error{color:#ffb4aa}
header{padding:20px 24px;background:linear-gradient(180deg,#292d35,#171a20);box-shadow:0 5px 22px #0006}main{max-width:none;width:100%;padding:32px 24px 48px}.header-inner{display:flex;align-items:center;justify-content:space-between;gap:16px}.brand{display:inline-flex;align-items:center;gap:12px;color:#f2f4f9;font-weight:750;text-decoration:none}.logo{width:36px;height:36px;display:grid;place-items:center;border-radius:11px;background:linear-gradient(145deg,#86aaff,#355bd0);color:#fff;box-shadow:inset 0 1px 1px #ffffff80,0 4px 14px #315bd466;font-size:22px}.title-row{display:flex;align-items:center;flex-wrap:wrap;gap:16px}.title-row h1{margin:0}.volume-actions{display:flex;flex-wrap:wrap;gap:10px}.volume-actions .delete-form{margin:0;padding:0;border:0;background:none}.delete-form button{margin:0;background:#6c333b;color:#fff}.view-controls{display:flex;align-items:center;flex-wrap:wrap;gap:8px;margin:16px 0;color:#aeb7c6}.view-controls button{margin:0;padding:7px 12px;background:#424a58;color:#e4e7eb}.view-controls button[aria-pressed="true"]{background:#aebfe8;color:#141d30}.volumes.columns-1{grid-template-columns:repeat(1,minmax(0,1fr))}.volumes.columns-2{grid-template-columns:repeat(2,minmax(0,1fr))}.volumes.columns-4{grid-template-columns:repeat(4,minmax(0,1fr))}.volume{min-width:0}.volume-actions .open{max-width:100%;overflow-wrap:anywhere}@media(max-width:700px){header{padding:15px 18px}main{padding:24px 16px 40px}.volumes.columns-4{grid-template-columns:repeat(2,minmax(0,1fr))}}@media(max-width:400px){.volumes.columns-2,.volumes.columns-4{grid-template-columns:1fr}}
.view-controls{justify-content:flex-end}.title-row{justify-content:space-between}.pagination{display:flex;justify-content:center;align-items:center;flex-wrap:wrap;gap:6px;margin:24px 0}.pagination:empty{display:none}.pagination button{margin:0;min-width:40px;padding:9px 11px;border:1px solid #777d87;background:#42464d;color:#fff}.pagination button[aria-current="page"]{background:#9299a4;border-color:#c1c6cd}.pagination button:disabled{opacity:.45;cursor:default}.pagination span{padding:0 4px;color:#aeb7c6}
</style></head><body><header><div class="header-inner"><a class="brand" href="{{ route('hahaha-set.index') }}"><span class="logo" aria-hidden="true">H</span><span>hahaha笑話集</span></a></div></header><main>
<div class="title-row"><h1>hahaha笑話集</h1><a class="open" href="{{ url('/') }}">回到首頁</a></div><p>把笑話收進一卷卷的故事裡，慢慢翻閱。</p>
@if(session('status'))<p role="status">{{ session('status') }}</p>@endif
<form method="post" action="{{ route('hahaha-set.store') }}">@csrf<label for="title">新增一卷</label><input id="title" name="title" value="{{ old('title') }}" placeholder="輸入卷名" maxlength="150" required> <button>新增卷</button>@error('title')<p class="error">{{ $message }}</p>@enderror</form>
@if(count($volumes))
<label for="volume-search" style="font-size:24px">搜尋笑話集</label><input id="volume-search" type="search" placeholder="搜尋卷名或頁面內容" autocomplete="off">
<p id="search-status" role="status" aria-live="polite"></p>
<div class="view-controls" role="group" aria-label="笑話集顯示欄數"><span>顯示欄數</span><button type="button" data-columns="1" aria-pressed="false">1 欄</button><button type="button" data-columns="2" aria-pressed="false">2 欄</button><button type="button" data-columns="4" aria-pressed="true">4 欄</button></div>
@endif
<div class="volumes columns-4">@forelse($volumes as $volume)<article class="volume" data-id="{{ $volume['id'] }}"><h2>{{ $volume['title'] }}</h2><p>{{ count($volume['pages']) }} 頁</p><div class="volume-actions"><a class="open" href="{{ route('hahaha-set.show', ['id' => $volume['id'], 'edit' => 1]) }}">編輯</a><a class="open" href="{{ route('hahaha-set.play', ['volume' => $volume['id']]) }}">播放</a><form class="delete-form" method="post" action="{{ route('hahaha-set.destroy', $volume['id']) }}" onsubmit="return confirm('確定要刪除這一卷嗎？刪除後無法復原。')">@csrf @method('DELETE')<button type="submit" aria-label="刪除 {{ $volume['title'] }}">刪除</button></form></div></article>@empty<p>還沒有任何卷，先新增第一卷吧。</p>@endforelse</div>
@if(count($volumes))<nav id="pagination" class="pagination" aria-label="笑話集分頁"></nav>@endif
</main>
@if(count($volumes))
<script>
const volumes = {{ Illuminate\Support\Js::from($volumes) }};
const search = document.getElementById('volume-search');
const status = document.getElementById('search-status');
const cards = document.querySelectorAll('.volume');
const grid = document.querySelector('.volumes');
const columnButtons = document.querySelectorAll('[data-columns]');
const pagination = document.getElementById('pagination');
const pageSize = 12;
let currentPage = 1;
function setColumns(columns) {
    grid.classList.remove('columns-1', 'columns-2', 'columns-4');
    grid.classList.add(`columns-${columns}`);
    columnButtons.forEach(button => button.setAttribute('aria-pressed', String(button.dataset.columns === columns)));
    try { localStorage.setItem('hahaha-set-columns', columns); } catch (error) { /* Keep the current selection if storage is unavailable. */ }
}
columnButtons.forEach(button => button.addEventListener('click', () => setColumns(button.dataset.columns)));
try { const saved = localStorage.getItem('hahaha-set-columns'); if (['1', '2', '4'].includes(saved)) setColumns(saved); } catch (error) { /* Use the default layout. */ }
function renderList() {
    const query = search.value.trim().toLocaleLowerCase();
    const matches = Array.from(cards).filter(card => {
        const volume = volumes.find(item => item.id === card.dataset.id);
        return [volume.title, ...volume.pages.map(html => { const template = document.createElement('template'); template.innerHTML = html; return template.content.textContent; })].some(text => text.toLocaleLowerCase().includes(query));
    });
    const totalPages = Math.ceil(matches.length / pageSize);
    currentPage = Math.min(currentPage, Math.max(totalPages, 1));
    const visible = new Set(matches.slice((currentPage - 1) * pageSize, currentPage * pageSize));
    cards.forEach(card => { card.hidden = !visible.has(card); });
    status.textContent = query ? (matches.length ? `找到 ${matches.length} 卷` : '找不到符合的笑話集。') : '';
    pagination.replaceChildren();
    if (totalPages <= 1) return;
    function addButton(label, target, disabled = false, current = false) {
        const button = document.createElement('button');
        button.type = 'button'; button.textContent = label; button.disabled = disabled;
        if (current) button.setAttribute('aria-current', 'page');
        else button.setAttribute('aria-label', typeof target === 'number' ? `第 ${target} 頁` : label);
        button.addEventListener('click', () => { currentPage = target; renderList(); grid.scrollIntoView({block:'start'}); });
        pagination.appendChild(button);
    }
    function addDots() { const dots = document.createElement('span'); dots.textContent = '…'; dots.setAttribute('aria-hidden', 'true'); pagination.appendChild(dots); }
    addButton('上一頁', currentPage - 1, currentPage === 1);
    const start = Math.max(1, Math.min(currentPage - 2, totalPages - 4));
    const end = Math.min(totalPages, start + 4);
    if (start > 1) { addButton('1', 1); if (start > 2) addDots(); }
    for (let page = start; page <= end; page++) addButton(String(page), page, false, page === currentPage);
    if (end < totalPages) { if (end < totalPages - 1) addDots(); addButton(String(totalPages), totalPages); }
    addButton('下一頁', currentPage + 1, currentPage === totalPages);
}
search.addEventListener('input', () => { currentPage = 1; renderList(); });
renderList();
</script>
@endif
</body></html>
