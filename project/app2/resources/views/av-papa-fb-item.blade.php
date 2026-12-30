@php
    $images = [];
    foreach ($post['media'] as $item) {
        $src = is_array($item) ? ($item['media']['image']['src'] ?? '') : '';
        if (is_string($src) && in_array(strtolower((string) parse_url($src, PHP_URL_SCHEME)), ['http', 'https'], true)) $images[] = $src;
    }
    $preview = trim(preg_replace('/\s+/u', ' ', $post['text']));
@endphp
<article class="calendar-post{{ $query !== '' && $post['matches'] ? ' match' : '' }}" data-source="fb" data-post-id="{{ $post['id'] }}">
    @if(preg_match('/^[0-9_]+$/', $post['id']))
        <details class="calendar-tag-editor">
            <summary aria-label="編輯標籤">＋標籤</summary>
            <form class="calendar-tag-form" action="{{ route('fb-post.tags') }}" method="post" data-post-id="{{ $post['id'] }}">
                @csrf
                <label>標籤（以逗號分隔）<input name="tags" value="{{ implode(', ', $tags[$post['id']] ?? []) }}" placeholder="生活, 回憶" maxlength="1500"></label>
                <button type="submit">儲存</button><span class="tag-status" role="status"></span>
            </form>
        </details>
    @endif
    <details class="calendar-post-content" @if($query !== '' && $searchType === 'post' && $post['matches']) open @endif>
    <summary><span class="time">{{ strlen($post['date']) >= 16 ? substr($post['date'], 11, 5) : '時間不詳' }}</span> <span class="post-preview">{!! $highlight($preview !== '' ? \Illuminate\Support\Str::limit($preview, 30) : (count($images) ? '圖片貼文' : '貼文'), $searchType === 'post' && $post['matches']) !!}</span></summary>
    <div class="post-body">
        @if($post['text'] !== '')<div class="text">{!! $highlight($post['text'], $searchType === 'post' && $post['matches']) !!}</div>@endif
        @if(count($images))<div class="media">@foreach($images as $src)<img src="{{ $src }}" alt="貼文圖片" loading="lazy" referrerpolicy="no-referrer">@endforeach</div>@endif
        @if($post['url'])<a class="link" href="{{ $post['url'] }}" target="_blank" rel="noopener noreferrer">查看 Facebook 原文 ↗</a>@endif
    </div>
    </details>
    <div class="calendar-tag-list">@foreach(($tags[$post['id']] ?? []) as $tag)<span class="tag-chip"><span class="tag-name">{!! $highlight($tag, $searchType === 'tag' && $post['matches']) !!}</span><button type="button" class="tag-remove" aria-label="刪除標籤 {{ $tag }}">×</button></span>@endforeach</div><div class="tag-error" role="status"></div>
</article>
