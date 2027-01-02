<!doctype html>
<html lang="zh-Hant">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>潑墨動畫</title>
    @if ($effectsMode)
    @include('hahaha-web-fonts')
    @endif
    <style>
        html,body{width:100%;height:100%;margin:0;overflow:hidden;background:#e9e1d1}
        @if ($effectsMode)
        html,body{background:transparent}
        @endif
        canvas{display:block;width:100%;height:100%}
        .editor[hidden]{display:none}.editor{position:fixed;inset:0;display:grid;place-items:center;background:#141b1ac2;padding:24px;font-family:system-ui,-apple-system,"Microsoft JhengHei",sans-serif}
        .editor-panel{width:min(480px,100%);max-height:calc(100vh - 48px);overflow:auto;box-sizing:border-box;padding:30px;border:1px solid #ffffff45;border-radius:14px;background:#f4f0e7;color:#29302d;box-shadow:0 24px 80px #0006}
        .editor h1{margin:0 0 8px;font-size:21px}.editor p{margin:0 0 18px;color:#66706b;font-size:14px;line-height:1.7}.editor textarea{box-sizing:border-box;width:100%;min-height:150px;padding:12px;border:1px solid #aeb4aa;border-radius:6px;background:#fffef9;color:#242b28;font:inherit;line-height:1.7;resize:vertical}.editor textarea:focus{outline:2px solid #778a7c;outline-offset:2px}
        .actions{display:flex;justify-content:flex-end;gap:10px;margin-top:16px}.actions button{padding:9px 18px;border:1px solid #7d8880;border-radius:6px;background:transparent;color:#34423a;font:inherit;cursor:pointer}.actions .apply{background:#293b33;color:#fff;border-color:#293b33}.editor .error{min-height:1.5em;margin:8px 0 0;color:#a43931}
        .effect-field{margin-top:14px;display:flex;align-items:center;gap:12px}.effect-field select,.effect-field input{padding:8px;border:1px solid #aeb4aa;border-radius:6px;background:#fffef9;color:#29302d;font:inherit}.effect-field input{width:80px}
        .profile-field{display:flex;align-items:center;gap:8px;margin:0 0 10px}.profile-field input,.profile-field select{min-width:0;flex:1;padding:8px;border:1px solid #aeb4aa;border-radius:6px;background:#fffef9;color:#29302d;font:inherit}.profile-field button{padding:8px 12px;border:1px solid #7d8880;border-radius:6px;background:transparent;color:#34423a;font:inherit;cursor:pointer}
    </style>
</head>
<body>
<canvas id="ink" aria-label="水墨在宣紙上暈染的動畫" role="img"></canvas>
<div class="editor" id="editor" hidden>
    <section class="editor-panel" role="dialog" aria-modal="true" aria-labelledby="editor-title">
        <h1 id="editor-title">設定潑墨文字</h1>
        <p>每行是一輪，同一行的文字以逗號分隔；每 1.4 秒出現一組，下一輪會清空畫面。按 Esc 可關閉。</p>
        @if ($effectsMode)
        <p>目前設定檔：<strong id="current-profile">{{ $profile }}</strong>。選擇或輸入名稱後，按「切換／新增」載入，或直接儲存為該設定檔；切換時尚未儲存的修改會遺失。</p>
        <div class="profile-field"><label for="profile-list">選擇設定檔</label><select id="profile-list"><option value="">請選擇</option>@foreach ($profiles as $name)<option value="{{ $name }}" @selected($name === $profile)>{{ $name }}</option>@endforeach</select></div>
        <div class="profile-field"><label for="profile-name">設定檔</label><input id="profile-name" value="{{ $profile }}" maxlength="48" autocomplete="off"><button type="button" id="profile-switch">切換／新增</button></div>
        @endif
        <label for="phrases">文字內容</label>
        <textarea id="phrases" placeholder="山靜，聽雨，留白&#10;清風，遠山，雲間"></textarea>
        @if ($effectsMode)
        <div class="effect-field"><label for="effect">潑墨動畫</label><select id="effect">
            <option>自然暈染</option><option>濃墨綻放</option><option>淡墨雲煙</option><option>飛濺四散</option><option>細雨墨點</option>
            <option>橫向揮灑</option><option>斜向筆勢</option><option>垂直流墨</option><option>環狀墨暈</option><option>雙重墨滴</option>
            <option>墨潮漫開</option><option>墨霧繚繞</option><option>筆鋒拖曳</option><option>層層水漬</option><option>墨星散落</option>
        </select></div>
        <div class="effect-field"><label for="font-size">文字大小</label><input id="font-size" type="number" min="24" max="180" step="1" value="{{ $savedFontSize }}"><span>px</span></div>
        <div class="effect-field"><label for="text-style">文字樣式</label><select id="text-style">
            <option>墨黑宋體</option><option>朱紅宋體</option><option>靛青宋體</option><option>松綠宋體</option><option>古金宋體</option>
            <option>象牙白宋體</option><option>炭黑粗體</option><option>深藍粗體</option><option>酒紅粗體</option><option>暖棕粗體</option>
            <option>金色描邊</option><option>白字黑邊</option><option>墨色柔影</option><option>梅紫書寫</option><option>青綠書寫</option>
        </select></div>
        <div class="effect-field"><label for="font-family">字體</label><select id="font-family">
            <optgroup label="基本字體"><option>明體</option><option>黑體</option><option>楷體</option><option>圓體</option><option>仿宋</option></optgroup>
            <optgroup label="特色字體"><option>少女手寫</option><option>可愛圓潤</option><option>文藝細明</option><option>優雅斜體</option><option>復古印刷</option><option>瀟灑行書</option><option>童趣手繪</option><option>清新手札</option><option>厚實標題</option><option>纖細詩句</option></optgroup>
        </select></div>
        @endif
        <p class="error" id="editor-error" role="alert"></p>
        <div class="actions"><button type="button" id="cancel">取消</button><button type="button" class="apply" id="apply">儲存並播放</button></div>
    </section>
</div>
<script>
(() => {
    const canvas = document.getElementById('ink');
    const ctx = canvas.getContext('2d');
    const width = 1920, height = 1080;
    const reducedMotion = matchMedia('(prefers-reduced-motion: reduce)');
    let start = performance.now(), frame;

    // Generate a fresh composition for each cycle; keep it stable between frames.
    function random(seed) {
        let value = seed >>> 0;
        return () => ((value = (value * 1664525 + 1013904223) >>> 0) / 4294967296);
    }
    const rand = random(78123);
    const words = ['山靜', '聽雨', '留白', '墨韻', '清風', '遠山', '自在', '雲間', '知秋', '慢時光', '見山', '如初'];
    const editor = document.getElementById('editor'), phrases = document.getElementById('phrases');
    const editorError = document.getElementById('editor-error');
    const savedText = {{ Illuminate\Support\Js::from($savedText) }};
    const effectsMode = {{ $effectsMode ? 'true' : 'false' }};
    const effectSelect = document.getElementById('effect');
    let effect = {{ $savedEffect }};
    let fontSize = {{ $savedFontSize }};
    let textStyle = {{ $savedTextStyle }};
    let font = {{ $savedFont }};
    const textStyleSelect = document.getElementById('text-style');
    const fontSelect = document.getElementById('font-family');
    if (textStyleSelect) textStyleSelect.selectedIndex = textStyle;
    if (fontSelect) fontSelect.selectedIndex = font;
    // Local font availability varies by platform; each stack has a CJK fallback.
    const fontFamilies = [
        '"Noto Serif TC", "PMingLiU", "Songti TC", serif',
        '"Noto Sans TC", "Microsoft JhengHei", sans-serif',
        '"DFKai-SB", "KaiTi", "BiauKai", serif',
        '"jf open 粉圓", "GenSenRounded TW", "Microsoft JhengHei", sans-serif',
        '"FangSong", "STFangsong", "PMingLiU", serif',
        '"Klee One", "DFKai-SB", "KaiTi", cursive',
        '"Huninn", "Microsoft JhengHei", sans-serif',
        '"LXGW WenKai TC", "DFKai-SB", serif',
        '"Zen Kurenaido", "DFKai-SB", serif',
        '"LXGW WenKai Mono TC", "DFKai-SB", serif',
        '"Ma Shan Zheng", "DFKai-SB", "KaiTi", cursive',
        '"ZCOOL KuaiLe", "Microsoft JhengHei", sans-serif',
        '"Hachi Maru Pop", "DFKai-SB", cursive',
        '"Yusei Magic", "Microsoft JhengHei", sans-serif',
        '"Zhi Mang Xing", "DFKai-SB", cursive'
    ];
    const textStyles = [
        ['#202523', '500', 'serif'], ['#a43d35', '500', 'serif'], ['#344c60', '500', 'serif'],
        ['#405e50', '500', 'serif'], ['#a77d3c', '500', 'serif'], ['#f5f0df', '500', 'serif'],
        ['#242a28', '700', 'sans'], ['#334e69', '700', 'sans'], ['#773b45', '700', 'sans'],
        ['#75553f', '700', 'sans'], ['#cda85a', '600', 'serif', '#59421f'],
        ['#fffdf6', '600', 'serif', '#303532'], ['#303837', '500', 'serif', null, true],
        ['#785166', '500', 'hand'], ['#438177', '500', 'hand']
    ];
    const textTextures = new Map();
    function texturedText(item, style, family, weight) {
        const key = JSON.stringify([item.word, style, family, weight, fontSize, item.size]);
        if (textTextures.has(key)) return textTextures.get(key);
        const layer = document.createElement('canvas');
        layer.width = 700; layer.height = 300;
        const brush = layer.getContext('2d');
        brush.textAlign = 'center'; brush.textBaseline = 'middle';
        brush.font = `${weight} ${fontSize * item.size}px ${family}`;
        brush.fillStyle = style[0];
        if (style[4]) { brush.shadowColor = '#26302c88'; brush.shadowBlur = 8 * item.size; brush.shadowOffsetY = 3 * item.size; }
        if (style[3]) { brush.strokeStyle = style[3]; brush.lineWidth = 2.5 * item.size; brush.lineJoin = 'round'; brush.strokeText(item.word, 350, 150, 500 * item.size); }
        brush.fillText(item.word, 350, 150, 500 * item.size);
        brush.shadowColor = 'transparent'; brush.shadowBlur = 0;
        brush.globalCompositeOperation = 'destination-out';
        let seed = 2166136261;
        for (const character of item.word) seed = Math.imul(seed ^ character.codePointAt(0), 16777619);
        const texture = random(seed);
        const textWidth = Math.min(500 * item.size, brush.measureText(item.word).width);
        const textHeight = fontSize * item.size;
        for (let i = 0; i < Math.max(18, Math.min(200, Math.round(textWidth * textHeight / 260))); i++) {
            const x = 350 + (texture() - .5) * textWidth, y = 150 + (texture() - .5) * textHeight;
            brush.strokeStyle = `rgba(0,0,0,${.16 + texture() * .38})`;
            brush.lineWidth = .35 + texture() * 1.1;
            brush.beginPath(); brush.moveTo(x, y); brush.lineTo(x + 1 + texture() * 7, y + (texture() - .5) * 2); brush.stroke();
        }
        if (textTextures.size >= 200) textTextures.clear();
        textTextures.set(key, layer);
        return layer;
    }
    if (effectSelect) effectSelect.selectedIndex = effect;
    let customWords = [], customLines = [], lineIndex = 0;
    const duration = () => customWords.length ? customWords.length * 1400 + 1000 : 24000;
    let washes, drops, tendrils, inscriptions;
    function makeComposition() {
        const next = random(Math.floor(Math.random() * 4294967296));
        const choices = words.slice();
        washes = []; drops = []; tendrils = [];
        const positions = [];
        const size = customWords.length ? Math.min(1, Math.sqrt(9 / customWords.length)) : 1;
        for (let i = 0; i < customWords.length; i++) {
            let best, bestDistance = -1;
            for (let attempt = 0; attempt < 40; attempt++) {
                const point = {x: 220 + next() * 1480, y: 160 + next() * 760};
                const distance = positions.length ? Math.min(...positions.map(p => Math.hypot((p.x - point.x) * .65, p.y - point.y))) : Infinity;
                if (distance > bestDistance) { best = point; bestDistance = distance; }
                if (distance > 250 * size) break;
            }
            positions.push(best);
        }
        inscriptions = Array.from({length: customWords.length || 3}, (_, i) => {
            const word = customWords.length ? customWords[i]
                : choices.splice(Math.floor(next() * choices.length), 1)[0];
            return {word,
                x: customWords.length ? positions[i].x : 360 + i * 590 + (next() - .5) * 150,
                y: customWords.length ? positions[i].y : 330 + next() * 410,
                size, delay: customWords.length ? i * 1400 : 450 + i * 1800};
        });
        inscriptions.forEach((inscription, i) => {
            const washStart = washes.length, dropStart = drops.length, tendrilStart = tendrils.length;
            const style = effectsMode ? effect : 0;
            const direction = [5, 12].includes(style) ? 0 : style === 6 ? -.6 : style === 7 ? Math.PI / 2 : next() * Math.PI * 2;
            const washCount = [4, 14].includes(style) ? 10 : [2, 11, 13].includes(style) ? 36 : 24;
            for (let j = 0; j < washCount; j++) {
                const angle = direction + (next() - .5) * ([5, 6, 7, 12].includes(style) ? .8 : 3.8);
                let distance = 55 + Math.pow(next(), 1.4) * 280;
                if (style === 8) distance = 150 + next() * 100;
                if (style === 9) distance = (j % 2 ? 150 : 35) + next() * 80;
                if (style === 10) distance = 25 + next() * 220;
                const delaySpread = [3, 4, 14].includes(style) ? 180 : [10, 11, 13].includes(style) ? 1400 : 600;
                const radiusScale = [2, 11].includes(style) ? 1.4 : [4, 14].includes(style) ? .55 : 1;
                const darknessScale = style === 1 ? 1.8 : [2, 11, 13].includes(style) ? .48 : 1;
                washes.push({x: inscription.x + Math.cos(angle) * distance,
                    y: inscription.y + Math.sin(angle) * distance * .7,
                    radius: (35 + Math.pow(next(), .7) * 175) * radiusScale, stretch: [5, 6, 12].includes(style) ? .18 + next() * .2 : .32 + next() * .85,
                    rotation: direction + (next() - .5) * ([5, 6, 7, 12].includes(style) ? .25 : 1.8), delay: inscription.delay + next() * (customWords.length ? delaySpread : 1800),
                    darkness: (.035 + Math.pow(next(), 1.5) * .22) * darknessScale,
                    phase: next() * Math.PI * 2, skew: (next() - .5) * .45,
                    speed: (customWords.length ? ([3, 4, 14].includes(style) ? 300 : 900) : 2300) + next() * (customWords.length ? 1000 : 2500)});
            }
            const dropCount = [3, 4, 14].includes(style) ? 100 : [2, 11].includes(style) ? 15 : 42;
            for (let j = 0; j < dropCount; j++) {
                const angle = next() * Math.PI * 2, distance = 95 + next() * 300;
                drops.push({x: inscription.x + Math.cos(angle) * distance,
                    y: inscription.y + Math.sin(angle) * distance * .7,
                    radius: 1 + Math.pow(next(), 4) * ([4, 14].includes(style) ? 5 : 13),
                    delay: inscription.delay + next() * (customWords.length ? ([3, 4, 14].includes(style) ? 450 : 1200) : 2800), alpha: .2 + next() * .55});
            }
            for (let j = 0; j < ([3, 12].includes(style) ? 25 : [2, 11, 13].includes(style) ? 3 : 12); j++) {
                const angle = next() * Math.PI * 2;
                const origin = 65 + next() * 100, length = 35 + next() * 130;
                const x = inscription.x + Math.cos(angle) * origin;
                const y = inscription.y + Math.sin(angle) * origin * .7;
                const endX = x + Math.cos(angle) * length;
                const endY = y + Math.sin(angle) * length * .7;
                tendrils.push({x, y, endX, endY,
                    bendX: (x + endX) / 2 + (next() - .5) * 25,
                    bendY: (y + endY) / 2 + (next() - .5) * 25,
                    width: 1 + next() * 2.5, delay: inscription.delay + next() * 1200,
                    alpha: .1 + next() * .16});
                drops.push({x: endX, y: endY, radius: 1 + next() * 3,
                    delay: inscription.delay + 700 + next() * 1400, alpha: .25 + next() * .3});
            }
            if (inscription.size < 1) {
                const scaleX = x => inscription.x + (x - inscription.x) * inscription.size;
                const scaleY = y => inscription.y + (y - inscription.y) * inscription.size;
                washes.slice(washStart).forEach(w => { w.x = scaleX(w.x); w.y = scaleY(w.y); w.radius *= inscription.size; });
                drops.slice(dropStart).forEach(d => { d.x = scaleX(d.x); d.y = scaleY(d.y); d.radius *= inscription.size; });
                tendrils.slice(tendrilStart).forEach(t => { t.x = scaleX(t.x); t.y = scaleY(t.y); t.endX = scaleX(t.endX); t.endY = scaleY(t.endY); t.bendX = scaleX(t.bendX); t.bendY = scaleY(t.bendY); t.width *= inscription.size; });
            }
        });
    }
    makeComposition();
    const grain = document.createElement('canvas');
    grain.width = 384; grain.height = 384;
    const grainCtx = grain.getContext('2d');
    const pixels = grainCtx.createImageData(grain.width, grain.height);
    for (let i = 0; i < pixels.data.length; i += 4) {
        const shade = rand() > .5 ? 100 : 255;
        pixels.data[i] = pixels.data[i + 1] = pixels.data[i + 2] = shade;
        pixels.data[i + 3] = rand() * 20;
    }
    grainCtx.putImageData(pixels, 0, 0);

    function resize() {
        const dpr = Math.min(devicePixelRatio || 1, 2);
        canvas.width = Math.round(innerWidth * dpr);
        canvas.height = Math.round(innerHeight * dpr);
        draw(reducedMotion.matches ? (customWords.length ? duration() - 100 : 7000) : (performance.now() - start) % duration());
    }
    function draw(time) {
        const scale = Math.max(canvas.width / width, canvas.height / height);
        ctx.setTransform(scale, 0, 0, scale, (canvas.width - width * scale) / 2, (canvas.height - height * scale) / 2);
        ctx.clearRect(0, 0, width, height);
        if (!effectsMode) {
            ctx.fillStyle = '#e9e1d1'; ctx.fillRect(0, 0, width, height);
            const paper = ctx.createRadialGradient(1000, 400, 80, 960, 540, 1200);
            paper.addColorStop(0, '#faf8f1'); paper.addColorStop(1, '#dfd7c8');
            ctx.fillStyle = paper; ctx.fillRect(0, 0, width, height);
        }
        const fade = customWords.length ? 1 : Math.min(1, Math.max(0, (duration() - time) / 4500));
        renderInk(time, fade, {washes, drops, tendrils, inscriptions});
        if (!effectsMode) {
            ctx.globalAlpha = .55;
            ctx.fillStyle = ctx.createPattern(grain, 'repeat');
            ctx.fillRect(0, 0, width, height);
            ctx.globalAlpha = 1;
        }
    }
    function renderInk(time, fade, composition) {
        const {washes, drops, tendrils, inscriptions} = composition;
        const renderText = () => inscriptions.forEach(item => {
            const appear = Math.max(0, Math.min(1, (time - item.delay) / (customWords.length ? 350 : 1800)));
            ctx.save();
            ctx.globalAlpha = appear * fade;
            ctx.textAlign = 'center'; ctx.textBaseline = 'middle';
            const style = textStyles[effectsMode ? textStyle : 0];
            const family = fontFamilies[effectsMode ? font : 0];
            const weight = effectsMode && font === 13 ? '700' : effectsMode && [7, 14].includes(font) ? '300' : style[1];
            ctx.translate(item.x, item.y);
            if (effectsMode && font === 8) ctx.transform(1, 0, -.13, 1, 0, 0);
            if (effectsMode) {
                ctx.drawImage(texturedText(item, style, family, weight), -350, -150);
            } else {
                ctx.font = `${weight} ${fontSize * item.size}px ${family}`;
                ctx.fillStyle = style[0]; ctx.fillText(item.word, 0, 0, 500 * item.size);
            }
            ctx.restore();
        });
        if (effectsMode) renderText();
        washes.forEach(wash => {
            const progress = Math.max(0, Math.min(1, (time - wash.delay) / wash.speed));
            if (!progress) return;
            const growth = .35 + .65 * (1 - Math.pow(1 - progress, 3));
            const r = wash.radius * growth;
            ctx.save(); ctx.translate(wash.x, wash.y); ctx.rotate(wash.rotation); ctx.scale(1, wash.stretch);
            const gradient = ctx.createRadialGradient(wash.skew * r, -wash.skew * r * .4, 0, 0, 0, r);
            gradient.addColorStop(0, `rgba(17,24,25,${wash.darkness * 1.4 * fade})`);
            gradient.addColorStop(.43, `rgba(25,32,32,${wash.darkness * fade})`);
            gradient.addColorStop(.72, `rgba(37,43,42,${wash.darkness * .72 * fade})`);
            gradient.addColorStop(.94, `rgba(44,50,48,${wash.darkness * .18 * fade})`);
            gradient.addColorStop(1, 'rgba(44,50,48,0)');
            ctx.fillStyle = gradient; ctx.beginPath();
            for (let i = 0; i <= 120; i++) {
                const angle = i / 120 * Math.PI * 2;
                const edge = r * (.74 + .12 * Math.sin(angle * 2 + wash.phase)
                    + .09 * Math.sin(angle * 3 - wash.phase * 2)
                    + .055 * Math.sin(angle * 5 + wash.phase)
                    + .025 * Math.sin(angle * 11 + wash.phase * 3));
                const x = Math.cos(angle) * edge, y = Math.sin(angle) * edge;
                if (i === 0) ctx.moveTo(x, y); else ctx.lineTo(x, y);
            }
            ctx.closePath(); ctx.fill(); ctx.restore();
        });
        tendrils.forEach(line => {
            const progress = Math.max(0, Math.min(1, (time - line.delay) / 1200));
            if (!progress) return;
            // The visible stroke grows out from the impact and narrows at its tip.
            ctx.save(); ctx.strokeStyle = `rgba(30,37,36,${line.alpha * fade})`;
            ctx.lineCap = 'round';
            const segments = Math.ceil(progress * 12);
            for (let i = 0; i < segments; i++) {
                const a = i / 12, b = Math.min(progress, (i + 1) / 12);
                const point = t => [(1-t)*(1-t)*line.x + 2*(1-t)*t*line.bendX + t*t*line.endX,
                    (1-t)*(1-t)*line.y + 2*(1-t)*t*line.bendY + t*t*line.endY];
                const from = point(a), to = point(b);
                ctx.lineWidth = Math.max(.3, line.width * (1 - b));
                ctx.beginPath(); ctx.moveTo(from[0], from[1]); ctx.lineTo(to[0], to[1]); ctx.stroke();
            }
            ctx.restore();
        });
        drops.forEach(drop => {
            const appear = Math.max(0, Math.min(1, (time - drop.delay) / 450));
            if (!appear) return;
            ctx.beginPath(); ctx.arc(drop.x, drop.y, drop.radius * appear, 0, Math.PI * 2);
            ctx.fillStyle = `rgba(27,33,32,${drop.alpha * appear * fade})`; ctx.fill();
        });
        if (!effectsMode) renderText();
    }
    function tick(now) {
        let elapsed = now - start;
        if (elapsed >= duration()) {
            if (customLines.length) {
                lineIndex = (lineIndex + 1) % customLines.length;
                customWords = customLines[lineIndex];
            }
            start = now; elapsed = 0; makeComposition();
        }
        draw(elapsed); frame = requestAnimationFrame(tick);
    }
    function motionChanged() {
        cancelAnimationFrame(frame);
        if (reducedMotion.matches) draw(customWords.length ? duration() - 100 : 7000);
        else { start = performance.now(); makeComposition(); frame = requestAnimationFrame(tick); }
    }
    function closeEditor() { editor.hidden = true; editorError.textContent = ''; }
    document.getElementById('profile-list')?.addEventListener('change', event => {
        if (event.target.value) document.getElementById('profile-name').value = event.target.value;
    });
    document.getElementById('profile-switch')?.addEventListener('click', () => {
        const input = document.getElementById('profile-name');
        const name = input.value.trim();
        if (!/^[a-zA-Z0-9_-]{1,48}$/.test(name)) {
            editorError.textContent = '設定檔名稱限 1～48 個英文字母、數字、底線或連字號。'; input.focus(); return;
        }
        const url = new URL(location.href);
        if (name === 'default') url.searchParams.delete('profile');
        else url.searchParams.set('profile', name);
        location.assign(url.toString());
    });
    document.addEventListener('keydown', event => {
        if (event.key === 'Escape' && !editor.hidden) { closeEditor(); return; }
        if (event.code !== 'Space' || event.repeat || !editor.hidden) return;
        const target = event.target;
        if (target instanceof HTMLElement && (target.isContentEditable || /^(INPUT|TEXTAREA|BUTTON|SELECT)$/.test(target.tagName))) return;
        event.preventDefault(); editor.hidden = false; phrases.focus();
    });
    document.getElementById('cancel').addEventListener('click', closeEditor);
    function parseLines(text) {
        return text.split(/\r?\n/).map(line => line.split(/[,，]/).map(value => value.trim()).filter(Boolean)).filter(line => line.length);
    }
    function playLines(lines) {
        customLines = lines; lineIndex = 0; customWords = customLines[0]; start = performance.now();
        makeComposition();
        if (reducedMotion.matches) draw(duration() - 100);
    }
    async function loadFont(index, text) {
        if (!effectsMode || !document.fonts) return;
        try { await document.fonts.load(`76px ${fontFamilies[index]}`, text || '山靜'); textTextures.clear(); }
        catch (error) { /* Canvas falls back to available fonts when the network is unavailable. */ }
    }
    const apply = document.getElementById('apply');
    apply.addEventListener('click', async () => {
        const lines = parseLines(phrases.value);
        if (!lines.length) { editorError.textContent = '請至少輸入一段文字。'; phrases.focus(); return; }
        const profileInput = document.getElementById('profile-name');
        const profileName = effectsMode ? profileInput.value.trim() : 'default';
        if (effectsMode && !/^[a-zA-Z0-9_-]{1,48}$/.test(profileName)) {
            editorError.textContent = '設定檔名稱限 1～48 個英文字母、數字、底線或連字號。'; profileInput.focus(); return;
        }
        const fontInput = document.getElementById('font-size');
        const newFontSize = effectsMode ? Number(fontInput.value) : 76;
        if (effectsMode && (!fontInput.value.trim() || !Number.isInteger(newFontSize) || newFontSize < 24 || newFontSize > 180)) {
            editorError.textContent = '文字大小請輸入 24 至 180 的整數。'; fontInput.focus(); return;
        }
        apply.disabled = true; editorError.textContent = '';
        try {
            const saveUrl = new URL({{ Illuminate\Support\Js::from($effectsMode ? route('animal-text.effects.save') : route('animal-text.save')) }}, location.href);
            if (effectsMode && profileName !== 'default') saveUrl.searchParams.set('profile', profileName);
            const response = await fetch(saveUrl, {
                method: 'POST', headers: {'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content},
                body: JSON.stringify(effectsMode ? {text: phrases.value, effect: effectSelect.selectedIndex, fontSize: newFontSize, textStyle: textStyleSelect.selectedIndex, font: fontSelect.selectedIndex} : {text: phrases.value})
            });
            if (!response.ok) throw new Error('儲存失敗，請確認文字長度不超過 20000 字並稍後重試。');
            if (effectsMode) {
                effect = effectSelect.selectedIndex; fontSize = newFontSize; textStyle = textStyleSelect.selectedIndex; font = fontSelect.selectedIndex;
                const pageUrl = new URL(location.href);
                if (profileName === 'default') pageUrl.searchParams.delete('profile'); else pageUrl.searchParams.set('profile', profileName);
                history.replaceState(null, '', pageUrl); document.getElementById('current-profile').textContent = profileName; profileInput.value = profileName;
                const profileList = document.getElementById('profile-list');
                if (!Array.from(profileList.options).some(option => option.value === profileName)) profileList.add(new Option(profileName, profileName));
                profileList.value = profileName;
            }
            await loadFont(font, phrases.value); playLines(lines); closeEditor();
        } catch (error) {
            editorError.textContent = error instanceof TypeError ? '無法連線，請稍後重試。' : error.message;
        } finally { apply.disabled = false; }
    });
    addEventListener('resize', resize);
    reducedMotion.addEventListener('change', motionChanged);
    phrases.value = savedText;
    resize(); motionChanged();
    const initialLines = parseLines(savedText);
    if (initialLines.length) {
        playLines(initialLines);
        loadFont(font, savedText).then(() => { if (reducedMotion.matches) draw(duration() - 100); });
    }
})();
</script>
</body>
</html>
