/* GasPrint | Bagian Naila */
// Give quick taps time to show the movement without blocking scroll or keyboard links.
document.querySelectorAll('[data-tilt]').forEach(card=>{
    let start=0,reset;
    function release(){
        card.classList.remove('pressed');
        start=0;
    }
    card.addEventListener('pointerdown',event=>{
        if(event.pointerType==='mouse'||!event.isPrimary)return;
        clearTimeout(reset);
        start=performance.now();
        card.classList.add('pressed');
    });
    card.addEventListener('pointercancel',release);
    card.addEventListener('pointerup',()=>{reset=setTimeout(release,340)});
    card.addEventListener('click',event=>{
        const link=event.target.closest('a[href]');
        if(!link||!start||!event.detail||event.defaultPrevented||event.ctrlKey||event.metaKey||event.shiftKey||event.altKey||matchMedia('(prefers-reduced-motion:reduce)').matches)return;
        const delay=220-(performance.now()-start);
        if(delay<=0)return;
        event.preventDefault();
        setTimeout(()=>location.assign(link.href),delay);
    });
    window.addEventListener('pageshow',release);
});
