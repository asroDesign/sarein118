import qr from 'qrcode-generator';

const listing = document.querySelector('[data-listing]')?.dataset.listing;
function record(kind, id) {
    const token = document.querySelector('meta[name="csrf-token"]')?.content;
    if (!token || !navigator.sendBeacon) return;
    const body = new FormData();
    body.set('_token', token);
    body.set('kind', kind);
    if (id) body.set('listing_id', id);
    navigator.sendBeacon('/estate/event', body);
}
if (listing) record('view',listing);
document.querySelectorAll('a[href^="tel:"]').forEach(link => {
    link.addEventListener('click', () => record('phone',link.closest('.contact-card') ? listing : null));
});
function read(key) {
    try { return JSON.parse(localStorage.getItem(key) || '[]').filter(id=>/^\d+$/.test(id)).slice(0,4); }
    catch { return []; }
}
function store(key,value) {
    try { localStorage.setItem(key,JSON.stringify(value)); } catch { /* restricted browser storage */ }
}
const recent = read('estate-recent');
if (listing) store('estate-recent',[listing,...recent.filter(id=>id!==listing)].slice(0,4));
const linkFor = ids => '/compare?'+ids.map(id=>'ids[]='+id).join('&');
if (recent.length) document.querySelectorAll('[data-recent]').forEach(a=>{
    a.hidden=false;
    a.href=linkFor(recent)+'&recent=1';
});
let chosen = read('estate-compare');
const toggles = document.querySelectorAll('[data-compare]');
function refresh() {
    toggles.forEach(b=>{
        const active=chosen.includes(b.dataset.compare);
        b.setAttribute('aria-pressed',String(active));
        b.textContent=active?'حذف از مقایسه':'مقایسه';
    });
    document.querySelectorAll('[data-comparison]').forEach(a=>{
        a.hidden=!chosen.length;
        a.href=linkFor(chosen);
        a.textContent=`مقایسه (${chosen.length})`;
    });
}
toggles.forEach(b=>b.addEventListener('click',()=>{
    const id=b.dataset.compare;
    if (chosen.includes(id)) chosen=chosen.filter(item=>item!==id);
    else if (chosen.length<4) chosen.push(id);
    else return alert('حداکثر چهار ملک قابل مقایسه است.');
    store('estate-compare',chosen);
    refresh();
}));
window.addEventListener('pageshow',()=>{ chosen=read('estate-compare');refresh(); });
refresh();
document.querySelector('[data-clear-compare]')?.addEventListener('click',()=>store('estate-compare',[]));
document.querySelector('[data-toggle-list]')?.addEventListener('click',event=>{
    const list=document.querySelector('.s118-property-grid').classList.toggle('as-list');
    event.currentTarget.textContent=list?'نمای شبکه‌ای':'نمای فهرستی';
});
const dialog=document.querySelector('#lightbox');
if (dialog) {
    const image=dialog.querySelector('img');
    const photos=Array.from(document.querySelectorAll('[data-photo]'),b=>b.dataset.photo);
    const main=document.querySelector('#main-photo');
    if (!photos.length) photos.push(main.src);
    let index=0;
    function move(step) {
        index=(index+step+photos.length)%photos.length;
        image.src=photos[index];
        image.classList.remove('zoomed');
    }
    document.querySelector('.gallery').addEventListener('click',()=>{
        index=Math.max(0,photos.indexOf(main.getAttribute('src')));
        move(0);
        dialog.showModal();
    });
    dialog.querySelector('[data-close]').onclick=()=>dialog.close();
    dialog.querySelector('[data-zoom]').onclick=()=>image.classList.toggle('zoomed');
    for (const [key,step] of [['prev',-1],['next',1]]) {
        const btn=dialog.querySelector(`[data-${key}]`);
        btn.hidden=photos.length<2;
        btn.onclick=()=>move(step);
    }
    dialog.onkeydown=e=>{ if (e.key==='ArrowLeft') move(1); if (e.key==='ArrowRight') move(-1); };
    let start;
    image.ontouchstart=e=>{start=e.touches[0].clientX;};
    image.ontouchend=e=>{
        const dx=e.changedTouches[0].clientX-start;
        if (!image.classList.contains('zoomed') && Math.abs(dx)>60) move(dx>0?1:-1);
    };
}
document.querySelector('[data-print]')?.addEventListener('click',()=>window.print());
const badge=document.querySelector('[data-qr]');
if (badge) {
    const code=qr(0,'M');
    code.addData(badge.dataset.qr);
    code.make();
    badge.innerHTML=code.createSvgTag(3,12);
}
const calculators={
    rent:(deposit,rent,next,rate)=>rent+(deposit-next)*rate/100,
    deposit:(deposit,rent,next,rate)=>deposit+(rent-next)*100/rate,
    loan:(amount,rate,n)=>Number.isInteger(n) && n>0 ? (rate?amount*rate/1200/(1-(1+rate/1200)**-n):amount/n) : NaN,
    fee:(value,rate,tax)=>value*rate/100*(1+tax/100),
    meter:(amount,size)=>amount/size,
    yield:(amount,rent,cost)=>(12*rent-cost)*100/amount,
    build:(area,price,fixed)=>area*price+fixed,
    power:(cash,loan,cost)=>cash+loan-cost,
    buy:(price,deposit,rent,rate,cost)=>12*rent+(deposit-price)*rate/100-cost
};
document.querySelectorAll('[data-calc]').forEach(form=>{
    const output=form.querySelector('output');
    const key=form.dataset.calc;
    form.oninput=()=>{output.value='—';};
    form.onsubmit=e=>{
        e.preventDefault();
        const result=calculators[key](...Array.from(form.querySelectorAll('input'),i=>i.valueAsNumber));
        output.value=Number.isFinite(result) && (result>=0 || ['yield','buy'].includes(key))
            ? result.toLocaleString('fa-IR',{maximumFractionDigits:key==='yield'?2:0})+(key==='yield'?'٪':' تومان')
            : 'مقادیر ورودی را بررسی کنید';
    };
});

const mapSection=document.querySelector('[data-map]');
mapSection?.addEventListener('toggle',()=>{
    if (!mapSection.open || mapSection.dataset.loaded) return;
    mapSection.dataset.loaded='1';
    const css=document.createElement('link');
    css.rel='stylesheet';
    css.href='/estate/map.css';
    css.onload=()=>{
        const script=document.createElement('script');
        script.src='/estate/map.js';
        document.head.append(script);
    };
    document.head.append(css);
});
const search=document.querySelector('.s118-search-form');
if (search) {
    let timer,controller;
    const hints=document.querySelector('#estate-hints');
    search.elements.q.addEventListener('input',event=>{
        clearTimeout(timer);
        controller?.abort();
        hints.replaceChildren();
        const term=event.target.value.trim();
        if (term.length<2) return;
        timer=setTimeout(async()=>{
            controller=new AbortController();
            try {
                const res=await fetch('/estate-hints?q='+encodeURIComponent(term),{signal:controller.signal,headers:{Accept:'application/json'}});
                if (res.ok) hints.replaceChildren(...(await res.json()).map(title=>new Option(title,title)));
            } catch { /* ordinary form search remains available */ }
        },350);
    });
    const key='estate-searches';
    let history=[];
    try { history=JSON.parse(localStorage.getItem(key)||'[]').filter(x=>typeof x==='string').slice(0,8); } catch { /* empty */ }
    function display() {
        const target=search.querySelector('[data-searches]');
        target.replaceChildren();
        history.forEach(entry=>{
            const a=document.createElement('a');
            const params=new URLSearchParams(entry);
            a.href=location.pathname+'?'+params.toString()+'#listings';
            a.className='pill';
            a.textContent=Array.from(params,([name,value])=>{
                const input=search.elements.namedItem(name);
                if (!input) return '';
                if (input.options) return Array.from(input.options).find(o=>o.value===value)?.textContent.trim();
                return (name==='min'?'از ':name==='max'?'تا ':'')+value;
            }).join(' · ');
            target.append(a);
        });
    }
    function save() {
        const params=new URLSearchParams(Array.from(new FormData(search)).filter(([,v])=>v));
        const entry=params.toString();
        history=[entry,...history.filter(item=>item!==entry)].slice(0,8);
        store(key,history);
        display();
    }
    search.addEventListener('submit',save);
    search.querySelector('[data-save-search]').onclick=save;
    search.querySelector('[data-clear-search]').onclick=()=>{history=[];store(key,[]);display();};
    display();
}
if ('serviceWorker' in navigator && document.body.classList.contains('estate-site') && window.isSecureContext) {
    navigator.serviceWorker.register('/estate-sw.js').catch(()=>{});
}
const nightButton=document.querySelector('[data-night]');
if (nightButton) {
    function setNight(on) {
        document.documentElement.dataset.theme=on?'estate-night':'estate';
        nightButton.setAttribute('aria-pressed',String(on));
    }
    try { setNight(localStorage.getItem('estate-night')==='true'); } catch { /* light by default */ }
    nightButton.onclick=()=>{
        const next=document.documentElement.dataset.theme!=='estate-night';
        setNight(next);
        store('estate-night',next);
    };
}

// Never compare a monthly payment or a deposit against a purchase price.
for (const selector of ['select[name=rental_type]','.s118-search-form select[name=type]']) {
    const select=document.querySelector(selector);
    if (!select) continue;
    const update=()=>{
        const kind=select.selectedOptions[0]?.dataset.kind;
        const all=select.name==='type' && !select.value;
        const rental=['deposit','monthly'].includes(kind);
        for(const name of ['min','max','min_budget','max_budget','deposit_max','rent_max','max_deposit','max_rent']) {
            const input=select.form.elements[name];
            if(!input) continue;
            const visible=all || (name.includes('rent') ? kind==='monthly' : name.includes('deposit') ? rental : !rental);
            input.disabled=!visible;
            input.closest('label').hidden=!visible;
        }
    };
    select.addEventListener('change',update);
    update();
}
const panoramas=document.querySelectorAll('[data-panorama]');
let tourViewer;
for (const button of panoramas) button.addEventListener('click',()=>{
    if (!window.pannellum) return;
    tourViewer?.destroy();
    for (const scene of panoramas) scene.setAttribute('aria-pressed',String(scene===button));
    document.querySelector('#panorama').hidden=false;
    tourViewer=window.pannellum.viewer('panorama',{
        type:'equirectangular',panorama:button.dataset.panorama,yaw:Number(button.dataset.yaw),autoLoad:true,escapeHTML:true
    });
});
