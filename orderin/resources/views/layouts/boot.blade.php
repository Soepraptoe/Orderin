<div id="orderin-boot" class="boot-overlay" aria-hidden="true">
    <div class="boot-card">
        <div class="boot-mark-wrap">
            <span class="boot-ring"></span>
            <span class="boot-mark">
                <svg viewBox="0 0 24 24"><path d="M4 4h5v5H4zm11 0h5v5h-5zM4 15h5v5H4zm11 0h5v5h-5zm-4-4h2v2h-2z"/></svg>
            </span>
        </div>
        <div class="boot-brand">ORDERIN<span>!</span></div>
        <div class="boot-tagline">order tanpa ribet, bayar tanpa antre</div>
        <div class="boot-bar"><span></span></div>
    </div>
</div>
<script>
(function () {
    var el = document.getElementById('orderin-boot');
    if (!el) return;
    try {
        if (sessionStorage.getItem('orderin_booted') === '1') {
            el.remove();
            return;
        }
        sessionStorage.setItem('orderin_booted', '1');
    } catch (e) {}

    var reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var delay = reduced ? 150 : 1250;
    setTimeout(function () {
        el.classList.add('is-done');
        setTimeout(function () {
            el.remove();
        }, 420);
    }, delay);
})();
</script>

