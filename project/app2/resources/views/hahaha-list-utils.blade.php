<script>
function updateHahahaListMarkers(root) {
    function firstTextParent(node) {
        for (const child of node.childNodes) {
            if (child.nodeType === Node.TEXT_NODE && child.nodeValue.trim()) return child.parentElement;
            if (child.nodeType === Node.ELEMENT_NODE && !['UL', 'OL'].includes(child.tagName)) {
                const found = firstTextParent(child);
                if (found) return found;
            }
        }
        return null;
    }
    root.querySelectorAll('li').forEach(item => {
        const first = firstTextParent(item);
        if (first) item.style.setProperty('--marker-size', getComputedStyle(first).fontSize);
        else item.style.removeProperty('--marker-size');
    });
}
</script>
