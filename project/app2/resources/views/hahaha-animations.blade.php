<script>
function animateHahahaPage(element, effect, direction = 'next') {
    element.getAnimations().forEach(animation => animation.cancel());
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    const sign = direction === 'prev' ? -1 : 1;
    const effects = {
        'flip': [{transform:`rotateY(${-65 * sign}deg)`,opacity:.45},{transform:'rotateY(0)',opacity:1}],
        'fade': [{opacity:0},{opacity:1}],
        'slide': [{transform:`translateX(${sign * 18}%)`,opacity:0},{transform:'translateX(0)',opacity:1}],
        'rise': [{transform:'translateY(18%)',opacity:0},{transform:'translateY(0)',opacity:1}],
        'fall': [{transform:'translateY(-18%)',opacity:0},{transform:'translateY(0)',opacity:1}],
        'zoom-in': [{transform:'scale(.75)',opacity:0},{transform:'scale(1)',opacity:1}],
        'zoom-out': [{transform:'scale(1.2)',opacity:0},{transform:'scale(1)',opacity:1}],
        'rotate': [{transform:`rotate(${sign * 12}deg) scale(.85)`,opacity:0},{transform:'rotate(0) scale(1)',opacity:1}],
        'swing': [{transform:`rotate(${sign * 10}deg)`,opacity:0},{transform:`rotate(${-sign * 4}deg)`,opacity:1},{transform:'rotate(0)',opacity:1}],
        'bounce': [{transform:'translateY(15%)',opacity:0},{transform:'translateY(-4%)',opacity:1},{transform:'translateY(0)',opacity:1}],
        'blur': [{filter:'blur(14px)',opacity:0},{filter:'blur(0)',opacity:1}],
        'wipe': [{clipPath: sign > 0 ? 'inset(0 100% 0 0)' : 'inset(0 0 0 100%)'},{clipPath:'inset(0 0 0 0)'}],
        'curtain': [{clipPath:'inset(50% 0 50% 0)'},{clipPath:'inset(0 0 0 0)'}],
        'tilt': [{transform:`translateX(${sign * 12}%) rotate(${sign * 5}deg)`,opacity:0},{transform:'translateX(0) rotate(0)',opacity:1}],
        'pop': [{transform:'scale(.7)',opacity:0},{transform:'scale(1.06)',opacity:1},{transform:'scale(1)',opacity:1}],
    };
    element.animate(effects[effect] || effects.flip, {duration:520, easing:'ease-out'});
}
</script>
