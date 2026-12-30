<!doctype html>
<html lang="zh-Hant">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>貼文日曆 · FB 幹話集</title>
    <link rel="icon" type="image/png" href="{{ asset('iTW_icon.png') }}">
    <style>
        :root{color-scheme:dark;--ink:#f2f4f9;--muted:#a2a9b7;--accent:#a8bfff;--border:#363b46}*{box-sizing:border-box}body{margin:0;background:radial-gradient(ellipse at 50% -20%,#313947,#15181e 40%,#0c0d10 80%) fixed;color:var(--ink);font-family:system-ui,-apple-system,"Microsoft JhengHei",sans-serif}a{color:inherit;text-decoration:none}.top{background:linear-gradient(#292d35,#171a20);border-bottom:1px solid var(--border)}.top-inner{max-width:1100px;margin:auto;padding:18px 24px;display:flex;align-items:center;gap:12px;font-weight:750}.logo{width:36px;height:36px;display:grid;place-items:center;border-radius:11px;background:linear-gradient(145deg,#86aaff,#355bd0);font-size:22px}.shell{max-width:1100px;margin:auto;padding:46px 24px 80px}.eyebrow{color:var(--accent);font-size:12px;font-weight:800;letter-spacing:.14em}h1{font-size:36px;margin:10px 0}.intro{color:var(--muted);line-height:1.7}.layout{display:grid;grid-template-columns:235px minmax(0,1fr);gap:28px;margin-top:35px}.panel,.card,.empty{border:1px solid var(--border);border-radius:16px;background:linear-gradient(150deg,#282c34,#1a1d23 45%,#15171c);box-shadow:inset 0 1px #ffffff12,0 12px 30px #0004}.panel{padding:20px;align-self:start}.panel h2{font-size:14px;margin:0 0 16px}label{display:block;color:var(--muted);font-size:12px;font-weight:700;margin-bottom:8px}select{width:100%;padding:11px;border:1px solid #454b57;border-radius:9px;background:#12151a;color:var(--ink);font:inherit}button{width:100%;margin-top:10px;padding:11px;border:0;border-radius:9px;background:linear-gradient(#7194ed,#4369c9);color:white;font:inherit;font-weight:700;cursor:pointer}.back{display:inline-block;color:var(--accent);font-size:13px;font-weight:700;margin-top:20px}.head{display:flex;justify-content:space-between;align-items:center;gap:12px;margin-bottom:26px}.head h2{font-size:25px;margin:0}.head p{color:var(--muted);font-size:13px;margin:6px 0 0}.nav{display:flex;gap:8px}.nav a,.nav span{padding:9px 12px;border:1px solid var(--border);border-radius:9px;background:linear-gradient(#30343d,#1d2026);font-size:13px;white-space:nowrap}.nav span{opacity:.4}.timeline{border-left:1px solid #495263;margin-left:17px;padding-left:30px}.day{position:relative;margin-bottom:30px}.day:before{content:"";position:absolute;top:8px;left:-36px;width:11px;height:11px;border-radius:50%;background:#9bb4ff;box-shadow:0 0 0 5px #28344c}.day-title{display:flex;align-items:baseline;gap:10px;margin:0 0 12px;font-size:18px}.day-title span{color:var(--muted);font-size:12px;font-weight:400}.card{padding:20px;margin-bottom:12px}.time{color:var(--accent);font-size:13px;font-weight:700}.text{white-space:pre-wrap;overflow-wrap:anywhere;line-height:1.8;margin-top:10px}.media{display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:8px;margin-top:14px}.media img{width:100%;max-height:400px;object-fit:contain;background:#101216;border-radius:10px}.link{display:inline-block;color:var(--accent);font-size:13px;font-weight:700;margin-top:16px}.empty{padding:50px 20px;text-align:center;color:var(--muted)}a:focus-visible,button:focus-visible,select:focus-visible{outline:2px solid #a9bfff;outline-offset:2px}@media(max-width:700px){.shell{padding:30px 16px 60px}h1{font-size:30px}.layout{grid-template-columns:1fr;gap:24px;margin-top:24px}.head h2{font-size:21px}.timeline{margin-left:8px;padding-left:23px}.day:before{left:-29px}.top-inner{padding:15px 18px}}
        .calendar-scroll{overflow-x:auto;border:1px solid var(--border);border-radius:14px;background:#14171c}.calendar{display:grid;grid-template-columns:repeat(7,minmax(115px,1fr));min-width:805px;gap:1px;background:var(--border)}.weekday{padding:12px 8px;text-align:center;background:#222630;color:var(--muted);font-size:13px;font-weight:700}.calendar-day{min-height:140px;padding:9px;background:#191c22;min-width:0}.calendar-day.blank{background:#121419}.day-number{display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;font-size:13px;font-weight:700}.day-count{font-size:11px;font-weight:400;color:var(--muted)}.calendar-post{margin:0 0 6px;border:1px solid #414b60;border-radius:7px;background:#252d3c;font-size:12px;overflow:hidden}.calendar-post summary{padding:7px;cursor:pointer;list-style:none;overflow-wrap:anywhere}.calendar-post summary::-webkit-details-marker{display:none}.calendar-post summary::before{content:'▸ ';color:var(--accent)}.calendar-post[open] summary::before{content:'▾ '}.calendar-post .post-body{padding:0 7px 8px}.calendar-post .text{font-size:12px}.calendar-post .media{grid-template-columns:minmax(0,1fr)}.calendar-post .link{margin-top:8px}.calendar-hint{color:var(--muted);font-size:12px;margin:12px 0}.unplaced{margin-top:20px}.unplaced h3{font-size:15px}
        .top-inner,.shell{max-width:none}.shell{width:100%;padding:32px 24px 48px}.layout{grid-template-columns:200px minmax(0,1fr);gap:22px;margin-top:24px}.calendar-day{min-height:160px}@media(max-width:700px){.shell{padding:24px 16px 40px}.layout{grid-template-columns:1fr}}
        .calendar-post{position:relative;overflow:visible}.calendar-post-content>summary{padding-right:52px}.calendar-post-content[open]>summary::before{content:'▾ '}.calendar-tag-editor{position:absolute;right:3px;top:3px;z-index:3}.calendar-post .calendar-tag-editor>summary{padding:3px 4px;border:1px solid #556381;border-radius:5px;color:#bdd0ff;background:#28334a;font-size:11px;white-space:nowrap}.calendar-post .calendar-tag-editor>summary::before{content:none}.calendar-tag-form{position:absolute;right:0;top:27px;width:230px;padding:12px;border:1px solid #556381;border-radius:9px;background:#242933;box-shadow:0 8px 22px #000a}.calendar-tag-form label{font-size:12px}.calendar-tag-form input{display:block;width:100%;margin-top:7px;padding:8px;border:1px solid #545f72;border-radius:7px;background:#12151a;color:var(--ink);font:inherit}.calendar-tag-form button{width:auto;margin-top:8px;padding:6px 12px;font-size:12px}.tag-status{display:block;margin-top:5px;color:#c8d5fb;font-size:11px}.calendar-tag-list{display:flex;flex-wrap:wrap;gap:4px;padding:0 6px 6px}.calendar-tag-list:empty{display:none}.tag-chip{border:1px solid #445b91;background:#253658;color:#bdd0ff;border-radius:99px;padding:2px 6px;font-size:11px;overflow-wrap:anywhere}
        .calendar-post-content[open] .post-preview{display:none}
        .tag-chip{display:inline-flex;align-items:center;gap:4px}.tag-chip .tag-remove{width:auto;margin:0;padding:0 2px;border:0;background:none;color:#c4d3fa;font-size:14px;line-height:1}.tag-remove:hover{color:#fff}.tag-remove:disabled{opacity:.5;cursor:wait}.tag-error{padding:0 6px;color:#ffadad;font-size:11px}.tag-error:empty{display:none}
        .calendar-search{display:flex;gap:8px;margin-bottom:18px}.calendar-search select{width:auto;flex:none}.calendar-search input{min-width:0;flex:1;padding:10px 12px;border:1px solid #454b57;border-radius:9px;background:#12151a;color:var(--ink);font:inherit}.calendar-search button{width:auto;margin:0;padding:10px 18px}.highlight{background:#f3cc58;color:#1b1b18;border-radius:3px;padding:0 1px}.no-results{margin:0 0 16px;color:var(--muted);font-size:13px}@media(max-width:440px){.calendar-search{flex-wrap:wrap}.calendar-search input{flex-basis:50%}}
        .calendar-search .show-all{display:flex;align-items:center;gap:6px;margin:0;white-space:nowrap;color:var(--ink);font-size:13px}.calendar-search .show-all input{flex:none;width:auto;min-width:0;accent-color:#8eacff}.calendar-post.match{border-color:#f3cc58;box-shadow:0 0 0 1px #f3cc58;background:#3b3728}@media(max-width:700px){.calendar-search{flex-wrap:wrap}}
        .back{display:flex;justify-content:center;align-items:center;margin-top:10px;padding:10px 12px;border-radius:9px;text-align:center}.panel button,.calendar-search button,.calendar-tag-form button,.nav a,.back,.calendar-post .calendar-tag-editor>summary{background:linear-gradient(180deg,#626770,#42464d);border:1px solid #777d87;color:#fff;box-shadow:inset 0 1px 0 #ffffff30,0 4px 12px #0005}.panel button:hover,.calendar-search button:hover,.calendar-tag-form button:hover,.nav a:hover,.back:hover,.calendar-post .calendar-tag-editor>summary:hover{background:linear-gradient(180deg,#858b95,#5a606a);border-color:#aeb5bf;color:#fff}
        .bulk-tags{display:flex;align-items:end;gap:10px;flex-wrap:wrap;padding:16px;margin:0 0 18px;border:1px solid var(--border);border-radius:12px;background:#20242c}.bulk-tags label{flex:1 1 220px;margin:0}.bulk-tags input{display:block;width:100%;margin-top:8px;padding:10px;border:1px solid #454b57;border-radius:9px;background:#12151a;color:var(--ink);font:inherit}.bulk-tags button{width:auto;margin:0;padding:10px 14px;background:linear-gradient(#626770,#42464d);border:1px solid #777d87;font-size:13px}.bulk-status{width:100%;color:#c8d5fb;font-size:13px}.bulk-status:empty{display:none}
        .brand-link{display:inline-flex;align-items:center;gap:12px}
    </style>
</head>
<body>
<header class="top"><div class="top-inner"><a class="brand-link" href="{{ route('fb-post.index') }}"><span class="logo" aria-hidden="true">f</span><span>FB 幹話集</span></a></div></header>
<main class="shell">
    <div class="eyebrow">THE POST CALENDAR</div><h1>貼文日曆</h1><p class="intro">按日期翻閱這個月的貼文。</p>
    <div class="layout">
        <aside class="panel">
            <h2>瀏覽封存</h2>
            <form method="get" action="{{ route('fb-post.calendar') }}">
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
            <a class="back" href="{{ url('/') }}">← 返回首頁</a>
            <a class="back" href="{{ route('fb-post.index', ['month' => $month]) }}">← 返回貼文列表</a>
            <a class="back" href="{{ route('fb-post.search') }}">搜尋所有貼文 →</a>
        </aside>
        <section aria-label="貼文日曆">
            <div class="head"><div><h2>{{ $month ? str_replace('-', ' 年 ', $month).' 月' : '貼文封存' }}</h2><p>@if($query !== '')符合 {{ $matchCount }} 篇・顯示 {{ count($posts) }} 篇@else 顯示 {{ count($posts) }} 篇貼文 @endif</p></div>
                <nav class="nav" aria-label="切換月份">
                    @if($previous)<a href="{{ route('fb-post.calendar', ['month' => $previous]) }}">← 上個月</a>@else<span>← 上個月</span>@endif
                    @if($next)<a href="{{ route('fb-post.calendar', ['month' => $next]) }}">下個月 →</a>@else<span>下個月 →</span>@endif
                </nav>
            </div>
            <form class="calendar-search" method="get" action="{{ route('fb-post.calendar') }}" role="search">
                <input type="hidden" name="month" value="{{ $month }}">
                <input type="hidden" name="tag_multi" value="1">
                <select name="search_type" aria-label="搜尋項目"><option value="post" @selected($searchType === 'post')>貼文</option><option value="tag" @selected($searchType === 'tag')>標籤</option></select>
                <span class="tag-logic-control" @if($searchType !== 'tag') hidden @endif><select name="tag_logic" aria-label="標籤搜尋條件"><option value="or" @selected($tagLogic === 'or')>任一標籤（OR）</option><option value="and" @selected($tagLogic === 'and')>所有標籤（AND）</option></select></span>
                <input type="search" name="q" value="{{ $query }}" placeholder="標籤可用逗號分隔" aria-label="搜尋關鍵字"><label class="show-all"><input type="checkbox" name="show_all" value="1" @checked($showAll)> 同時顯示未符合項目</label><button type="submit">搜尋</button>
            </form>
            @if($query !== '' && $matchCount === 0)<p class="no-results">找不到符合的貼文，請試試其他關鍵字。</p>@endif
            <form class="bulk-tags" id="calendar-bulk-tags" action="{{ route('fb-post.bulk-tags') }}" method="post">
                @csrf
                <label>批次標籤（以逗號分隔）<input name="tags" placeholder="例如：生活, 回憶" maxlength="1500" required></label>
                <button type="submit" data-operation="add" {{ count($posts) ? '' : 'disabled' }}>為顯示的 {{ count($posts) }} 篇新增標籤</button>
                <button type="submit" data-operation="remove" {{ count($posts) ? '' : 'disabled' }}>從顯示的 {{ count($posts) }} 篇刪除標籤</button>
                <span class="bulk-status" role="status"></span>
            </form>
            @if($month)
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
                    $firstDay = \Carbon\CarbonImmutable::createFromFormat('!Y-m-d', $month.'-01');
                    $groups = collect($posts)->groupBy(fn ($post) => substr($post['date'], 0, 10));
                    $offset = $firstDay->dayOfWeek;
                    $cells = (int) (ceil(($offset + $firstDay->daysInMonth) / 7) * 7);
                    $unplaced = collect($posts)->filter(function ($post) use ($month, $firstDay) {
                        $date = substr($post['date'], 0, 10);
                        return ! preg_match('/^'.preg_quote($month, '/').'-(\d{2})$/', $date, $matches) || (int) $matches[1] < 1 || (int) $matches[1] > $firstDay->daysInMonth;
                    });
                @endphp
                <div class="calendar-scroll"><div class="calendar" aria-label="{{ $month }} 月曆">
                    @foreach(['日', '一', '二', '三', '四', '五', '六'] as $weekday)<div class="weekday">{{ $weekday }}</div>@endforeach
                    @for($cell = 0; $cell < $cells; $cell++)
                        @php $dayNumber = $cell - $offset + 1; @endphp
                        @if($dayNumber < 1 || $dayNumber > $firstDay->daysInMonth)
                            <div class="calendar-day blank" aria-hidden="true"></div>
                        @else
                            @php $date = $month.'-'.str_pad((string) $dayNumber, 2, '0', STR_PAD_LEFT); $dayPosts = $groups->get($date, collect()); @endphp
                            <section class="calendar-day" aria-label="{{ $date }}"><div class="day-number">{{ $dayNumber }} @if($dayPosts->count())<span class="day-count">{{ $dayPosts->count() }} 篇</span>@endif</div>
                                @foreach($dayPosts as $post)
                                    @include('fb-post-calendar-item', ['post' => $post])
                                @endforeach
                            </section>
                        @endif
                    @endfor
                </div></div>
                <p class="calendar-hint">點選貼文展開內容；小螢幕可左右滑動日曆。</p>
                @if($unplaced->count())<div class="unplaced"><h3>日期不在當月或日期不詳</h3>@foreach($unplaced as $post) @include('fb-post-calendar-item', ['post' => $post]) @endforeach</div>@endif
            @else
                <div class="empty">沒有可瀏覽的月份。</div>
            @endif
        </section>
    </div>
</main>
<script>
    const searchForm = document.querySelector('.calendar-search');
    const searchType = searchForm.elements.search_type;
    const tagLogic = searchForm.querySelector('.tag-logic-control');
    const syncTagLogic = () => { tagLogic.hidden = searchType.value !== 'tag'; };
    searchType.addEventListener('change', syncTagLogic);
    syncTagLogic();
    const bulk = document.getElementById('calendar-bulk-tags');
    try { const message = sessionStorage.getItem('calendar-bulk-status'); if (message) { bulk.querySelector('.bulk-status').textContent = message; sessionStorage.removeItem('calendar-bulk-status'); } } catch (_) {}
    bulk.addEventListener('submit', async event => {
        event.preventDefault();
        const operation = event.submitter?.dataset.operation;
        if (!['add', 'remove'].includes(operation)) return;
        const tags = bulk.elements.tags.value.split(/[,，\n]/).map(tag => tag.trim()).filter(Boolean);
        const status = bulk.querySelector('.bulk-status');
        if (!tags.length) { status.textContent = '請輸入標籤。'; return; }
        const buttons = bulk.querySelectorAll('button');
        buttons.forEach(button => button.disabled = true);
        status.textContent = '儲存中…';
        try {
            const url = new URL(bulk.action, location.href);
            url.search = location.search;
            url.searchParams.set('month', {{ Illuminate\Support\Js::from($month) }});
            url.searchParams.set('tag_multi', '1');
            const response = await fetch(url, {method: 'POST', headers: {'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': bulk.elements._token.value}, body: JSON.stringify({scope: 'all', operation, source: 'month', tags})});
            if (!response.ok) throw new Error('save failed');
            const result = await response.json();
            const message = `已為 ${result.count} 篇貼文${operation === 'remove' ? '刪除' : '新增'}標籤。`;
            try { sessionStorage.setItem('calendar-bulk-status', message); location.reload(); } catch (_) { status.textContent = message + ' 請重新整理頁面以更新標籤。'; }
        } catch (_) { status.textContent = '儲存失敗，請檢查標籤後重試。'; }
        finally { buttons.forEach(button => button.disabled = false); }
    });
    document.addEventListener('click', event => {
        document.querySelectorAll('.calendar-tag-editor[open]').forEach(editor => {
            if (!editor.contains(event.target)) editor.open = false;
        });
    });
    async function saveCalendarTags(form, tags) {
        const status = form.querySelector('.tag-status');
        const button = form.querySelector('button');
        const post = form.closest('.calendar-post');
        const error = post.querySelector('.tag-error');
        error.textContent = '';
        status.textContent = '儲存中…';
        button.disabled = true;
        post.querySelectorAll('.tag-remove').forEach(item => item.disabled = true);
        try {
            const response = await fetch(form.action, {method: 'POST', headers: {'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': form.elements._token.value}, body: JSON.stringify({post_id: form.dataset.postId, tags})});
            if (!response.ok) throw new Error('save failed');
            const result = await response.json();
            form.elements.tags.value = result.tags.join(', ');
            const list = post.querySelector('.calendar-tag-list');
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
    document.querySelectorAll('.calendar-tag-form').forEach(form => form.addEventListener('submit', event => {
        event.preventDefault();
        saveCalendarTags(form, form.elements.tags.value.split(/[,，\n]/).map(tag => tag.trim()).filter(Boolean));
    }));
    document.addEventListener('click', event => {
        const remove = event.target.closest('.tag-remove');
        if (!remove || remove.disabled) return;
        const post = remove.closest('.calendar-post');
        const form = post.querySelector('.calendar-tag-form');
        const chip = remove.closest('.tag-chip');
        const tags = Array.from(post.querySelectorAll('.tag-chip')).filter(item => item !== chip).map(item => item.querySelector('.tag-name').textContent);
        if (form) saveCalendarTags(form, tags);
    });
</script>
</body>
</html>
