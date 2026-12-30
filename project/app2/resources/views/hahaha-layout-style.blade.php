<style>
[data-layout]{display:grid;gap:16px;width:100%;min-width:0;white-space:normal}
[data-layout="full"]{grid-template-columns:minmax(0,1fr)}
[data-layout="halves"]{grid-template-columns:repeat(2,minmax(0,1fr))}
[data-layout="thirds"]{grid-template-columns:repeat(3,minmax(0,1fr))}
[data-layout="rows"]{grid-template-columns:minmax(0,1fr);grid-template-rows:repeat(2,minmax(0,1fr))}
[data-layout="quarters"]{grid-template-columns:repeat(2,minmax(0,1fr));grid-template-rows:repeat(2,minmax(0,1fr))}
[data-layout]>[data-region]{min-width:0;overflow-wrap:anywhere;white-space:pre-wrap}
.page:has([data-layout]){align-content:stretch}
.page-text:has([data-layout]){width:100%}
.page [data-layout],.page-text [data-layout]{height:100%}
li::marker{font-size:var(--marker-size,1em)}
ul[data-list-style="disc"]{list-style-type:disc}ul[data-list-style="circle"]{list-style-type:circle}ul[data-list-style="square"]{list-style-type:square}
ol[data-list-style="decimal"]{list-style-type:decimal}ol[data-list-style="lower-alpha"]{list-style-type:lower-alpha}ol[data-list-style="upper-alpha"]{list-style-type:upper-alpha}ol[data-list-style="lower-roman"]{list-style-type:lower-roman}ol[data-list-style="upper-roman"]{list-style-type:upper-roman}
</style>
