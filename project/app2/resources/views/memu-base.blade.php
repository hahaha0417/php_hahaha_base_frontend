<!doctype html>
<html lang="zh-Hant">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>懸浮多層選單</title>
    <style>
        *{box-sizing:border-box}body{margin:0;background:#111722;color:#edf2fa;font:15px/1.6 system-ui,-apple-system,"Microsoft JhengHei",sans-serif}.shell{max-width:1100px;margin:auto;padding:48px 24px}h1{margin:0;font-size:30px}p{color:#aebbd0}.settings{max-width:600px;margin:28px 0;padding:20px;border:1px solid #344258;border-radius:14px;background:#1a2332}label{display:block;margin:12px 0 6px;font-weight:700}input,textarea{width:100%;padding:10px;border:1px solid #52617a;border-radius:8px;background:#101722;color:#edf2fa;font:inherit}textarea{min-height:230px;font:13px/1.5 ui-monospace,monospace;resize:vertical}button{font:inherit;cursor:pointer}.apply{margin-top:12px;padding:9px 18px;border:0;border-radius:8px;background:#8cb8ff;color:#101722;font-weight:700}.error{min-height:1.6em;margin:8px 0 0;color:#ffaba9}.stage{position:relative;min-height:380px;padding:25px;background:radial-gradient(circle at 70% 25%,#556a82,#26374a 40%,#182332);border-radius:16px;overflow:auto}.floating-menu{width:600px;max-width:100%;height:var(--menu-height,300px);display:flex;overflow:auto;background:transparent;filter:drop-shadow(0 12px 18px #0005)}.menu-column{flex:1 0 200px;min-width:0;overflow-y:auto;padding:8px;border-right:1px solid #ffffff24;background:#101b2bb8;backdrop-filter:blur(12px)}.menu-column:first-child{border-radius:12px 0 0 12px}.menu-column:last-child{border-right:0;border-radius:0 12px 12px 0}.menu-column:only-child{border-radius:12px}.item{display:flex;align-items:center;justify-content:space-between;gap:8px;width:100%;padding:11px 12px;border:0;border-radius:8px;background:transparent;color:#edf2fa;text-align:left;text-decoration:none}.item:hover,.item[aria-expanded=true],.item:focus-visible{background:#ffffff24;outline:none}.arrow{color:#aebed3}.hint{font-size:13px}.stage-title{margin:0 0 12px;color:#fff;font-size:13px;letter-spacing:.08em}@media(max-width:640px){.shell{padding:30px 16px}.stage{padding:16px}.floating-menu{max-width:none;width:min(600px,calc(100vw - 64px))}.menu-column{flex-basis:170px}}
        .shell{margin-left:0;margin-right:0}.menu-column{flex:0 0 200px}.menu-column .item{margin-bottom:var(--item-gap,14px)}
        .choice-list{display:flex;flex-wrap:wrap;gap:6px}.choice-list button{padding:6px 10px;border:1px solid #52617a;border-radius:6px;background:#101722;color:#edf2fa}.choice-list button[aria-pressed="true"]{border-color:#a6f4c0;background:#244738;color:#fff;box-shadow:0 0 6px #a6f4c066}.choice-list button:focus-visible{outline:2px solid #fff;outline-offset:2px}
        .floating-menu,.menu-column{scrollbar-width:none;-ms-overflow-style:none}.floating-menu::-webkit-scrollbar,.menu-column::-webkit-scrollbar{display:none}
        .floating-menu[data-style] .item{border:1px solid var(--accent);border-radius:var(--radius);background:linear-gradient(145deg,var(--top),var(--bottom));color:var(--text);box-shadow:inset 0 1px #ffffff42,0 0 9px var(--glow);text-shadow:0 1px 2px #0008}.floating-menu[data-style] .item:hover,.floating-menu[data-style] .item[aria-expanded=true],.floating-menu[data-style] .item:focus-visible{border-color:var(--text);box-shadow:inset 3px 0 var(--accent),0 0 16px var(--glow);filter:brightness(1.25)}.floating-menu[data-style] .arrow{color:var(--accent)}
        .floating-menu[data-shape] .item::before{content:var(--shape-icon, '');flex:none;margin-right:var(--icon-space, 0);font-size:16px;text-shadow:none}.floating-menu[data-shape] .item>span:first-of-type{flex:1}.floating-menu[data-shape="1"] .item{border-radius:999px}.floating-menu[data-shape="2"] .item{border-radius:0;clip-path:polygon(10px 0,100% 0,100% calc(100% - 10px),calc(100% - 10px) 100%,0 100%,0 10px)}.floating-menu[data-shape="3"] .item{border-radius:14px 2px}.floating-menu[data-shape="4"] .item{border-radius:2px 14px}.floating-menu[data-shape="5"] .item{border-style:double;border-width:3px}.floating-menu[data-shape="6"] .item{border-bottom-width:4px}.floating-menu[data-shape="7"] .item{border-left-width:5px}.floating-menu[data-shape="8"] .item{border-radius:16px 16px 3px 3px}.floating-menu[data-shape="9"] .item{border-radius:3px 3px 16px 16px}.floating-menu[data-shape="10"] .item{border-style:dashed}.floating-menu[data-shape="11"] .item{border-radius:12px;border-top:3px solid #e74545}.floating-menu[data-shape="12"] .item{border-radius:20px 4px;border-bottom:3px solid #ffc660}.floating-menu[data-shape="13"] .item{border-radius:4px 20px;border-top:3px solid #ffafc5}.floating-menu[data-shape="14"] .item{border-radius:50% 8px 50% 8px;border-bottom:3px solid #a9df84}
        .iframe-panel{position:fixed;inset:0 0 0 600px;z-index:10;background:#101820;border:1px solid #9debb9;box-shadow:0 0 18px #b8ffd066}.iframe-panel[hidden]{display:none}.iframe-panel iframe{display:block;width:100%;height:100%;border:0;background:#fff}.iframe-close{position:absolute;right:12px;top:12px;z-index:1;width:42px;height:42px;border:1px solid #c8ffda;border-radius:6px;background:#101b18;color:white;font-size:26px;line-height:1;box-shadow:0 0 10px #b8ffd088}.iframe-close:hover,.iframe-close:focus-visible{background:#28523b;outline:2px solid white}@media(max-width:700px){.iframe-panel{left:0}}
        .iframe-panel{inset:0 auto auto 0;width:1920px;height:1080px;border:0;box-shadow:none}.iframe-panel,.iframe-panel iframe{background:transparent}
        @if (empty($setting))
        html,body{overflow:hidden}body{background:transparent}.shell{max-width:none;padding:0}.stage{min-height:0;padding:0;background:transparent;border-radius:0;overflow:visible}.menu-column{background:transparent;border:0;backdrop-filter:none}.item{margin-bottom:6px;border:1px solid #35434d;border-radius:5px;background:linear-gradient(180deg,#343b40 0%,#171c20 46%,#090c0e 52%,#171c20 100%);color:#f2f7fa;box-shadow:inset 0 1px #ffffff30,0 3px 8px #0009;text-shadow:0 1px 2px #000}.item:hover,.item[aria-expanded=true],.item:focus-visible{border-color:#59d8ed;background:linear-gradient(180deg,#40525b 0%,#182a32 48%,#0b171d 52%,#14262e 100%);box-shadow:inset 3px 0 #6eeaff,inset 0 1px #ffffff40,0 0 10px #37dafa55}.arrow{color:#70e6f7}
        .item{border-color:#9debb9;box-shadow:inset 0 1px #ffffff70,0 0 8px #b8ffd088,0 3px 8px #0009}.item:hover,.item[aria-expanded=true],.item:focus-visible{border-color:#d8ffe4;box-shadow:inset 3px 0 #c8ffda,inset 0 1px #ffffff80,0 0 14px #b8ffd0bb}.arrow{color:#ceffdc}
        .menu-column{padding:8px 0}.menu-column .item{width:100%}
        .item{transition:transform .16s,box-shadow .2s,border-color .2s}.item:active,.item.pressed{transform:scale(.96);box-shadow:0 0 18px #d8ffe4,inset 0 0 12px #a8ffd677}.menu-column.entering{animation:menu-in .22s ease-out both}.menu-column.leaving{animation:menu-out .18s ease-in both;pointer-events:none}@keyframes menu-in{from{opacity:0;transform:translateX(-12px)}to{opacity:1;transform:translateX(0)}}@keyframes menu-out{to{opacity:0;transform:translateX(-12px)}}@media(prefers-reduced-motion:reduce){.item{transition:none}.menu-column.entering,.menu-column.leaving{animation-duration:.01ms}}
        .floating-menu[data-style] .item,.floating-menu[data-style] .item:hover,.floating-menu[data-style] .item[aria-expanded=true],.floating-menu[data-style] .item:focus-visible,.floating-menu[data-style] .item:active,.floating-menu[data-style] .item.pressed{border-color:#747d85;box-shadow:inset 0 1px #ffffff35,0 3px 8px #0009}.floating-menu[data-style] .item:focus-visible{outline:2px solid #fff;outline-offset:2px}
        .iframe-close{border:1px solid #8a9298;background:#20262b;box-shadow:0 3px 8px #0008}.iframe-close:hover,.iframe-close:focus-visible{background:#39434a}
        @endif
    </style>
</head>
<body>
<main class="shell">
    @if (!empty($setting))
    <h1>懸浮多層選單</h1>
    <p>設定選單高度與資料，套用後儲存在伺服器。</p>
    <a class="item" style="display:inline-block;width:auto" href="{{ route('memu.base') }}">← 返回選單</a>
    <section class="settings" aria-label="選單設定">
        <label for="height">Panel 高度（px）</label>
        <input id="height" type="number" min="100" max="2160" value="1080">
        <label for="gap">選單項目間距（px）</label>
        <input id="gap" type="number" min="0" max="100" value="14">
        <label for="style">選單項目樣式</label>
        <input id="style" type="hidden"><div id="style-options" class="choice-list" role="group" aria-label="選單項目樣式"></div>
        <label for="shape">選單項目造型</label>
        <input id="shape" type="hidden"><div id="shape-options" class="choice-list" role="group" aria-label="選單項目造型"></div>
        <label for="animation">選單過場動畫</label>
        <input id="animation" type="hidden"><div id="animation-options" class="choice-list" role="group" aria-label="選單過場動畫"></div>
        <label for="data">Menu 設定（JSON array）</label>
        <textarea id="data" spellcheck="false"></textarea>
        <p class="hint">每個項目使用 label，可選填 url 或 children 陣列；children 可繼續巢狀設定。</p>
        <button class="apply" id="apply" type="button">套用設定</button>
        <p class="error" id="error" role="alert"></p>
    </section>
    @endif
    <section class="stage" aria-label="選單預覽">
        @if (!empty($setting))
        <p class="stage-title">MENU PREVIEW · 600 PX</p>
        @endif
        <nav class="floating-menu" id="menu" aria-label="多層選單"></nav>
    </section>
</main>
@if (empty($setting))
<div class="iframe-panel" id="iframe-panel" hidden>
    <button class="iframe-close" id="iframe-close" type="button" aria-label="關閉網頁">×</button>
    <iframe id="link-frame" title="選單連結內容"></iframe>
</div>
@endif
<script>
(() => {
    const sample = [
        {label:'探索', children:[{label:'精選內容', children:[{label:'最新動態',url:'/'},{label:'熱門收藏',url:'/fb_post'}]},{label:'分類瀏覽',children:[{label:'FB 幹話集',url:'/fb_post'},{label:'AV 陪伴史',url:'/av_papa'}]}]},
        {label:'我的收藏',children:[{label:'笑話集',url:'/hahaha_set'},{label:'貼文搜尋',url:'/fb_post_search'}]},
        {label:'回到首頁',url:'/'}
    ];
    const data = document.getElementById('data'), height = document.getElementById('height'), gap = document.getElementById('gap'), style = document.getElementById('style'), shape = document.getElementById('shape'), animation = document.getElementById('animation'), menu = document.getElementById('menu'), error = document.getElementById('error');
    const styles = [
        ['亮黑白綠','#343b40','#090c0e','#b8ffd0','#f2fff5','5px'],
        ['深海藍光','#253e5a','#081426','#65cfff','#eaf8ff','5px'],
        ['紫色星雲','#49335e','#180d28','#d3a4ff','#fcf1ff','10px'],
        ['琥珀金屬','#55442b','#1d150a','#ffd080','#fff8e8','5px'],
        ['緋紅警示','#572c34','#21090f','#ff8494','#fff0f1','3px'],
        ['青綠電路','#204b46','#071d1c','#75ffdb','#e8fff9','3px'],
        ['冰霜銀白','#e5f1f2','#a1b9bf','#6a8992','#142b33','8px'],
        ['石墨極簡','#33383c','#171a1c','#a6b3ba','#f1f5f6','2px'],
        ['霓虹粉紅','#532842','#1c0b18','#ff8ddd','#fff0fb','12px'],
        ['森林綠','#304b35','#101f14','#a6e891','#f1ffea','8px'],
        ['午夜靛藍','#303757','#101429','#9daeff','#f1f3ff','16px'],
        ['銅色復古','#5a4033','#21140e','#e6ae86','#fff5eb','2px'],
        ['黑金典藏','#3a3427','#100e0a','#e5c76a','#fff8dc','0px'],
        ['珊瑚暖光','#603c38','#261514','#ffb3a1','#fff1ec','10px'],
        ['電光檸檬','#424b25','#171d08','#d9ff73','#f9ffe9','3px']
    ];
    function applyStyle(index) {
        const preset = styles[index] || styles[0];
        menu.dataset.style = String(index);
        ['--top','--bottom','--accent','--text','--radius'].forEach((key, i) => menu.style.setProperty(key, preset[i + 1]));
        menu.style.setProperty('--glow', preset[3] + '88');
    }
    function makeChoices(input, presets) {
        if (!input) return;
        const container = document.getElementById(input.id + '-options');
        presets.forEach((preset, index) => {
            const button = document.createElement('button'); button.type = 'button'; button.textContent = (index + 1) + '. ' + preset[0]; button.dataset.value = index;
            button.addEventListener('click', () => { input.value = index; updateChoices(input); input.dispatchEvent(new Event('change')); });
            container.append(button);
        });
    }
    function updateChoices(input) { document.getElementById(input.id + '-options').querySelectorAll('button').forEach(button => button.setAttribute('aria-pressed', String(button.dataset.value === input.value))); }
    makeChoices(style, styles);
    const shapes = [['基本',''],['膠囊',''],['科技切角',''],['左圓角',''],['右圓角',''],['雙線框',''],['厚底框',''],['側邊強調',''],['圓頂',''],['圓底',''],['虛線框',''],['聖誕節','🎄'],['萬聖節','🎃'],['櫻花季','🌸'],['森林葉片','🍃']];
    function applyShape(index) {
        const preset = shapes[index] || shapes[0];
        menu.dataset.shape = String(index);
        menu.style.setProperty('--shape-icon', JSON.stringify(preset[1]));
        menu.style.setProperty('--icon-space', preset[1] ? '8px' : '0px');
    }
    makeChoices(shape, shapes);
    const saved = {{ Illuminate\Support\Js::from($savedSettings ?? null) }};
    const animations = [
        ['向右滑入',{opacity:0,transform:'translateX(-20px)'}],['向左滑入',{opacity:0,transform:'translateX(20px)'}],
        ['向上滑入',{opacity:0,transform:'translateY(20px)'}],['向下滑入',{opacity:0,transform:'translateY(-20px)'}],
        ['淡入',{opacity:0}],['縮小浮現',{opacity:0,transform:'scale(.85)'}],['放大浮現',{opacity:0,transform:'scale(1.12)'}],
        ['左側展開',{opacity:0,transform:'scaleX(.2)',transformOrigin:'left center'}],['上方展開',{opacity:0,transform:'scaleY(.2)',transformOrigin:'center top'}],
        ['左旋浮現',{opacity:0,transform:'rotate(-5deg) scale(.95)'}],['右旋浮現',{opacity:0,transform:'rotate(5deg) scale(.95)'}],
        ['模糊漸現',{opacity:0,filter:'blur(8px)'}],['斜向滑入',{opacity:0,transform:'translate(-20px, 20px)'}],
        ['立體翻轉',{opacity:0,transform:'perspective(500px) rotateY(-45deg)',transformOrigin:'left center'}],
        ['彈跳浮現',{opacity:0,transform:'translateY(-28px) scale(.9)'}]
    ];
    makeChoices(animation, animations);
    let animationIndex = saved && Number.isInteger(saved.animation) && saved.animation >= 0 && saved.animation < animations.length ? saved.animation : 0;
    function animateColumn(column, entering) {
        if (!column) return;
        const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        const start = animations[animationIndex][1];
        const end = {opacity:1, transform:'none', filter:'none'};
        column.animate(entering ? [start, end] : [end, start], {duration:reduced ? 1 : entering ? 240 : 180, easing:entering && animationIndex === 14 ? 'cubic-bezier(.2,1.6,.4,1)' : 'ease-out', fill:'both'});
    }
    function validate(items) {
        return Array.isArray(items) && items.every(item => item && typeof item === 'object' && !Array.isArray(item) && typeof item.label === 'string' && item.label.trim() && (item.url === undefined || (typeof item.url === 'string' && /^(\/[^/]|\/$|#|https?:\/\/)/i.test(item.url))) && (item.children === undefined || validate(item.children)));
    }
    let tree = saved && validate(saved.tree) ? saved.tree : sample, selected = [], transitionTimer;
    const savedHeight = saved && Number.isInteger(saved.height) && saved.height >= 100 && saved.height <= 2160 ? saved.height : 1080;
    const savedGap = saved && Number.isInteger(saved.gap) && saved.gap >= 0 && saved.gap <= 100 ? saved.gap : 14;
    const savedStyle = saved && Number.isInteger(saved.style) && saved.style >= 0 && saved.style < styles.length ? saved.style : 0;
    const savedShape = saved && Number.isInteger(saved.shape) && saved.shape >= 0 && saved.shape < shapes.length ? saved.shape : 0;
    applyStyle(savedStyle);
    applyShape(savedShape);
    menu.style.setProperty('--menu-height', savedHeight + 'px');
    menu.style.setProperty('--item-gap', savedGap + 'px');
    if (data) { data.value = JSON.stringify(tree, null, 2); height.value = savedHeight; gap.value = savedGap; style.value = savedStyle; shape.value = savedShape; animation.value = animationIndex; [style, shape, animation].forEach(updateChoices); style.addEventListener('change', () => applyStyle(Number(style.value))); shape.addEventListener('change', () => applyShape(Number(shape.value))); animation.addEventListener('change', () => { animationIndex = Number(animation.value); animateColumn(menu.lastElementChild, true); }); }
    function render() {
        menu.replaceChildren();
        let items = tree, depth = 0;
        while (items && items.length) {
            const column = document.createElement('div'); column.className = 'menu-column';
            const level = depth;
            items.forEach((item, index) => {
                const hasChildren = Array.isArray(item.children) && item.children.length > 0;
                const element = document.createElement(!hasChildren && item.url ? 'a' : 'button');
                element.className = 'item';
                if (element.tagName === 'A') {
                    element.href = item.url;
                    @if (empty($setting))
                    element.addEventListener('click', event => {
                        event.preventDefault();
                        document.getElementById('link-frame').src = item.url;
                        document.getElementById('iframe-panel').hidden = false;
                        document.getElementById('iframe-close').focus();
                    });
                    @else
                    element.target = '_blank'; element.rel = 'noopener noreferrer';
                    @endif
                } else element.type = 'button';
                const label = document.createElement('span'); label.textContent = item.label; element.append(label);
                if (hasChildren) {
                    element.setAttribute('aria-expanded', String(selected[level] === index));
                    const arrow = document.createElement('span'); arrow.className = 'arrow'; arrow.setAttribute('aria-hidden','true'); arrow.textContent = '›'; element.append(arrow);
                    element.addEventListener('click', () => {
                        clearTimeout(transitionTimer);
                        element.classList.add('pressed');
                        const closing = selected[level] === index;
                        const departing = Array.from(menu.children).slice(level + 1);
                        departing.forEach(column => { column.getAnimations().forEach(a => a.cancel()); animateColumn(column, false); column.style.pointerEvents = 'none'; });
                        transitionTimer = setTimeout(() => {
                            selected = selected.slice(0, level);
                            if (!closing) selected[level] = index;
                            render();
                            if (!closing && menu.children[level + 1]) {
                                animateColumn(menu.children[level + 1], true);
                                menu.lastElementChild.scrollIntoView({block:'nearest',inline:'nearest'});
                            }
                        }, departing.length ? 180 : 120);
                    });
                } else if (!item.url && level > 0) {
                    element.addEventListener('click', () => {
                        clearTimeout(transitionTimer);
                        element.classList.add('pressed');
                        column.getAnimations().forEach(a => a.cancel());
                        animateColumn(column, false);
                        transitionTimer = setTimeout(() => { selected = selected.slice(0, level - 1); render(); }, 180);
                    });
                }
                column.append(element);
            });
            menu.append(column);
            const active = items[selected[depth]];
            items = active && active.children; depth++;
        }
    }
    document.getElementById('apply')?.addEventListener('click', async () => {
        try {
            const parsed = JSON.parse(data.value), pixels = Number(height.value), spacing = Number(gap.value);
            if (!Number.isInteger(pixels) || pixels < 100 || pixels > 2160) throw new Error('高度請輸入 100 至 2160 的整數。');
            if (gap.value.trim() === '' || !Number.isInteger(spacing) || spacing < 0 || spacing > 100) throw new Error('項目間距請輸入 0 至 100 的整數。');
            if (!validate(parsed)) throw new Error('請輸入有效的選單陣列；每個項目須有 label，children 須為陣列，url 須為站內路徑、錨點或 HTTP(S) 網址。');
            const response = await fetch('{{ route('memu.save') }}', {method:'POST', headers:{'Content-Type':'application/json','Accept':'application/json','X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').content}, body:JSON.stringify({tree: parsed, height: pixels, gap: spacing, style: Number(style.value), shape: Number(shape.value), animation: Number(animation.value)})});
            if (!response.ok) throw new Error('儲存失敗，請確認資料格式及伺服器權限後重試。');
            tree = parsed; selected = []; menu.style.setProperty('--menu-height', pixels + 'px'); menu.style.setProperty('--item-gap', spacing + 'px'); error.textContent = '設定已儲存。'; render();
        } catch (e) { error.textContent = e instanceof SyntaxError ? 'JSON 格式有誤，請檢查標點與括號。' : e.message; }
    });
    @if (empty($setting))
    document.getElementById('iframe-close').addEventListener('click', () => {
        document.getElementById('iframe-panel').hidden = true;
        document.getElementById('link-frame').src = 'about:blank';
    });
    document.addEventListener('click', event => {
        if (event.target.closest('.item, .iframe-panel') || selected.length === 0) return;
        clearTimeout(transitionTimer);
        const column = menu.lastElementChild;
        column.getAnimations().forEach(a => a.cancel());
        animateColumn(column, false);
        transitionTimer = setTimeout(() => { selected.pop(); render(); }, 180);
    });
    @endif
    render();
})();
</script>
</body>
</html>
