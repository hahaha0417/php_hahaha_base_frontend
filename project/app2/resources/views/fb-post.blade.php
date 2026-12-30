<!doctype html>
<html lang="zh-Hant">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>FB 幹話集</title>
    <link rel="icon" type="image/png" href="{{ asset('iTW_icon.png') }}">
    <style>
        :root{color-scheme:light;--ink:#242c3b;--muted:#7a8494;--blue:#4368cf;--border:#e7eaf0}*{box-sizing:border-box}body{margin:0;background:#f5f7fb;color:var(--ink);font-family:system-ui,-apple-system,"Microsoft JhengHei",sans-serif}a{color:inherit;text-decoration:none}.top{background:#fff;border-bottom:1px solid var(--border)}.top-inner{max-width:1100px;margin:auto;padding:20px 24px;display:flex;align-items:center;gap:12px;font-weight:750}.logo{width:36px;height:36px;background:var(--blue);color:white;display:grid;place-items:center;border-radius:11px;font-size:22px}.shell{max-width:1100px;margin:0 auto;padding:46px 24px 80px}.eyebrow{color:var(--blue);font-size:12px;font-weight:800;letter-spacing:.14em}.hero h1{font-size:36px;letter-spacing:-.04em;margin:10px 0}.hero p{margin:0;color:var(--muted);line-height:1.7}.layout{display:grid;grid-template-columns:235px minmax(0,1fr);gap:28px;margin-top:35px}.panel,.post,.empty{background:white;border:1px solid var(--border);border-radius:16px}.panel{padding:20px;align-self:start}.panel h2{font-size:14px;margin:0 0 16px}.panel label,.search label{display:block;font-size:12px;font-weight:700;color:#778295;margin-bottom:8px}select,input{width:100%;border:1px solid #dfe4ed;border-radius:9px;padding:11px 12px;background:white;color:var(--ink);font:inherit}button{border:0;border-radius:9px;background:var(--blue);color:white;padding:11px 16px;font:inherit;font-weight:700;cursor:pointer}.panel button{width:100%;margin-top:10px}.hint{font-size:12px;color:var(--muted);line-height:1.7;margin:18px 0 0}.content-head{display:flex;align-items:end;justify-content:space-between;gap:16px;margin-bottom:18px}.content-head h2{margin:0;font-size:25px}.content-head p{font-size:13px;color:var(--muted);margin:6px 0 0}.switch{display:flex;gap:8px}.switch a,.switch span{border:1px solid var(--border);background:white;border-radius:9px;padding:9px 12px;font-size:13px}.switch span{opacity:.4}.search{display:flex;gap:8px;margin-bottom:18px}.search input{flex:1;min-width:0}.post{padding:24px;margin-bottom:14px}.post-head{display:flex;align-items:center;gap:12px}.avatar{width:38px;height:38px;display:grid;place-items:center;border-radius:50%;background:#eaf0ff;color:var(--blue);font-weight:800}.post-head strong{font-size:14px;display:block}.date{font-size:12px;color:var(--muted);margin-top:3px}.post-text{white-space:pre-wrap;overflow-wrap:anywhere;line-height:1.85;margin:19px 0 0}.media{display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:8px;margin-top:16px}.media img{display:block;width:100%;max-height:440px;object-fit:contain;background:#f4f6fa;border-radius:10px}.post-link{display:inline-block;color:var(--blue);font-size:13px;font-weight:700;margin-top:18px}.empty{text-align:center;padding:60px 20px;color:var(--muted);line-height:1.7}.empty strong{display:block;color:var(--ink);font-size:17px;margin-bottom:5px}@media(max-width:700px){.shell{padding:30px 16px 60px}.hero h1{font-size:30px}.layout{grid-template-columns:1fr;gap:20px;margin-top:24px}.content-head{align-items:center}.content-head h2{font-size:21px}.post{padding:19px}.top-inner{padding:15px 18px}}
        /* Glossy black archive */
        :root{color-scheme:dark;--ink:#f2f4f9;--muted:#a2a9b7;--blue:#8eacff;--border:#363b46}
        body{background:radial-gradient(ellipse at 50% -20%,#313947 0,#15181e 40%,#0c0d10 80%);background-attachment:fixed}
        .top{background:linear-gradient(180deg,#292d35,#171a20);box-shadow:0 5px 22px #0006}
        .logo{background:linear-gradient(145deg,#86aaff,#355bd0);color:#fff;box-shadow:inset 0 1px 1px #ffffff80,0 4px 14px #315bd466}
        .panel,.post,.empty{background:linear-gradient(150deg,#282c34 0%,#1a1d23 45%,#15171c 100%);box-shadow:inset 0 1px 0 #ffffff12,0 12px 30px #0004}
        .panel label,.search label{color:#b0b8c7}
        select,input{background:#12151a;border-color:#454b57;color:var(--ink);box-shadow:inset 0 2px 5px #0005}
        input::placeholder{color:#858e9d}
        select:focus-visible,input:focus-visible,button:focus-visible,a:focus-visible{outline:2px solid #a9bfff;outline-offset:2px}
        button{background:linear-gradient(180deg,#7194ed,#4369c9);color:#fff;box-shadow:inset 0 1px 0 #ffffff69,0 4px 12px #0005}
        button:hover{background:linear-gradient(180deg,#86a7f9,#5278d9)}
        .switch a,.switch span{background:linear-gradient(180deg,#30343d,#1d2026);box-shadow:inset 0 1px 0 #ffffff12}
        .switch a:hover{border-color:#8998b2;color:#fff}
        .avatar{background:linear-gradient(145deg,#39496a,#222c42);color:#abc1ff;box-shadow:inset 0 1px 0 #ffffff29}
        .media img{background:#101216}
        .post-link:hover{color:#c0d0ff}
        .view-controls{display:flex;justify-content:flex-end;align-items:center;gap:6px;margin:0 0 16px;color:var(--muted);font-size:13px}
        .view-controls button{padding:7px 12px;background:#242831;border:1px solid var(--border);box-shadow:none;color:#c0c7d3;font-size:13px}
        .view-controls button[aria-pressed="true"]{background:#3d5da8;border-color:#7798eb;color:#fff}
        .post-list.grid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:14px;align-items:start}
        .post-list.grid.cols-2{grid-template-columns:repeat(2,minmax(0,1fr))}
        .post-list.grid .post{min-width:0;margin:0;padding:16px}
        .post-list.grid .media{grid-template-columns:minmax(0,1fr)}
        .post-list.grid .empty{grid-column:1/-1}
        @media(max-width:900px){.post-list.grid{grid-template-columns:repeat(2,minmax(0,1fr))}}
        @media(max-width:440px){.post-list.grid{grid-template-columns:1fr}}
        @media(max-width:440px){.post-list.grid.cols-2{grid-template-columns:1fr}}
        .top-inner,.shell{max-width:none}.shell{width:100%;padding:32px 24px 48px}.layout{grid-template-columns:200px minmax(0,1fr);gap:22px;margin-top:24px}@media(max-width:700px){.shell{padding:24px 16px 40px}.layout{grid-template-columns:1fr}}
        .post-head{align-items:flex-start}.tag-editor{margin-left:auto;position:relative}.tag-editor summary{cursor:pointer;list-style:none;border:1px solid #495269;border-radius:8px;padding:6px 9px;color:#b9caff;font-size:12px;white-space:nowrap}.tag-editor summary::-webkit-details-marker{display:none}.tag-form{position:absolute;z-index:2;right:0;top:35px;width:min(280px,80vw);padding:14px;border:1px solid #495269;border-radius:10px;background:#242933;box-shadow:0 12px 24px #000a}.tag-form label{display:block;font-size:12px;color:#b8c0ce;margin-bottom:7px}.tag-form input{font-size:13px}.tag-form button{margin-top:8px;padding:7px 13px;font-size:12px}.tag-status{display:block;margin-top:6px;font-size:12px;color:#c8d5fb}.tag-list{display:flex;gap:6px;flex-wrap:wrap;margin-top:12px}.tag-list:empty{display:none}.tag-chip{border:1px solid #445b91;background:#253658;color:#bdd0ff;border-radius:99px;padding:3px 9px;font-size:12px;overflow-wrap:anywhere}
        .tag-chip{display:inline-flex;align-items:center;gap:5px}.tag-remove{padding:0 2px;border:0;background:none;box-shadow:none;color:#c4d3fa;font-size:15px;line-height:1;cursor:pointer}.tag-remove:hover{background:none;color:#fff}.tag-remove:disabled{opacity:.5;cursor:wait}.tag-error{color:#ffadad;font-size:12px}.tag-error:empty{display:none}
        .search select{width:auto;flex:none}.highlight{background:#f3cc58;color:#1b1b18;border-radius:3px;padding:0 1px}@media(max-width:440px){.search{flex-wrap:wrap}.search input{flex-basis:50%}}
        .hero-actions{display:flex;flex-wrap:wrap;gap:10px;margin-top:18px}.hero-action{display:inline-flex;align-items:center;padding:10px 15px;border:1px solid #4b5872;border-radius:9px;background:linear-gradient(180deg,#343d4e,#202632);color:#d7e2ff;font-size:13px;font-weight:700;box-shadow:inset 0 1px 0 #ffffff1c,0 4px 12px #0004}.hero-action:hover{border-color:#8199d0;background:linear-gradient(180deg,#425371,#29364d)}
        .panel .home-link{display:flex;justify-content:center;margin-top:10px}
        .brand-link{display:inline-flex;align-items:center;gap:12px}
        button:not(.tag-remove),.hero-action,.switch a,.tag-editor summary{background:linear-gradient(180deg,#626770,#42464d);border:1px solid #777d87;color:#fff;box-shadow:inset 0 1px 0 #ffffff30,0 4px 12px #0005}.view-controls button[aria-pressed="true"]{background:linear-gradient(180deg,#9299a4,#666d77);border-color:#c1c6cd;color:#fff}.view-controls button[aria-pressed="false"]{background:linear-gradient(180deg,#555a63,#383c43);border-color:#686e78;color:#e4e7eb}button:not(.tag-remove):hover,.hero-action:hover,.switch a:hover,.tag-editor summary:hover{background:linear-gradient(180deg,#858b95,#5a606a);border-color:#aeb5bf;color:#fff}
        .pagination{display:flex;flex-wrap:wrap;justify-content:center;align-items:center;gap:6px;margin:24px 0;color:var(--muted);font-size:14px}.pagination a,.pagination .current,.pagination .dots{min-width:38px;padding:9px 11px;text-align:center;border-radius:8px}.pagination a{background:linear-gradient(180deg,#626770,#42464d);border:1px solid #777d87;color:#fff}.pagination a:hover{background:linear-gradient(180deg,#858b95,#5a606a)}.pagination .current{background:#9299a4;border:1px solid #c1c6cd;color:#fff;font-weight:700}
        .bulk-tags{display:flex;align-items:end;gap:10px;flex-wrap:wrap;padding:16px 20px;margin:0 0 18px;border:1px solid var(--border);border-radius:12px;background:#20242c}.bulk-tags label{flex:0 0 100%;font-size:12px;color:var(--muted);font-weight:700}.bulk-tags label input{display:block;margin-top:8px}.bulk-tags button{padding:10px 14px;font-size:13px}.bulk-status{width:100%;color:#c8d5fb;font-size:13px}.bulk-status:empty{display:none}
    </style>
</head>
<body>
<header class="top"><div class="top-inner"><a class="brand-link" href="{{ route('fb-post.index') }}"><span class="logo" aria-hidden="true">f</span><span>FB 幹話集</span></a></div></header>
<main class="shell">
    <div class="hero"><div class="eyebrow">THE POST ARCHIVE</div><h1>那些年，說過的幹話。</h1><p>一個月一個月翻，找回留在時間裡的那些片刻。</p><div class="hero-actions"><a class="hero-action" href="{{ route('fb-post.calendar', ['month' => $month]) }}">切換貼文日曆 →</a><a class="hero-action" href="{{ route('fb-post.search') }}">搜尋所有貼文 →</a></div></div>
    <div class="layout">
        <aside class="panel">
            <h2>瀏覽封存</h2>
            <form method="get" action="{{ route('fb-post.index') }}">
                <label for="month">選擇月份</label>
                <select id="month" name="month" {{ count($counts) ? '' : 'disabled' }}>
                    @forelse($counts as $option => $count)
                        <option value="{{ $option }}" @selected($option === $month)>{{ $option }}（{{ $count }} 篇）</option>
                    @empty
                        <option>沒有可瀏覽的月份</option>
                    @endforelse
                </select>
                <button type="submit" {{ count($counts) ? '' : 'disabled' }}>查看這個月</button>
            </form>
            <a class="hero-action home-link" href="{{ url('/') }}">← 返回首頁</a>
            <p class="hint">依月份瀏覽貼文，也可以在當月搜尋文字。</p>
        </aside>
        <section aria-label="貼文列表">
            <div class="content-head"><div><h2>{{ $month ? str_replace('-', ' 年 ', $month).' 月' : '貼文封存' }}</h2><p>共 {{ $posts->total() }} 篇貼文{{ $query !== '' ? '・搜尋結果' : '' }}</p></div>
                <nav class="switch" aria-label="切換月份">
                    @if($previous)<a href="{{ route('fb-post.index', ['month' => $previous]) }}">← 上個月</a>@else<span>← 上個月</span>@endif
                    @if($next)<a href="{{ route('fb-post.index', ['month' => $next]) }}">下個月 →</a>@else<span>下個月 →</span>@endif
                </nav>
            </div>
            <form class="search" method="get" action="{{ route('fb-post.index') }}" role="search">
                <input type="hidden" name="month" value="{{ $month }}"><input type="hidden" name="tag_multi" value="1"><select name="search_type" aria-label="搜尋項目"><option value="post" @selected($searchType === 'post')>貼文</option><option value="tag" @selected($searchType === 'tag')>標籤</option></select><span class="tag-logic-control" @if($searchType !== 'tag') hidden @endif><select name="tag_logic" aria-label="標籤搜尋條件"><option value="or" @selected($tagLogic === 'or')>任一標籤（OR）</option><option value="and" @selected($tagLogic === 'and')>所有標籤（AND）</option></select></span><input type="search" name="q" value="{{ $query }}" placeholder="標籤可用逗號分隔" aria-label="搜尋關鍵字"><button type="submit">搜尋</button>
            </form>
            <form class="bulk-tags" id="bulk-tags" action="{{ route('fb-post.bulk-tags') }}" method="post">
                @csrf
                <label>批次標籤（以逗號分隔）<input name="tags" placeholder="例如：生活, 回憶" maxlength="1500" required></label>
                <button type="submit" name="scope" value="page" data-operation="add" {{ $posts->count() ? '' : 'disabled' }}>本頁全部貼標（{{ $posts->count() }} 篇）</button>
                <button type="submit" name="scope" value="all" data-operation="add" {{ $posts->total() ? '' : 'disabled' }}>本月結果全部貼標（{{ $posts->total() }} 篇）</button>
                <button type="submit" name="scope" value="page" data-operation="remove" {{ $posts->count() ? '' : 'disabled' }}>本頁全部刪除標籤（{{ $posts->count() }} 篇）</button>
                <button type="submit" name="scope" value="all" data-operation="remove" {{ $posts->total() ? '' : 'disabled' }}>本月結果全部刪除標籤（{{ $posts->total() }} 篇）</button>
                <span class="bulk-status" role="status"></span>
            </form>
            <div class="view-controls" role="group" aria-label="貼文版面">
                <span>顯示方式</span>
                <button type="button" data-view="list" aria-pressed="true">單欄</button>
                <button type="button" data-view="grid-2" aria-pressed="false">兩欄</button>
                <button type="button" data-view="grid" aria-pressed="false">四欄</button>
            </div>
            <div class="post-list" id="post-list">
            @php
                $highlight = function (string $text, bool $enabled) use ($query, $searchType) {
                    if (! $enabled || $query === '') return e($text);
                    $terms = $searchType === 'tag' ? array_values(array_filter(array_map('trim', preg_split('/[,，]+/u', $query)), fn ($term) => $term !== '')) : [$query];
                    if (! $terms) return e($text);
                    usort($terms, fn ($a, $b) => mb_strlen($b) <=> mb_strlen($a));
                    $pattern = '/('.implode('|', array_map(fn ($term) => preg_quote($term, '/'), $terms)).')/iu';
                    $result = '';
                    foreach (preg_split($pattern, $text, -1, PREG_SPLIT_DELIM_CAPTURE) as $index => $part) {
                        $result .= $index % 2 ? '<mark class="highlight">'.e($part).'</mark>' : e($part);
                    }
                    return $result;
                };
            @endphp
            @forelse($posts as $post)
                <article class="post">
                    <div class="post-head"><span class="avatar">f</span><div><strong>FB 貼文</strong><div class="date">{{ $post['date'] ? str_replace('T', ' ', substr($post['date'], 0, 16)) : '日期不詳' }}</div></div>
                        @if(preg_match('/^[0-9_]+$/', $post['id']))
                            <details class="tag-editor"><summary>＋ 標籤</summary>
                                <form class="tag-form" action="{{ route('fb-post.tags') }}" method="post" data-post-id="{{ $post['id'] }}">
                                    @csrf
                                    <label>標籤（以逗號分隔）<input name="tags" value="{{ implode(', ', $tags[$post['id']] ?? []) }}" placeholder="例如：生活, 回憶" maxlength="1500"></label>
                                    <button type="submit">儲存</button><span class="tag-status" role="status"></span>
                                </form>
                            </details>
                        @endif
                    </div>
                    <div class="tag-list">@foreach(($tags[$post['id']] ?? []) as $tag)<span class="tag-chip"><span class="tag-name">{!! $highlight($tag, $searchType === 'tag') !!}</span><button type="button" class="tag-remove" aria-label="刪除標籤 {{ $tag }}">×</button></span>@endforeach</div><div class="tag-error" role="status"></div>
                    @if($post['text'] !== '')<div class="post-text">{!! $highlight($post['text'], $searchType === 'post') !!}</div>@endif
                    @php
                        $images = [];
                        foreach ($post['media'] as $item) {
                            $src = is_array($item) ? ($item['media']['image']['src'] ?? '') : '';
                            if (is_string($src) && in_array(strtolower((string) parse_url($src, PHP_URL_SCHEME)), ['http', 'https'], true)) $images[] = $src;
                        }
                    @endphp
                    @if(count($images))<div class="media">@foreach($images as $src)<img src="{{ $src }}" alt="貼文圖片" loading="lazy" referrerpolicy="no-referrer">@endforeach</div>@endif
                    @if($post['url'])<a class="post-link" href="{{ $post['url'] }}" target="_blank" rel="noopener noreferrer">查看 Facebook 原文 ↗</a>@endif
                </article>
            @empty
                <div class="empty"><strong>{{ $query !== '' ? '找不到符合的貼文' : '這個月沒有貼文' }}</strong>{{ $query !== '' ? '試試其他關鍵字，或切換月份。' : '選擇其他月份，繼續翻閱吧。' }}</div>
            @endforelse
            </div>
            @if($posts->lastPage() > 1)
                @php
                    $current = min($posts->currentPage(), $posts->lastPage());
                    $start = max(1, min($current - 2, $posts->lastPage() - 4));
                    $end = min($posts->lastPage(), $start + 4);
                @endphp
                <nav class="pagination" aria-label="貼文分頁">
                    @if($posts->previousPageUrl())<a href="{{ $posts->previousPageUrl() }}">← 上一頁</a>@endif
                    @if($start > 1)<a href="{{ $posts->url(1) }}">1</a>@if($start > 2)<span class="dots">…</span>@endif @endif
                    @for($number = $start; $number <= $end; $number++)
                        @if($number === $posts->currentPage())<span class="current" aria-current="page">{{ $number }}</span>@else<a href="{{ $posts->url($number) }}">{{ $number }}</a>@endif
                    @endfor
                    @if($end < $posts->lastPage()) @if($end < $posts->lastPage() - 1)<span class="dots">…</span>@endif<a href="{{ $posts->url($posts->lastPage()) }}">{{ $posts->lastPage() }}</a>@endif
                    @if($posts->nextPageUrl())<a href="{{ $posts->nextPageUrl() }}">下一頁 →</a>@endif
                </nav>
            @endif
        </section>
    </div>
</main>
<script>
    (() => {
        const searchForm = document.querySelector('.search');
        const searchType = searchForm.elements.search_type;
        const tagLogic = searchForm.querySelector('.tag-logic-control');
        const syncTagLogic = () => { tagLogic.hidden = searchType.value !== 'tag'; };
        searchType.addEventListener('change', syncTagLogic);
        syncTagLogic();
        const list = document.getElementById('post-list');
        const buttons = document.querySelectorAll('[data-view]');
        document.addEventListener('click', event => {
            document.querySelectorAll('.tag-editor[open]').forEach(editor => {
                if (!editor.contains(event.target)) editor.open = false;
            });
        });
        function setView(view) {
            list.classList.toggle('grid', view === 'grid' || view === 'grid-2');
            list.classList.toggle('cols-2', view === 'grid-2');
            buttons.forEach(button => button.setAttribute('aria-pressed', String(button.dataset.view === view)));
        }
        try { const saved = localStorage.getItem('fb-post-view'); setView(['grid', 'grid-2'].includes(saved) ? saved : 'list'); } catch (_) { setView('list'); }
        buttons.forEach(button => button.addEventListener('click', () => {
            setView(button.dataset.view);
            try { localStorage.setItem('fb-post-view', button.dataset.view); } catch (_) {}
        }));
        async function saveTags(form, tags) {
            const status = form.querySelector('.tag-status');
            const button = form.querySelector('button');
            const post = form.closest('.post');
            const error = post.querySelector('.tag-error');
            const removeButtons = post.querySelectorAll('.tag-remove');
            error.textContent = '';
            status.textContent = '儲存中…';
            button.disabled = true;
            removeButtons.forEach(item => item.disabled = true);
            try {
                const response = await fetch(form.action, {method: 'POST', headers: {'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': form.elements._token.value}, body: JSON.stringify({post_id: form.dataset.postId, tags})});
                if (!response.ok) throw new Error('儲存失敗，請檢查標籤長度或稍後再試。');
                const result = await response.json();
                form.elements.tags.value = result.tags.join(', ');
                const list = post.querySelector('.tag-list');
                list.replaceChildren(...result.tags.map(tag => {
                    const chip = document.createElement('span'); chip.className = 'tag-chip';
                    const name = document.createElement('span'); name.className = 'tag-name'; name.textContent = tag;
                    const remove = document.createElement('button'); remove.type = 'button'; remove.className = 'tag-remove'; remove.setAttribute('aria-label', '刪除標籤 ' + tag); remove.textContent = '×';
                    chip.append(name, remove); return chip;
                }));
                status.textContent = '已儲存';
            } catch (_) { status.textContent = '儲存失敗，請檢查標籤長度或稍後再試。'; error.textContent = '標籤儲存失敗，請稍後再試。'; }
            finally { button.disabled = false; post.querySelectorAll('.tag-remove').forEach(item => item.disabled = false); }
        }
        document.querySelectorAll('.tag-form').forEach(form => form.addEventListener('submit', event => {
            event.preventDefault();
            saveTags(form, form.elements.tags.value.split(/[,，\n]/).map(tag => tag.trim()).filter(Boolean));
        }));
        list.addEventListener('click', event => {
            const remove = event.target.closest('.tag-remove');
            if (!remove || remove.disabled) return;
            const post = remove.closest('.post');
            const form = post.querySelector('.tag-form');
            const chip = remove.closest('.tag-chip');
            const tags = Array.from(post.querySelectorAll('.tag-chip')).filter(item => item !== chip).map(item => item.querySelector('.tag-name').textContent);
            if (form) saveTags(form, tags);
        });
        const bulk = document.getElementById('bulk-tags');
        try { const message = sessionStorage.getItem('fb-post-month-bulk-status'); if (message) { bulk.querySelector('.bulk-status').textContent = message; sessionStorage.removeItem('fb-post-month-bulk-status'); } } catch (_) {}
        bulk.addEventListener('submit', async event => {
            event.preventDefault();
            const scope = event.submitter?.value, operation = event.submitter?.dataset.operation;
            if (!['page', 'all'].includes(scope)) return;
            const tags = bulk.elements.tags.value.split(/[,，\n]/).map(tag => tag.trim()).filter(Boolean), status = bulk.querySelector('.bulk-status');
            if (!tags.length) { status.textContent = '請輸入標籤。'; return; }
            const buttons = bulk.querySelectorAll('button'); buttons.forEach(button => button.disabled = true); status.textContent = '儲存中…';
            try {
                const url = new URL(bulk.action, location.href); url.search = location.search; url.searchParams.set('month', {{ Illuminate\Support\Js::from($month) }}); url.searchParams.set('tag_multi', '1');
                const response = await fetch(url, {method: 'POST', headers: {'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': bulk.elements._token.value}, body: JSON.stringify({scope, operation, source: 'month', tags})});
                if (!response.ok) throw new Error('save failed');
                const result = await response.json(), message = `已為 ${result.count} 篇貼文${operation === 'remove' ? '刪除' : '新增'}標籤。`;
                try { sessionStorage.setItem('fb-post-month-bulk-status', message); location.reload(); } catch (_) { status.textContent = message + ' 請重新整理頁面以更新標籤。'; }
            } catch (_) { status.textContent = '儲存失敗，請檢查標籤後重試。'; }
            finally { buttons.forEach(button => button.disabled = false); }
        });
    })();
</script>
</body>
</html>
