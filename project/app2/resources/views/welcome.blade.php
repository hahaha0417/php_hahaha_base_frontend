<!doctype html>
<html lang="zh-Hant">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>我的收藏</title>
    <link rel="icon" type="image/png" href="{{ asset('iTW_icon.png') }}">
    <style>
        *{box-sizing:border-box}body{margin:0;min-height:100vh;background:radial-gradient(ellipse at 50% -20%,#313947,#15181e 40%,#0c0d10 80%) fixed;color:#f2f4f9;font-family:system-ui,-apple-system,"Microsoft JhengHei",sans-serif}.top{padding:20px 28px;border-bottom:1px solid #363b46;background:linear-gradient(#292d35,#171a20);font-weight:750}.shell{max-width:1000px;margin:0 auto;padding:64px 24px}.eyebrow{color:#a8bfff;font-size:12px;font-weight:800;letter-spacing:.14em}h1{margin:10px 0;font-size:36px}.intro{margin:0;color:#a2a9b7;line-height:1.7}.card{margin-top:32px;max-width:560px;padding:28px;border:1px solid #3d4552;border-radius:16px;background:linear-gradient(135deg,#282e38,#171a20);box-shadow:inset 0 1px #ffffff12,0 12px 30px #0004}.card h2{margin:0 0 10px;font-size:23px}.card p{margin:0 0 20px;color:#c0c7d2;font-size:14px;line-height:1.8}.button{display:inline-block;padding:10px 16px;border:1px solid #777d87;border-radius:9px;background:linear-gradient(#626770,#42464d);color:#fff;font-size:14px;font-weight:700;text-decoration:none}.button:hover{background:linear-gradient(#858b95,#5a606a)}.button:focus-visible{outline:2px solid #a9bfff;outline-offset:3px}@media(max-width:600px){.top{padding:16px 20px}.shell{padding:42px 20px}h1{font-size:30px}.card{padding:22px}}
        .card{position:relative;overflow:hidden;aspect-ratio:16/9;min-height:210px;background-color:#20242d;background-size:cover;background-position:center;isolation:isolate}
        .card::before{content:"";position:absolute;inset:0;z-index:-1;background:linear-gradient(90deg,rgba(17,20,29,.96) 0%,rgba(17,20,29,.88) 37%,rgba(17,20,29,.15) 100%)}
        .card h2,.card p{max-width:340px;text-shadow:0 1px 4px #000}.card h2{color:#fff}.card p{color:#edf0f6}
        @media(max-width:600px){.card::before{background:linear-gradient(90deg,rgba(17,20,29,.96),rgba(17,20,29,.78) 58%,rgba(17,20,29,.22))}.card p{max-width:80%}}
        .shell{max-width:none}.group{display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,300px),1fr));gap:20px;margin-top:32px;padding:24px;border:1px solid #465163;border-radius:20px;background:#20263099}.group h2{grid-column:1/-1;margin:0;color:#e9efff;font-size:20px}.group .card{width:100%;max-width:none;margin:0}.group .card h3{margin:0 0 10px;font-size:23px;color:#fff;text-shadow:0 1px 4px #000}@media(max-width:600px){.group{padding:16px}}
    </style>
</head>
<body>
<header class="top">我的收藏</header>
<main class="shell">
    <div class="eyebrow">MY COLLECTION</div>
    <h1>我的收藏</h1>
    <p class="intro">收藏那些值得回頭翻閱的片刻。</p>
    <section class="group" aria-labelledby="ink-group-title">
      <h2 id="ink-group-title">潑墨動畫</h2>
      <section class="card" aria-labelledby="ink-background-title">
        <h3 id="ink-background-title">潑墨背景</h3>
        <p>欣賞墨色在紙面上暈染的動畫。</p>
        <a class="button" href="{{ url('/backgound/background_splashed_ink') }}">開啟潑墨背景</a>
      </section>
      <section class="card" aria-labelledby="ink-text-title">
        <h3 id="ink-text-title">潑墨文字</h3>
        <p>自訂文字、字體與潑墨效果，呈現透明背景動畫。</p>
        <a class="button" href="{{ url('/backgound/background_splashed_text') }}">開啟潑墨文字</a>
      </section>
    </section>
    <section class="group" aria-labelledby="menu-group-title">
      <h2 id="menu-group-title">懸浮選單</h2>
      <section class="card" aria-labelledby="menu-base-title">
        <h3 id="menu-base-title">懸浮選單</h3>
        <p>開啟適合 OBS 瀏覽器來源使用的透明懸浮選單。</p>
        <a class="button" href="{{ route('memu.base') }}">開啟懸浮選單</a>
      </section>
      <section class="card" aria-labelledby="menu-setting-title">
        <h3 id="menu-setting-title">懸浮選單設定</h3>
        <p>設定選單高度、項目間距與選單內容。</p>
        <a class="button" href="{{ route('memu.setting') }}">開啟選單設定</a>
      </section>
    </section>
    <section class="group" aria-labelledby="collection-title">
      <h2 id="collection-title">收藏集</h2>
      <section class="card" aria-labelledby="fb-archive-title" style="background-image:url('{{ route('collection.background', 'social-simple') }}')">
        <h3 id="fb-archive-title">FB 幹話集</h3>
        <p>瀏覽依月份整理的 Facebook 貼文，以日曆回顧每天的紀錄、新增標籤，或跨月份搜尋貼文、標籤和日期。</p>
        <a class="button" href="{{ route('fb-post.index') }}">FB 幹話集</a>
      </section>
      <section class="card" aria-labelledby="av-history-title" style="background-image:url('{{ route('collection.background', 'video-simple') }}')">
        <h3 id="av-history-title">AV陪伴史</h3>
        <p>收藏與回顧一路陪伴的紀錄。</p>
        <a class="button" href="{{ route('av-papa.calendar') }}">AV陪伴史</a>
      </section>
      <section class="card" aria-labelledby="hahaha-set-title" style="background-image:url('{{ route('collection.background', 'jokes-simple') }}')">
        <h3 id="hahaha-set-title">hahaha笑話集</h3>
        <p>收藏與回顧讓人會心一笑的笑話。</p>
        <a class="button" href="{{ route('hahaha-set.index') }}">hahaha笑話集</a>
      </section>
    </section>
</main>
</body>
</html>
