document.querySelectorAll('[data-photo]').forEach(button => button.addEventListener('click', () => {document.getElementById('main-photo').src=button.dataset.photo;}));
const share=document.querySelector('[data-share]');
if(share) share.addEventListener('click',async()=>{const status=document.querySelector('[data-share-status]');try{if(navigator.share)await navigator.share({title:document.title,url:location.href});else{await navigator.clipboard.writeText(location.href);status.textContent='لینک آگهی کپی شد.';}}catch(e){if(e.name!=='AbortError')status.textContent='برای اشتراک‌گذاری، آدرس این صفحه را کپی کنید.';}});
if(location.hash.startsWith('#listing-')){const target=document.getElementById(location.hash.slice(1));if(target)target.open=true;}
document.querySelectorAll('.magazine .cover').forEach(image => {
    const fallback = () => { image.src = '/estate/house.svg'; };
    if (image.complete && !image.naturalWidth) fallback();
    else image.addEventListener('error', fallback, { once: true });
});
