<div class="editor-toolbar" role="toolbar" aria-label="文字與媒體工具">
    <button type="button" data-command="bold" aria-label="粗體"><strong>B</strong></button>
    <button type="button" data-command="italic" aria-label="斜體"><em>I</em></button>
    <button type="button" data-command="underline" aria-label="底線"><u>U</u></button>
    <label class="font-size-label">文字大小 <select class="font-size-select" aria-label="文字大小"><option value="">選擇字級</option>@for($size = 12; $size <= 96; $size++)<option value="{{ $size }}">{{ $size }} px</option>@endfor</select></label>
    <label class="font-family-label">字型 <select class="font-family-select" aria-label="字型"><option value="">選擇字型</option>@foreach(['基本字型', '特色字型'] as $group)<optgroup label="{{ $group }}">@foreach(config('hahaha-fonts') as $key => $font)@if(($font['group'] ?? null) === $group)<option value="{{ $key }}">{{ $font['label'] }}</option>@endif @endforeach</optgroup>@endforeach</select></label>
    <label class="list-style-label">清單 <select class="list-style-select" aria-label="清單樣式"><option value="">選擇清單</option><optgroup label="項目清單"><option value="disc">實心圓點</option><option value="circle">空心圓點</option><option value="square">方形</option></optgroup><optgroup label="編號清單"><option value="decimal">數字 1, 2, 3</option><option value="lower-alpha">小寫英文字母</option><option value="upper-alpha">大寫英文字母</option><option value="lower-roman">小寫羅馬數字</option><option value="upper-roman">大寫羅馬數字</option></optgroup></select></label>
    <button type="button" data-insert="link">連結</button>
    <button type="button" data-insert="image">線上圖片</button>
    <button type="button" data-insert="video">線上影片</button>
</div>
