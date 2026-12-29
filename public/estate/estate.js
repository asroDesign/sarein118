document.querySelectorAll('[data-photo]').forEach(button => button.addEventListener('click', () => {document.getElementById('main-photo').src=button.dataset.photo;}));
const share=document.querySelector('[data-share]');
if(share) share.addEventListener('click',async()=>{const status=document.querySelector('[data-share-status]');try{if(navigator.share)await navigator.share({title:document.title,url:location.href});else{await navigator.clipboard.writeText(location.href);status.textContent='لینک آگهی کپی شد.';}}catch(e){if(e.name!=='AbortError')status.textContent='برای اشتراک‌گذاری، آدرس این صفحه را کپی کنید.';}});
if(location.hash.startsWith('#listing-')){const target=document.getElementById(location.hash.slice(1));if(target)target.open=true;}
document.querySelectorAll('.magazine .cover').forEach(image => {
    const fallback = () => { image.src = '/estate/house.svg'; };
    if (image.complete && !image.naturalWidth) fallback();
    else image.addEventListener('error', fallback, { once: true });
});

const featured = document.querySelector('[data-featured]');
if (featured) {
    const track = featured.querySelector('#featured-track');
    const controls = featured.querySelector('[data-controls]');
    const prev = controls.querySelector('[data-prev]');
    const next = controls.querySelector('[data-next]');
    // The track starts on the right. Measure the cards instead of assuming a fixed mobile width.
    const sync = () => {
        const bounds = track.getBoundingClientRect();
        controls.hidden = track.scrollWidth <= track.clientWidth + 1;
        prev.disabled = track.firstElementChild.getBoundingClientRect().right <= bounds.right + 1;
        next.disabled = track.lastElementChild.getBoundingClientRect().left >= bounds.left - 1;
    };
    function move(direction) {
        const step = track.firstElementChild.offsetWidth + parseFloat(getComputedStyle(track).columnGap);
        track.scrollBy({left: direction * step, behavior: matchMedia('(prefers-reduced-motion: reduce)').matches ? 'instant' : 'smooth'});
    }
    next.addEventListener('click', () => move(-1));
    prev.addEventListener('click', () => move(1));
    track.addEventListener('scroll', sync, {passive:true});
    window.addEventListener('resize', sync);
    sync();
}
