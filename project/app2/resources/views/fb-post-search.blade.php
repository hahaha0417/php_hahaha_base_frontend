<!doctype html>
<html lang="zh-Hant">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>搜尋所有貼文 · FB 幹話集</title>
    <link rel="icon" type="image/png" href="{{ asset('iTW_icon.png') }}">
    <style>
        :root{color-scheme:dark;--muted:#a2a9b7;--accent:#a8bfff;--border:#363b46}*{box-sizing:border-box}body{margin:0;background:radial-gradient(ellipse at 50% -20%,#313947,#15181e 40%,#0c0d10 80%) fixed;color:#f2f4f9;font-family:system-ui,-apple-system,"Microsoft JhengHei",sans-serif}a{color:var(--accent);text-decoration:none}.top{background:linear-gradient(#292d35,#171a20);border-bottom:1px solid var(--border);padding:18px 24px;font-weight:750;display:flex;align-items:center;gap:12px;color:#f2f4f9}.logo{display:grid;place-items:center;width:36px;height:36px;border-radius:11px;background:linear-gradient(145deg,#86aaff,#355bd0);font-size:22px}.shell{max-width:1200px;margin:auto;padding:40px 24px 70px}.eyebrow{color:var(--accent);font-size:12px;font-weight:800;letter-spacing:.14em}h1{font-size:34px;margin:10px 0}.intro,.count{color:var(--muted);line-height:1.6}.filters,.post,.empty{border:1px solid var(--border);border-radius:16px;background:linear-gradient(150deg,#282c34,#1a1d23 45%,#15171c);box-shadow:inset 0 1px #ffffff12,0 12px 30px #0004}.filters{display:grid;grid-template-columns:130px minmax(180px,2fr) repeat(2,minmax(140px,1fr)) auto;gap:12px;align-items:end;padding:20px;margin:28px 0}label{display:block;font-size:12px;color:var(--muted);font-weight:700}input,select{display:block;width:100%;margin-top:8px;padding:11px;border:1px solid #454b57;border-radius:9px;background:#12151a;color:#f2f4f9;font:inherit}button{padding:11px 20px;border:0;border-radius:9px;background:linear-gradient(#7194ed,#4369c9);color:#fff;font:inherit;font-weight:700;cursor:pointer}.error{color:#ffb4b4}.results{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px}.post{padding:22px;min-width:0}.date{color:#a8bfff;font-size:13px;font-weight:700}.text{white-space:pre-wrap;overflow-wrap:anywhere;line-height:1.8;margin:14px 0}.tags{display:flex;flex-wrap:wrap;gap:6px}.tag{border:1px solid #445b91;background:#253658;color:#bdd0ff;border-radius:99px;padding:3px 9px;font-size:12px}.highlight{background:#f3cc58;color:#1b1b18;border-radius:3px}.links{display:flex;flex-wrap:wrap;gap:16px;margin-top:16px;font-size:13px;font-weight:700}.media{display:grid;grid-template-columns:repeat(auto-fit,minmax(120px,1fr));gap:8px;margin-top:12px}.media img{width:100%;max-height:300px;object-fit:contain;background:#101216;border-radius:10px}.empty{grid-column:1/-1;padding:50px;text-align:center;color:var(--muted)}.pagination{display:flex;align-items:center;justify-content:center;gap:18px;margin-top:24px;color:var(--muted);font-size:14px}.pagination a{padding:9px 12px;border:1px solid var(--border);border-radius:8px}a:focus-visible,button:focus-visible,input:focus-visible,select:focus-visible{outline:2px solid #a9bfff;outline-offset:2px}@media(max-width:900px){.filters{grid-template-columns:repeat(2,minmax(0,1fr))}.filters button{grid-column:1/-1}}@media(max-width:600px){.shell{padding:28px 16px}.results{grid-template-columns:1fr}.filters{grid-template-columns:1fr}.filters button{grid-column:auto}}
        .view-controls{display:flex;justify-content:flex-end;align-items:center;gap:6px;margin-bottom:16px;color:var(--muted);font-size:13px}.view-controls button{padding:7px 12px;border:1px solid var(--border);background:#242831;color:#c0c7d3;font-size:13px}.view-controls button[aria-pressed="true"]{background:#3d5da8;border-color:#7798eb;color:#fff}.results.cols-1{grid-template-columns:1fr}.results.cols-2{grid-template-columns:repeat(2,minmax(0,1fr))}.results.cols-4{grid-template-columns:repeat(4,minmax(0,1fr))}@media(max-width:900px){.results.cols-4{grid-template-columns:repeat(2,minmax(0,1fr))}}@media(max-width:600px){.results.cols-2,.results.cols-4{grid-template-columns:1fr}}
        .back-button{display:inline-flex;align-items:center;padding:10px 15px;border-radius:9px;font-size:13px;font-weight:700}button,.back-button,.pagination a{background:linear-gradient(180deg,#626770,#42464d);border:1px solid #777d87;color:#fff;box-shadow:inset 0 1px 0 #ffffff30,0 4px 12px #0005}.view-controls button[aria-pressed="true"]{background:linear-gradient(180deg,#9299a4,#666d77);border-color:#c1c6cd;color:#fff}.view-controls button[aria-pressed="false"]{background:linear-gradient(180deg,#555a63,#383c43);border-color:#686e78;color:#e4e7eb}button:hover,.back-button:hover,.pagination a:hover{background:linear-gradient(180deg,#858b95,#5a606a);border-color:#aeb5bf;color:#fff}
        .pagination{flex-wrap:wrap;gap:6px}.pagination a,.pagination .current,.pagination .dots{min-width:38px;padding:9px 11px;text-align:center;border-radius:8px}.pagination .current{background:#9299a4;border:1px solid #c1c6cd;color:#fff;font-weight:700}.pagination .dots{color:var(--muted)}
        .post-head{display:flex;align-items:flex-start;justify-content:space-between;gap:12px}.tag-editor{position:relative}.tag-editor summary{list-style:none;cursor:pointer;padding:6px 9px;border:1px solid #777d87;border-radius:8px;background:linear-gradient(#626770,#42464d);color:#fff;font-size:12px;white-space:nowrap}.tag-editor summary::-webkit-details-marker{display:none}.tag-form{position:absolute;z-index:2;right:0;top:34px;width:min(280px,80vw);padding:14px;border:1px solid #495269;border-radius:10px;background:#242933;box-shadow:0 12px 24px #000a}.tag-form input{font-size:13px}.tag-form button{margin-top:8px;padding:7px 13px;font-size:12px}.tag-status,.tag-error{display:block;margin-top:6px;font-size:12px;color:#c8d5fb}.tag-error{color:#ffadad}.tag-error:empty{display:none}.tag{display:inline-flex;align-items:center;gap:5px}.tag-remove{padding:0 2px;border:0;background:none;box-shadow:none;color:#c4d3fa;font-size:15px;line-height:1;cursor:pointer}.tag-remove:hover{background:none;color:#fff}.tag-remove:disabled{opacity:.5;cursor:wait}
        .bulk-tags{display:flex;align-items:end;gap:10px;flex-wrap:wrap;padding:16px 20px;margin:0 0 18px;border:1px solid var(--border);border-radius:12px;background:#20242c}.bulk-tags label{flex:1;min-width:200px}.bulk-tags button{padding:10px 14px}.bulk-status{width:100%;color:#c8d5fb;font-size:13px}.bulk-status:empty{display:none}
        .bulk-tags label{flex:0 0 100%}
        @media(min-width:901px){.filters{grid-template-columns:130px 175px minmax(180px,2fr) repeat(2,minmax(140px,1fr)) auto}}
        .tag-logic-control[hidden]{display:none!important}@media(min-width:901px){.filters:not(:has(.tag-logic-control:not([hidden]))){grid-template-columns:130px minmax(180px,2fr) repeat(2,minmax(140px,1fr)) auto}}
        .top .brand-link{display:inline-flex;align-items:center;gap:12px;color:inherit}
    </style>
</head>
<body>
<header class="top"><a class="brand-link" href="{{ route('fb-post.index') }}"><span class="logo" aria-hidden="true">f</span><span>FB 幹話集</span></a></header>
<main class="shell">
    <div class="eyebrow">SEARCH THE ARCHIVE</div><h1>搜尋所有貼文</h1><p class="intro">跨月份搜尋貼文內容或標籤，也可以指定日期範圍。</p><a class="back-button" href="{{ url('/') }}">← 返回首頁</a> <a class="back-button" href="{{ route('fb-post.index') }}">← 返回貼文列表</a>
    <form class="filters" method="get" action="{{ route('fb-post.search') }}" role="search">
        <input type="hidden" name="tag_multi" value="1">
        <label>搜尋項目<select name="search_type"><option value="post" @selected($searchType === 'post')>貼文</option><option value="tag" @selected($searchType === 'tag')>標籤</option></select></label>
        <label class="tag-logic-control" @if($searchType !== 'tag') hidden @endif>標籤搜尋條件<select name="tag_logic"><option value="or" @selected($tagLogic === 'or')>任一標籤（OR）</option><option value="and" @selected($tagLogic === 'and')>所有標籤（AND）</option></select></label>
        <label>關鍵字<input type="search" name="q" value="{{ $query }}" placeholder="標籤可用逗號分隔"></label>
        <label>開始日期<input type="date" name="date_from" value="{{ $from }}"></label>
        <label>結束日期<input type="date" name="date_to" value="{{ $to }}"></label>
        <button type="submit">搜尋</button>
    </form>
    @if($errors->any())<p class="error">請確認日期格式正確，結束日期不可早於開始日期。</p>@endif
    <p class="count">找到 {{ $posts->total() }} 篇貼文</p>
    <form class="bulk-tags" id="bulk-tags" action="{{ route('fb-post.bulk-tags') }}" method="post">
        @csrf
        <label>批次標籤（以逗號分隔）<input name="tags" placeholder="例如：生活, 回憶" maxlength="1500" required></label>
        <button type="submit" name="scope" value="page" data-operation="add" {{ $posts->count() ? '' : 'disabled' }}>本頁全部貼標（{{ $posts->count() }} 篇）</button>
        <button type="submit" name="scope" value="all" data-operation="add" {{ $posts->total() ? '' : 'disabled' }}>所有搜尋結果貼標（{{ $posts->total() }} 篇）</button>
        <button type="submit" name="scope" value="page" data-operation="remove" {{ $posts->count() ? '' : 'disabled' }}>本頁全部刪除標籤（{{ $posts->count() }} 篇）</button>
        <button type="submit" name="scope" value="all" data-operation="remove" {{ $posts->total() ? '' : 'disabled' }}>所有搜尋結果刪除標籤（{{ $posts->total() }} 篇）</button>
        <span class="bulk-status" role="status"></span>
    </form>
    <div class="view-controls" role="group" aria-label="搜尋結果版面"><span>顯示方式</span><button type="button" data-columns="1" aria-pressed="false">單欄</button><button type="button" data-columns="2" aria-pressed="true">兩欄</button><button type="button" data-columns="4" aria-pressed="false">四欄</button></div>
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
    <div class="results cols-2" id="search-results">
        @forelse($posts as $post)
            <article class="post">
                <div class="post-head"><div class="date">{{ $post['date'] ? str_replace('T', ' ', substr($post['date'], 0, 16)) : '日期不詳' }}</div>
                    @if(preg_match('/^[0-9_]+$/', $post['id']))
                        <details class="tag-editor"><summary>＋ 標籤</summary><form class="tag-form" action="{{ route('fb-post.tags') }}" method="post" data-post-id="{{ $post['id'] }}">@csrf<label>標籤（以逗號分隔）<input name="tags" value="{{ implode(', ', $tags[$post['id']] ?? []) }}" placeholder="例如：生活, 回憶" maxlength="1500"></label><button type="submit">儲存</button><span class="tag-status" role="status"></span></form></details>
                    @endif
                </div>
                @if($post['text'] !== '')<div class="text">{!! $highlight($post['text'], $searchType === 'post') !!}</div>@endif
                <div class="tags">@foreach(($tags[$post['id']] ?? []) as $tag)<span class="tag"><span class="tag-name">{!! $highlight($tag, $searchType === 'tag') !!}</span><button type="button" class="tag-remove" aria-label="刪除標籤 {{ $tag }}">×</button></span>@endforeach</div><div class="tag-error" role="status"></div>
                @php
                    $images = [];
                    foreach ($post['media'] as $item) {
                        $src = is_array($item) ? ($item['media']['image']['src'] ?? '') : '';
                        if (is_string($src) && in_array(strtolower((string) parse_url($src, PHP_URL_SCHEME)), ['http', 'https'], true)) $images[] = $src;
                    }
                @endphp
                @if(count($images))<div class="media">@foreach($images as $src)<img src="{{ $src }}" alt="貼文圖片" loading="lazy" referrerpolicy="no-referrer">@endforeach</div>@endif
                <div class="links">@if($post['url'])<a href="{{ $post['url'] }}" target="_blank" rel="noopener noreferrer">Facebook 原文 ↗</a>@endif @if(preg_match('/^\d{4}-\d{2}/', $post['date']))<a href="{{ route('fb-post.index', ['month' => substr($post['date'], 0, 7)]) }}">查看該月貼文 →</a>@endif</div>
            </article>
        @empty
            <div class="empty">找不到符合條件的貼文，請調整搜尋條件。</div>
        @endforelse
    </div>
    @if($posts->lastPage() > 1)
        @php
            $current = min($posts->currentPage(), $posts->lastPage());
            $start = max(1, min($current - 2, $posts->lastPage() - 4));
            $end = min($posts->lastPage(), $start + 4);
        @endphp
        <nav class="pagination" aria-label="搜尋結果分頁">
            @if($posts->previousPageUrl())<a href="{{ $posts->previousPageUrl() }}">← 上一頁</a>@endif
            @if($start > 1)<a href="{{ $posts->url(1) }}">1</a>@if($start > 2)<span class="dots">…</span>@endif @endif
            @for($number = $start; $number <= $end; $number++)
                @if($number === $posts->currentPage())<span class="current" aria-current="page">{{ $number }}</span>@else<a href="{{ $posts->url($number) }}">{{ $number }}</a>@endif
            @endfor
            @if($end < $posts->lastPage()) @if($end < $posts->lastPage() - 1)<span class="dots">…</span>@endif<a href="{{ $posts->url($posts->lastPage()) }}">{{ $posts->lastPage() }}</a>@endif
            @if($posts->nextPageUrl())<a href="{{ $posts->nextPageUrl() }}">下一頁 →</a>@endif
        </nav>
    @endif
</main>
<script>
    (() => {
        const searchForm = document.querySelector('.filters');
        const searchType = searchForm.elements.search_type;
        const tagLogic = searchForm.querySelector('.tag-logic-control');
        const syncTagLogic = () => { tagLogic.hidden = searchType.value !== 'tag'; };
        searchType.addEventListener('change', syncTagLogic);
        syncTagLogic();
        const results = document.getElementById('search-results');
        const buttons = document.querySelectorAll('[data-columns]');
        function setColumns(columns) {
            if (!['1', '2', '4'].includes(columns)) columns = '2';
            results.classList.remove('cols-1', 'cols-2', 'cols-4');
            results.classList.add('cols-' + columns);
            buttons.forEach(button => button.setAttribute('aria-pressed', String(button.dataset.columns === columns)));
        }
        try { setColumns(localStorage.getItem('fb-post-search-columns') || '2'); } catch (_) { setColumns('2'); }
        buttons.forEach(button => button.addEventListener('click', () => {
            setColumns(button.dataset.columns);
            try { localStorage.setItem('fb-post-search-columns', button.dataset.columns); } catch (_) {}
        }));
        document.addEventListener('click', event => {
            document.querySelectorAll('.tag-editor[open]').forEach(editor => { if (!editor.contains(event.target)) editor.open = false; });
        });
        async function saveTags(form, tags) {
            const post = form.closest('.post'), status = form.querySelector('.tag-status'), error = post.querySelector('.tag-error'), button = form.querySelector('button');
            status.textContent = '儲存中…'; error.textContent = ''; button.disabled = true;
            post.querySelectorAll('.tag-remove').forEach(item => item.disabled = true);
            try {
                const response = await fetch(form.action, {method: 'POST', headers: {'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': form.elements._token.value}, body: JSON.stringify({post_id: form.dataset.postId, tags})});
                if (!response.ok) throw new Error('save failed');
                const result = await response.json();
                form.elements.tags.value = result.tags.join(', ');
                post.querySelector('.tags').replaceChildren(...result.tags.map(tag => {
                    const chip = document.createElement('span'); chip.className = 'tag';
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
        results.addEventListener('click', event => {
            const remove = event.target.closest('.tag-remove');
            if (!remove || remove.disabled) return;
            const post = remove.closest('.post'), form = post.querySelector('.tag-form'), chip = remove.closest('.tag');
            const tags = Array.from(post.querySelectorAll('.tag')).filter(item => item !== chip).map(item => item.querySelector('.tag-name').textContent);
            if (form) saveTags(form, tags);
        });
        const bulk = document.getElementById('bulk-tags');
        try { const message = sessionStorage.getItem('fb-post-bulk-status'); if (message) { bulk.querySelector('.bulk-status').textContent = message; sessionStorage.removeItem('fb-post-bulk-status'); } } catch (_) {}
        bulk.addEventListener('submit', async event => {
            event.preventDefault();
            const scope = event.submitter?.value;
            const operation = event.submitter?.dataset.operation;
            if (!['page', 'all'].includes(scope)) return;
            const tags = bulk.elements.tags.value.split(/[,，\n]/).map(tag => tag.trim()).filter(Boolean);
            const status = bulk.querySelector('.bulk-status');
            if (!tags.length) { status.textContent = '請輸入標籤。'; return; }
            const buttons = bulk.querySelectorAll('button');
            buttons.forEach(button => button.disabled = true);
            status.textContent = '儲存中…';
            try {
                const url = new URL(bulk.action, location.href); url.search = location.search; url.searchParams.set('tag_multi', '1');
                const response = await fetch(url, {method: 'POST', headers: {'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': bulk.elements._token.value}, body: JSON.stringify({scope, operation, tags})});
                if (!response.ok) throw new Error('save failed');
                const result = await response.json();
                const message = `已為 ${result.count} 篇貼文${operation === 'remove' ? '刪除' : '新增'}標籤。`;
                try { sessionStorage.setItem('fb-post-bulk-status', message); location.reload(); }
                catch (_) { status.textContent = message + ' 請重新整理頁面以更新標籤。'; }
            } catch (_) { status.textContent = '儲存失敗，請檢查標籤或日期條件後重試。'; }
            finally { buttons.forEach(button => button.disabled = false); }
        });
    })();
</script>
</body>
</html>
