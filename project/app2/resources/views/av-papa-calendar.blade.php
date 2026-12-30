<!doctype html>
<html lang="zh-Hant">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>貼文日曆 · AV陪伴史</title>
    <link rel="icon" type="image/png" href="{{ asset('iTW_icon.png') }}">
    <style>
        :root{color-scheme:dark;--ink:#f2f4f9;--muted:#a2a9b7;--accent:#a8bfff;--border:#363b46}*{box-sizing:border-box}body{margin:0;background:radial-gradient(ellipse at 50% -20%,#313947,#15181e 40%,#0c0d10 80%) fixed;color:var(--ink);font-family:system-ui,-apple-system,"Microsoft JhengHei",sans-serif}a{color:inherit;text-decoration:none}.top{background:linear-gradient(#292d35,#171a20);border-bottom:1px solid var(--border)}.top-inner{max-width:1100px;margin:auto;padding:18px 24px;display:flex;align-items:center;gap:12px;font-weight:750}.logo{width:36px;height:36px;display:grid;place-items:center;border-radius:11px;background:linear-gradient(145deg,#86aaff,#355bd0);font-size:22px}.shell{max-width:1100px;margin:auto;padding:46px 24px 80px}.eyebrow{color:var(--accent);font-size:12px;font-weight:800;letter-spacing:.14em}h1{font-size:36px;margin:10px 0}.intro{color:var(--muted);line-height:1.7}.layout{display:grid;grid-template-columns:235px minmax(0,1fr);gap:28px;margin-top:35px}.panel,.card,.empty{border:1px solid var(--border);border-radius:16px;background:linear-gradient(150deg,#282c34,#1a1d23 45%,#15171c);box-shadow:inset 0 1px #ffffff12,0 12px 30px #0004}.panel{padding:20px;align-self:start}.panel h2{font-size:14px;margin:0 0 16px}label{display:block;color:var(--muted);font-size:12px;font-weight:700;margin-bottom:8px}select{width:100%;padding:11px;border:1px solid #454b57;border-radius:9px;background:#12151a;color:var(--ink);font:inherit}button{width:100%;margin-top:10px;padding:11px;border:0;border-radius:9px;background:linear-gradient(#7194ed,#4369c9);color:white;font:inherit;font-weight:700;cursor:pointer}.back{display:inline-block;color:var(--accent);font-size:13px;font-weight:700;margin-top:20px}.head{display:flex;justify-content:space-between;align-items:center;gap:12px;margin-bottom:26px}.head h2{font-size:25px;margin:0}.head p{color:var(--muted);font-size:13px;margin:6px 0 0}.nav{display:flex;gap:8px}.nav a,.nav span{padding:9px 12px;border:1px solid var(--border);border-radius:9px;background:linear-gradient(#30343d,#1d2026);font-size:13px;white-space:nowrap}.nav span{opacity:.4}.timeline{border-left:1px solid #495263;margin-left:17px;padding-left:30px}.day{position:relative;margin-bottom:30px}.day:before{content:"";position:absolute;top:8px;left:-36px;width:11px;height:11px;border-radius:50%;background:#9bb4ff;box-shadow:0 0 0 5px #28344c}.day-title{display:flex;align-items:baseline;gap:10px;margin:0 0 12px;font-size:18px}.day-title span{color:var(--muted);font-size:12px;font-weight:400}.card{padding:20px;margin-bottom:12px}.time{color:var(--accent);font-size:13px;font-weight:700}.text{white-space:pre-wrap;overflow-wrap:anywhere;line-height:1.8;margin-top:10px}.media{display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:8px;margin-top:14px}.media img{width:100%;max-height:400px;object-fit:contain;background:#101216;border-radius:10px}.link{display:inline-block;color:var(--accent);font-size:13px;font-weight:700;margin-top:16px}.empty{padding:50px 20px;text-align:center;color:var(--muted)}a:focus-visible,button:focus-visible,select:focus-visible{outline:2px solid #a9bfff;outline-offset:2px}@media(max-width:700px){.shell{padding:30px 16px 60px}h1{font-size:30px}.layout{grid-template-columns:1fr;gap:24px;margin-top:24px}.head h2{font-size:21px}.timeline{margin-left:8px;padding-left:23px}.day:before{left:-29px}.top-inner{padding:15px 18px}}
        .calendar-scroll{overflow-x:auto;border:1px solid var(--border);border-radius:14px;background:#14171c}.calendar{display:grid;grid-template-columns:repeat(7,minmax(115px,1fr));min-width:805px;gap:1px;background:var(--border)}.weekday{padding:12px 8px;text-align:center;background:#222630;color:var(--muted);font-size:13px;font-weight:700}.calendar-day{min-height:140px;padding:9px;background:#191c22;min-width:0}.calendar-day.blank{background:#121419}.day-number{display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;font-size:13px;font-weight:700}.day-count{font-size:11px;font-weight:400;color:var(--muted)}.calendar-post{margin:0 0 6px;border:1px solid #414b60;border-radius:7px;background:#252d3c;font-size:12px;overflow:hidden}.calendar-post summary{padding:7px;cursor:pointer;list-style:none;overflow-wrap:anywhere}.calendar-post summary::-webkit-details-marker{display:none}.calendar-post summary::before{content:'▸ ';color:var(--accent)}.calendar-post[open] summary::before{content:'▾ '}.calendar-post .post-body{padding:0 7px 8px}.calendar-post .text{font-size:12px}.calendar-post .media{grid-template-columns:minmax(0,1fr)}.calendar-post .link{margin-top:8px}.calendar-hint{color:var(--muted);font-size:12px;margin:12px 0}.unplaced{margin-top:20px}.unplaced h3{font-size:15px}
        .top-inner,.shell{max-width:none}.shell{width:100%;padding:32px 24px 48px}.layout{grid-template-columns:200px minmax(0,1fr);gap:22px;margin-top:24px}.calendar-day{min-height:160px}@media(max-width:700px){.shell{padding:24px 16px 40px}.layout{grid-template-columns:1fr}}
        .calendar-post{position:relative;overflow:visible}.calendar-post-content>summary{padding-right:52px}.calendar-post-content[open]>summary::before{content:'▾ '}.calendar-tag-editor{position:absolute;right:3px;top:3px;z-index:3}.calendar-post .calendar-tag-editor>summary{padding:3px 4px;border:1px solid #556381;border-radius:5px;color:#bdd0ff;background:#28334a;font-size:11px;white-space:nowrap}.calendar-post .calendar-tag-editor>summary::before{content:none}.calendar-tag-form{position:absolute;right:0;top:27px;width:230px;padding:12px;border:1px solid #556381;border-radius:9px;background:#242933;box-shadow:0 8px 22px #000a}.calendar-tag-form label{font-size:12px}.calendar-tag-form input{display:block;width:100%;margin-top:7px;padding:8px;border:1px solid #545f72;border-radius:7px;background:#12151a;color:var(--ink);font:inherit}.calendar-tag-form button{width:auto;margin-top:8px;padding:6px 12px;font-size:12px}.tag-status{display:block;margin-top:5px;color:#c8d5fb;font-size:11px}.calendar-tag-list{display:flex;flex-wrap:wrap;gap:4px;padding:0 6px 6px}.calendar-tag-list:empty{display:none}.tag-chip{border:1px solid #445b91;background:#253658;color:#bdd0ff;border-radius:99px;padding:2px 6px;font-size:11px;overflow-wrap:anywhere}
        .tag-chip{display:inline-flex;align-items:center;gap:4px}.tag-chip .tag-remove{width:auto;margin:0;padding:0 2px;border:0;background:none;color:#c4d3fa;font-size:14px;line-height:1}.tag-remove:hover{color:#fff}.tag-remove:disabled{opacity:.5;cursor:wait}.tag-error{padding:0 6px;color:#ffadad;font-size:11px}.tag-error:empty{display:none}
        .calendar-search{display:flex;gap:8px;margin-bottom:18px}.calendar-search select{width:auto;flex:none}.calendar-search input{min-width:0;flex:1;padding:10px 12px;border:1px solid #454b57;border-radius:9px;background:#12151a;color:var(--ink);font:inherit}.calendar-search button{width:auto;margin:0;padding:10px 18px}.highlight{background:#f3cc58;color:#1b1b18;border-radius:3px;padding:0 1px}.no-results{margin:0 0 16px;color:var(--muted);font-size:13px}@media(max-width:440px){.calendar-search{flex-wrap:wrap}.calendar-search input{flex-basis:50%}}
        .calendar-search .show-all{display:flex;align-items:center;gap:6px;margin:0;white-space:nowrap;color:var(--ink);font-size:13px}.calendar-search .show-all input{flex:none;width:auto;min-width:0;accent-color:#8eacff}.calendar-post.match{border-color:#f3cc58;box-shadow:0 0 0 1px #f3cc58;background:#3b3728}@media(max-width:700px){.calendar-search{flex-wrap:wrap}}
        .back{display:flex;justify-content:center;align-items:center;margin-top:10px;padding:10px 12px;border-radius:9px;text-align:center}.panel button,.calendar-search button,.calendar-tag-form button,.nav a,.back,.calendar-post .calendar-tag-editor>summary{background:linear-gradient(180deg,#626770,#42464d);border:1px solid #777d87;color:#fff;box-shadow:inset 0 1px 0 #ffffff30,0 4px 12px #0005}.panel button:hover,.calendar-search button:hover,.calendar-tag-form button:hover,.nav a:hover,.back:hover,.calendar-post .calendar-tag-editor>summary:hover{background:linear-gradient(180deg,#858b95,#5a606a);border-color:#aeb5bf;color:#fff}
        .bulk-tags{display:flex;align-items:end;gap:10px;flex-wrap:wrap;padding:16px;margin:0 0 18px;border:1px solid var(--border);border-radius:12px;background:#20242c}.bulk-tags label{flex:1 1 220px;margin:0}.bulk-tags input{display:block;width:100%;margin-top:8px;padding:10px;border:1px solid #454b57;border-radius:9px;background:#12151a;color:var(--ink);font:inherit}.bulk-tags button{width:auto;margin:0;padding:10px 14px;background:linear-gradient(#626770,#42464d);border:1px solid #777d87;font-size:13px}.bulk-status{width:100%;color:#c8d5fb;font-size:13px}.bulk-status:empty{display:none}
        .av-form{padding:18px;margin-bottom:18px;border:1px solid var(--border);border-radius:12px;background:#20242c}.av-form label{margin-top:12px}.av-form input,.av-form textarea{display:block;width:100%;margin-top:6px;padding:10px;border:1px solid #454b57;border-radius:9px;background:#12151a;color:var(--ink);font:inherit}.av-form textarea{min-height:80px;resize:vertical}.av-form button{width:auto;padding:10px 18px;background:linear-gradient(#626770,#42464d);border:1px solid #777d87}.av-notice{color:#c8d5fb}.av-errors{color:#ffadad}
        .calendar-post-content[open] .post-preview{display:none}
        .av-open{width:auto;padding:10px 18px;margin:0 0 18px;background:linear-gradient(#626770,#42464d);border:1px solid #777d87}.av-dialog{width:min(560px,calc(100% - 32px));max-height:90vh;overflow:auto;padding:0;border:1px solid #596171;border-radius:14px;background:#20242c;color:var(--ink)}.av-dialog::backdrop{background:#000b}.av-form{margin:0;border:0}.av-dialog-head{display:flex;align-items:center;justify-content:space-between}.av-dialog-head h2{margin:0;font-size:20px}.av-dialog-head button{width:auto;margin:0;padding:5px 10px}.av-record-actions{display:flex;gap:4px;padding:5px 6px 0}.av-record-actions form{margin:0}.av-record-actions button{width:auto;margin:0;padding:3px 6px;background:#424b5c;border:1px solid #66748e;font-size:11px}.av-record-actions .av-delete button{background:#65383d;border-color:#a86c72}.av-record-actions+.calendar-tag-editor{top:3px}
        .day-filter-controls{display:flex;gap:4px;margin:0 0 7px}.day-filter,.day-filter-type{min-width:0;padding:6px;border:1px solid #454b57;border-radius:7px;background:#12151a;color:var(--ink);font:inherit;font-size:12px}.day-filter{width:0;flex:1}.day-filter-type{width:auto;flex:none;padding:6px 2px}.day-filter:focus-visible,.day-filter-type:focus-visible{outline:2px solid #a9bfff;outline-offset:2px}.day-filter-status{margin:0 0 7px;color:var(--muted);font-size:11px}.day-filter-status:empty{display:none}
        .display-mode{display:flex;align-items:center;gap:8px;margin:0 0 14px;color:var(--muted);font-size:13px}.display-mode label{margin:0;font-size:13px}.display-mode select{width:auto;padding:7px 10px;font-size:13px}.day-expand{margin:2px 0 0;padding:6px;background:#353c49;border:1px solid #596579;font-size:11px}.day-expand:hover{background:#485466}
        .local-highlight{background:#ffe06a;color:#171717;border-radius:2px}
        .calendar-post.match .post-body,.calendar-post.local-match .post-body{background:#3d3826;border:1px solid #d9b75c;border-radius:7px;padding:8px;margin:0 6px 8px}
        .day-bulk{margin:0 0 7px;font-size:11px}.day-bulk summary{cursor:pointer;color:#bdd0ff}.day-bulk input{width:100%;min-width:0;margin:5px 0;padding:6px;border:1px solid #454b57;border-radius:6px;background:#12151a;color:var(--ink);font:inherit}.day-bulk button{width:auto;margin:2px 4px 2px 0;padding:5px 7px;border:1px solid #777d87;background:#42464d;font-size:11px}.day-bulk-status{display:block;margin-top:4px;color:#c8d5fb;overflow-wrap:anywhere}.day-bulk-status:empty{display:none}
        .day-tag-logic{width:100%;margin:0 0 7px;padding:5px;border:1px solid #454b57;border-radius:7px;background:#12151a;color:var(--ink);font-size:11px}
        .day-tag-logic[hidden]{display:none!important}
        .brand-link{display:inline-flex;align-items:center;gap:12px}
    </style>
</head>
<body>
@php $calendarRoute = 'av-papa.calendar'; @endphp
<header class="top"><div class="top-inner"><a class="brand-link" href="{{ route('av-papa.calendar') }}"><span class="logo" aria-hidden="true">AV</span><span>AV陪伴史</span></a></div></header>
<main class="shell">
    <div class="eyebrow">THE POST CALENDAR</div><h1>貼文日曆</h1><p class="intro">按日期翻閱這個月的貼文。</p>
    <div class="layout">
        <aside class="panel">
            <h2>瀏覽封存</h2>
            <form method="get" action="{{ route($calendarRoute) }}">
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
            <a class="back" href="/">← 返回首頁</a>
        </aside>
        <section aria-label="貼文日曆">
                <button type="button" class="av-open" id="av-add">＋ AV</button>
                <dialog class="av-dialog" id="av-dialog">
                  <div class="av-form">
                    <div class="av-dialog-head"><h2 id="av-dialog-title">新增 AV陪伴史</h2><button type="button" id="av-close" aria-label="關閉">✕</button></div>
                    @if($errors->any())<div class="av-errors" role="alert">{{ $errors->first() }}</div>@endif
                    <form action="{{ route('av-papa.store') }}" method="post" id="av-record-form" data-store="{{ route('av-papa.store') }}">
                        @csrf
                        <input type="hidden" name="_method" value="POST">
                        <input type="hidden" name="edit_action" value="{{ old('edit_action') }}">
                        <label>日期<input type="date" name="date" value="{{ old('date', now()->format('Y-m-d')) }}" required></label>
                        <label>標題<input name="title" value="{{ old('title') }}" maxlength="200" required></label>
                        <label>內容<textarea name="content" maxlength="20000">{{ old('content') }}</textarea></label>
                        <label>備註<textarea name="note" maxlength="20000">{{ old('note') }}</textarea></label>
                        <button type="submit" id="av-submit">新增紀錄</button>
                    </form>
                  </div>
                </dialog>
                @if(session('av_status'))<p class="av-notice" role="status">{{ session('av_status') }}</p>@endif
            <div class="head"><div><h2>{{ $month ? str_replace('-', ' 年 ', $month).' 月' : '貼文封存' }}</h2><p id="calendar-display-count">@if($query !== '')符合 {{ $matchCount }} 篇・顯示 {{ count($posts) }} 篇@else 顯示 {{ count($posts) }} 篇貼文 @endif</p></div>
                <nav class="nav" aria-label="切換月份">
                    @if($previous)<a href="{{ route($calendarRoute, ['month' => $previous]) }}">← 上個月</a>@else<span>← 上個月</span>@endif
                    @if($next)<a href="{{ route($calendarRoute, ['month' => $next]) }}">下個月 →</a>@else<span>下個月 →</span>@endif
                </nav>
            </div>
            <form class="calendar-search" method="get" action="{{ route($calendarRoute) }}" role="search">
                <input type="hidden" name="month" value="{{ $month }}">
                <select name="source" aria-label="搜尋來源"><option value="all" @selected($source === 'all')>FB 和 AV</option><option value="fb" @selected($source === 'fb')>FB</option><option value="av" @selected($source === 'av')>AV</option></select>
                <select name="search_type" aria-label="搜尋項目"><option value="post" @selected($searchType === 'post')>貼文內容</option><option value="tag" @selected($searchType === 'tag')>標籤</option></select>
                <span class="tag-logic-control" @if($searchType !== 'tag') hidden @endif><select name="tag_logic" aria-label="標籤搜尋條件"><option value="or" @selected($tagLogic === 'or')>任一標籤（OR）</option><option value="and" @selected($tagLogic === 'and')>所有標籤（AND）</option></select></span>
                <input type="search" name="q" value="{{ $query }}" placeholder="標籤可用逗號分隔" aria-label="搜尋關鍵字"><label class="show-all"><input type="checkbox" name="show_all" value="1" @checked($showAll)> 同時顯示未符合項目</label><button type="submit">搜尋</button>
            </form>
            <div class="display-mode"><label for="calendar-display">顯示方式</label><select id="calendar-display"><option value="all">全部顯示</option><option value="one">各顯示一個（可展開）</option><option value="one-each">FB 和 AV 各顯示一個（可展開）</option><option value="fb">顯示 FB 貼文</option><option value="av">顯示 AV 紀錄</option></select></div>
            @if($query !== '' && $matchCount === 0)<p class="no-results">找不到符合的貼文，請試試其他關鍵字。</p>@endif
            <form class="bulk-tags" id="calendar-bulk-tags" action="{{ route('av-papa.bulk-tags') }}" method="post">
                @csrf
                <label>批次標籤（以逗號分隔）<input name="tags" placeholder="例如：生活, 回憶" maxlength="1500" required></label>
                @php $fbCount = collect($posts)->where('source', 'fb')->count(); $avCount = count($posts) - $fbCount; @endphp
                <button type="submit" data-source="av" data-operation="add" {{ $avCount ? '' : 'disabled' }}>AV {{ $avCount }} 篇新增標籤</button>
                <button type="submit" data-source="av" data-operation="remove" {{ $avCount ? '' : 'disabled' }}>AV {{ $avCount }} 篇刪除標籤</button>
                <button type="submit" data-source="fb" data-operation="add" {{ $fbCount ? '' : 'disabled' }}>FB {{ $fbCount }} 篇新增標籤</button>
                <button type="submit" data-source="fb" data-operation="remove" {{ $fbCount ? '' : 'disabled' }}>FB {{ $fbCount }} 篇刪除標籤</button>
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
                                @if($dayPosts->count())
                                    <div class="day-filter-controls">
                                        <select class="day-filter-type" aria-label="{{ $date }} 的搜尋範圍"><option value="all">全部</option><option value="post">貼文</option><option value="tag">標籤</option></select>
                                        <input type="search" class="day-filter" aria-label="搜尋 {{ $date }} 的貼文和標籤" placeholder="標籤用逗號分隔">
                                    </div>
                                    <select class="day-tag-logic" aria-label="{{ $date }} 的多標籤搜尋條件" hidden><option value="or">任一標籤（OR）</option><option value="and">所有標籤（AND）</option></select>
                                    <p class="day-filter-status" role="status"></p>
                                    <details class="day-bulk">
                                        <summary>批次標籤（顯示的貼文）</summary>
                                        <label>標籤（逗號分隔）<input type="text" class="day-bulk-input" maxlength="1500" placeholder="輸入標籤"></label>
                                        <button type="button" data-day-operation="add">新增</button><button type="button" data-day-operation="remove">刪除</button>
                                        <span class="day-bulk-status" role="status"></span>
                                    </details>
                                @endif
                                @foreach($dayPosts as $post)
                                    @if(($post['source'] ?? '') === 'fb')
                                        @include('av-papa-fb-item', ['post' => $post, 'tags' => [$post['id'] => $post['tags']]])
                                    @else
                                        @include('av-papa-calendar-item', ['post' => $post])
                                    @endif
                                @endforeach
                                @if($dayPosts->count() > 1)<button type="button" class="day-expand" aria-expanded="false" hidden>展開更多</button>@endif
                            </section>
                        @endif
                    @endfor
                </div></div>
                <p class="calendar-hint">點選貼文展開內容；小螢幕可左右滑動日曆。</p>
                @if($unplaced->count())<div class="unplaced"><h3>日期不在當月或日期不詳</h3>@foreach($unplaced as $post) @if(($post['source'] ?? '') === 'fb') @include('av-papa-fb-item', ['post' => $post, 'tags' => [$post['id'] => $post['tags']]]) @else @include('av-papa-calendar-item', ['post' => $post]) @endif @endforeach</div>@endif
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
    const avDialog = document.getElementById('av-dialog');
    const avForm = document.getElementById('av-record-form');
    const avTitle = document.getElementById('av-dialog-title');
    const avSubmit = document.getElementById('av-submit');
    function openAvForm(edit) {
        avForm.action = edit ? edit.dataset.action : avForm.dataset.store;
        avForm.elements._method.value = edit ? 'PUT' : 'POST';
        avForm.elements.edit_action.value = edit ? edit.dataset.action : '';
        avForm.elements.date.value = edit ? edit.dataset.date : {{ Illuminate\Support\Js::from(now()->format('Y-m-d')) }};
        for (const field of ['title', 'content', 'note']) avForm.elements[field].value = edit ? edit.dataset[field] : '';
        avTitle.textContent = edit ? '編輯 AV陪伴史' : '新增 AV陪伴史';
        avSubmit.textContent = edit ? '儲存修改' : '新增紀錄';
        avDialog.showModal();
    }
    document.getElementById('av-add').addEventListener('click', () => openAvForm(null));
    document.getElementById('av-close').addEventListener('click', () => avDialog.close());
    document.querySelectorAll('.av-edit').forEach(button => button.addEventListener('click', () => openAvForm(button)));
    document.querySelectorAll('.av-delete').forEach(form => form.addEventListener('submit', event => { if (!confirm('確定刪除這筆 AV陪伴史紀錄？')) event.preventDefault(); }));
    @if($errors->any())
        if (avForm.elements.edit_action.value) { avForm.action = avForm.elements.edit_action.value; avForm.elements._method.value = 'PUT'; avTitle.textContent = '編輯 AV陪伴史'; avSubmit.textContent = '儲存修改'; }
        avDialog.showModal();
    @endif
    const bulk = document.getElementById('calendar-bulk-tags');
    const calendarDisplay = document.getElementById('calendar-display');
    const bulkButtons = Array.from(bulk.querySelectorAll('button'));
    bulkButtons.forEach(button => { button.dataset.initiallyDisabled = String(button.disabled); });
    function refreshDisplayCount() {
        const count = document.querySelectorAll('.calendar-post:not([hidden])').length;
        const matched = {{ Illuminate\Support\Js::from($query !== '' ? $matchCount : null) }};
        document.getElementById('calendar-display-count').textContent = matched === null ? `顯示 ${count} 篇貼文` : `符合 ${matched} 篇・目前顯示 ${count} 篇`;
    }
    function highlightLocal(target, terms) {
        const text = target.textContent;
        const lower = text.toLocaleLowerCase();
        let matches = [];
        terms.forEach(query => { for (let start = 0, index; (index = lower.indexOf(query, start)) !== -1; start = index + query.length) matches.push([index, index + query.length]); });
        if (!matches.length) return;
        matches.sort((a, b) => a[0] - b[0] || b[1] - a[1]);
        matches = matches.reduce((merged, current) => { const last = merged[merged.length - 1]; if (last && current[0] <= last[1]) last[1] = Math.max(last[1], current[1]); else merged.push(current); return merged; }, []);
        const walker = document.createTreeWalker(target, NodeFilter.SHOW_TEXT);
        const nodes = [];
        let node, offset = 0;
        while ((node = walker.nextNode())) { nodes.push({node, start: offset, end: offset + node.data.length}); offset += node.data.length; }
        nodes.forEach(({node, start, end}) => {
            const overlaps = matches.filter(([from, to]) => from < end && to > start);
            if (!overlaps.length) return;
            const fragment = document.createDocumentFragment();
            let position = 0;
            overlaps.forEach(([from, to]) => {
                const left = Math.max(from, start) - start, right = Math.min(to, end) - start;
                fragment.append(document.createTextNode(node.data.slice(position, left)));
                const mark = document.createElement('mark'); mark.className = 'local-highlight'; mark.textContent = node.data.slice(left, right); fragment.append(mark);
                position = right;
            });
            fragment.append(document.createTextNode(node.data.slice(position)));
            node.replaceWith(fragment);
        });
    }
    function filterDay(day) {
        const input = day.querySelector('.day-filter');
        if (!input) return;
        const query = input.value.trim().toLocaleLowerCase();
        const type = day.querySelector('.day-filter-type').value;
        const terms = type === 'post' ? (query ? [query] : []) : query.split(/[,，]+/).map(term => term.trim()).filter(Boolean);
        const logic = day.querySelector('.day-tag-logic').value;
        const posts = Array.from(day.querySelectorAll('.calendar-post'));
        let matched = 0, visible = 0;
        const sourceCounts = {fb: 0, av: 0};
        const expanded = day.dataset.expanded === 'true';
        posts.forEach(post => {
            post.querySelectorAll('mark.local-highlight').forEach(mark => { const parent = mark.parentNode; mark.replaceWith(...mark.childNodes); parent.normalize(); });
            const content = post.querySelector('.calendar-post-content')?.textContent || '';
            const tags = Array.from(post.querySelectorAll('.tag-name')).map(tag => tag.textContent.toLocaleLowerCase());
            const contentLower = content.toLocaleLowerCase();
            const source = post.dataset.source;
            const sourceMatches = !['fb', 'av'].includes(calendarDisplay.value) || calendarDisplay.value === source;
            const termMatches = terms.map(term => (type !== 'tag' && contentLower.includes(term)) || (type !== 'post' && tags.some(tag => tag.includes(term))));
            const match = sourceMatches && (!query || (termMatches.length > 0 && (logic === 'and' && type === 'tag' ? termMatches.every(Boolean) : termMatches.some(Boolean))));
            post.classList.toggle('local-match', !!query && match);
            if (match && query) {
                if (type !== 'tag') post.querySelectorAll('.calendar-post-content .time, .post-preview, .av-post-preview, .post-body .text').forEach(target => highlightLocal(target, terms));
                if (type !== 'post') post.querySelectorAll('.tag-name').forEach(target => highlightLocal(target, terms));
            }
            if (match) matched++;
            if (match) sourceCounts[source]++;
            const collapsed = !expanded && ((calendarDisplay.value === 'one' && matched > 1) || (calendarDisplay.value === 'one-each' && sourceCounts[source] > 1));
            post.hidden = !match || collapsed;
            if (!post.hidden) visible++;
        });
        day.querySelector('.day-count').textContent = `${matched} 篇`;
        day.querySelector('.day-filter-status').textContent = query && !matched ? '找不到符合的貼文或標籤。' : '';
        const expand = day.querySelector('.day-expand');
        if (expand) {
            const collapsedCount = calendarDisplay.value === 'one' ? Math.max(0, matched - 1) : calendarDisplay.value === 'one-each' ? Math.max(0, sourceCounts.fb - 1) + Math.max(0, sourceCounts.av - 1) : 0;
            expand.hidden = collapsedCount === 0;
            expand.setAttribute('aria-expanded', String(expanded));
            expand.textContent = expanded ? '收合' : `展開其餘 ${matched - visible} 篇`;
        }
        refreshDisplayCount();
    }
    function syncLocalFilters() {
        const active = Array.from(document.querySelectorAll('.day-filter')).some(input => input.value.trim());
        bulkButtons.forEach(button => { button.disabled = active || button.dataset.initiallyDisabled === 'true' || (['fb', 'av'].includes(calendarDisplay.value) && button.dataset.source !== calendarDisplay.value); });
        const status = bulk.querySelector('.bulk-status');
        if (active) status.textContent = '清除當日快速搜尋後，才能批次處理目前月份的搜尋結果。';
        else if (status.textContent.startsWith('清除當日快速搜尋後')) status.textContent = '';
    }
    document.querySelectorAll('.day-filter').forEach(input => input.addEventListener('input', () => {
        filterDay(input.closest('.calendar-day'));
        syncLocalFilters();
    }));
    document.querySelectorAll('.day-filter-type').forEach(select => {
        const day = select.closest('.calendar-day');
        const syncDayTagLogic = () => { day.querySelector('.day-tag-logic').hidden = select.value !== 'tag'; };
        select.addEventListener('change', () => { syncDayTagLogic(); filterDay(day); });
        syncDayTagLogic();
    });
    document.querySelectorAll('.day-tag-logic').forEach(select => select.addEventListener('change', () => filterDay(select.closest('.calendar-day'))));
    document.querySelectorAll('.day-bulk').forEach(panel => panel.addEventListener('click', async event => {
        const action = event.target.closest('[data-day-operation]');
        if (!action || action.disabled) return;
        const day = panel.closest('.calendar-day'), date = day.getAttribute('aria-label');
        const tags = Array.from(new Set(panel.querySelector('.day-bulk-input').value.split(/[,，\n]/).map(tag => tag.trim()).filter(Boolean)));
        const status = panel.querySelector('.day-bulk-status');
        if (!tags.length) { status.textContent = '請輸入標籤。'; return; }
        const posts = Array.from(day.querySelectorAll('.calendar-post')).filter(post => !post.hidden && post.querySelector('.calendar-tag-form'));
        if (!posts.length) { status.textContent = '目前沒有可處理的貼文。'; return; }
        const buttons = panel.querySelectorAll('button'); buttons.forEach(button => button.disabled = true);
        status.textContent = '儲存中…';
        const reports = [];
        try {
            for (const source of ['fb', 'av']) {
                const selected = posts.filter(post => post.dataset.source === source);
                if (!selected.length) continue;
                const url = new URL(source === 'fb' ? {{ Illuminate\Support\Js::from(route('fb-post.bulk-tags')) }} : {{ Illuminate\Support\Js::from(route('av-papa.bulk-tags')) }}, location.href);
                url.searchParams.set('month', date.slice(0, 7));
                const operation = action.dataset.dayOperation;
                try {
                    const response = await fetch(url, {method: 'POST', headers: {'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': {{ Illuminate\Support\Js::from(csrf_token()) }}}, body: JSON.stringify({scope: 'ids', source: 'day', day: date, ids: selected.map(post => post.dataset.postId), operation, tags})});
                    if (!response.ok) throw new Error('save failed');
                    const result = await response.json();
                    selected.forEach(post => {
                        const form = post.querySelector('.calendar-tag-form'), list = post.querySelector('.calendar-tag-list');
                        const current = Array.from(list.querySelectorAll('.tag-name')).map(item => item.textContent);
                        const updated = operation === 'remove' ? current.filter(tag => !tags.includes(tag)) : Array.from(new Set([...current, ...tags]));
                        form.elements.tags.value = form.dataset.mode === 'add' ? '' : updated.join(', ');
                        list.replaceChildren(...updated.map(tag => {
                            const chip = document.createElement('span'); chip.className = 'tag-chip';
                            const name = document.createElement('span'); name.className = 'tag-name'; name.textContent = tag;
                            const remove = document.createElement('button'); remove.type = 'button'; remove.className = 'tag-remove'; remove.setAttribute('aria-label', '刪除標籤 ' + tag); remove.textContent = '×';
                            chip.append(name, remove); return chip;
                        }));
                    });
                    reports.push(`${source.toUpperCase()}：${result.count} 篇已處理`);
                } catch (_) { reports.push(`${source.toUpperCase()}：儲存失敗，請重試`); }
            }
            filterDay(day);
            status.textContent = reports.join('；');
        } finally { buttons.forEach(button => button.disabled = false); }
    }));
    document.querySelectorAll('.day-expand').forEach(button => button.addEventListener('click', () => {
        const day = button.closest('.calendar-day');
        day.dataset.expanded = String(day.dataset.expanded !== 'true');
        filterDay(day);
    }));
    function filterUnplaced() {
        document.querySelectorAll('.unplaced .calendar-post').forEach(post => {
            post.hidden = ['fb', 'av'].includes(calendarDisplay.value) && post.dataset.source !== calendarDisplay.value;
        });
        document.querySelectorAll('.unplaced').forEach(section => { section.hidden = !section.querySelector('.calendar-post:not([hidden])'); });
        refreshDisplayCount();
    }
    calendarDisplay.addEventListener('change', () => {
        document.querySelectorAll('.calendar-day').forEach(day => { day.dataset.expanded = 'false'; filterDay(day); });
        filterUnplaced();
        syncLocalFilters();
        try { localStorage.setItem('av-calendar-display', calendarDisplay.value); } catch (_) {}
    });
    try { const saved = localStorage.getItem('av-calendar-display'); if (['one', 'one-each', 'fb', 'av'].includes(saved)) calendarDisplay.value = saved; } catch (_) {}
    document.querySelectorAll('.calendar-day').forEach(filterDay);
    filterUnplaced();
    syncLocalFilters();
    try { const message = sessionStorage.getItem('calendar-bulk-status'); if (message) { bulk.querySelector('.bulk-status').textContent = message; sessionStorage.removeItem('calendar-bulk-status'); } } catch (_) {}
    bulk.addEventListener('submit', async event => {
        event.preventDefault();
        const operation = event.submitter?.dataset.operation;
        const source = event.submitter?.dataset.source;
        if (!['add', 'remove'].includes(operation)) return;
        const tags = bulk.elements.tags.value.split(/[,，\n]/).map(tag => tag.trim()).filter(Boolean);
        const status = bulk.querySelector('.bulk-status');
        if (!tags.length) { status.textContent = '請輸入標籤。'; return; }
        const buttons = bulk.querySelectorAll('button');
        buttons.forEach(button => button.disabled = true);
        status.textContent = '儲存中…';
        try {
            const url = new URL(source === 'fb' ? {{ Illuminate\Support\Js::from(route('fb-post.bulk-tags')) }} : bulk.action, location.href);
            url.search = location.search;
            url.searchParams.set('month', {{ Illuminate\Support\Js::from($month) }});
            if (source === 'fb') url.searchParams.set('tag_multi', '1');
            const response = await fetch(url, {method: 'POST', headers: {'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': bulk.elements._token.value}, body: JSON.stringify({scope: 'all', operation, source: 'month', tags})});
            if (!response.ok) throw new Error('save failed');
            const result = await response.json();
            const message = `已為 ${result.count} 篇${source === 'fb' ? ' FB 貼文' : ' AV 紀錄'}${operation === 'remove' ? '刪除' : '新增'}標籤。`;
            try { sessionStorage.setItem('calendar-bulk-status', message); location.reload(); } catch (_) { status.textContent = message + ' 請重新整理頁面以更新標籤。'; }
        } catch (_) { status.textContent = '儲存失敗，請檢查標籤後重試。'; }
        finally { syncLocalFilters(); }
    });
    document.addEventListener('click', event => {
        document.querySelectorAll('.calendar-tag-editor[open]').forEach(editor => {
            if (!editor.contains(event.target)) editor.open = false;
        });
    });
    async function saveCalendarTags(form, tags, mode = 'replace') {
        const status = form.querySelector('.tag-status');
        const button = form.querySelector('button');
        const post = form.closest('.calendar-post');
        const error = post.querySelector('.tag-error');
        error.textContent = '';
        status.textContent = '儲存中…';
        button.disabled = true;
        post.querySelectorAll('.tag-remove').forEach(item => item.disabled = true);
        try {
            const response = await fetch(form.action, {method: 'POST', headers: {'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': form.elements._token.value}, body: JSON.stringify({post_id: form.dataset.postId, tags, mode})});
            if (!response.ok) throw new Error('save failed');
            const result = await response.json();
            form.elements.tags.value = form.dataset.mode === 'add' ? '' : result.tags.join(', ');
            const list = post.querySelector('.calendar-tag-list');
            list.replaceChildren(...result.tags.map(tag => {
                const chip = document.createElement('span'); chip.className = 'tag-chip';
                const name = document.createElement('span'); name.className = 'tag-name'; name.textContent = tag;
                const remove = document.createElement('button'); remove.type = 'button'; remove.className = 'tag-remove'; remove.setAttribute('aria-label', '刪除標籤 ' + tag); remove.textContent = '×';
                chip.append(name, remove); return chip;
            }));
            status.textContent = '已儲存';
        } catch (_) { status.textContent = '儲存失敗，請檢查標籤長度或稍後再試。'; error.textContent = '標籤儲存失敗，請稍後再試。'; }
        finally { button.disabled = false; post.querySelectorAll('.tag-remove').forEach(item => item.disabled = false); const day = post.closest('.calendar-day'); if (day) filterDay(day); }
    }
    document.querySelectorAll('.calendar-tag-form').forEach(form => form.addEventListener('submit', event => {
        event.preventDefault();
        const tags = form.elements.tags.value.split(/[,，\n]/).map(tag => tag.trim()).filter(Boolean);
        if (form.dataset.mode === 'add' && !tags.length) { form.querySelector('.tag-status').textContent = '請輸入標籤。'; return; }
        saveCalendarTags(form, tags, form.dataset.mode === 'add' ? 'add' : 'replace');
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
