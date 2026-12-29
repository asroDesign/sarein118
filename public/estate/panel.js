(() => {
 const button=document.querySelector('[data-menu-toggle]');
 const sidebar=document.getElementById('panel-sidebar');
 if(!button || !sidebar)return;
 button.addEventListener('click',()=>{const open=button.getAttribute('aria-expanded')==='true';button.setAttribute('aria-expanded',String(!open));sidebar.classList.toggle('is-open',!open);});
 document.addEventListener('keydown',event=>{if(event.key==='Escape'){sidebar.classList.remove('is-open');button.setAttribute('aria-expanded','false');}});
 document.addEventListener('click',event=>{if(!sidebar.contains(event.target)&&!button.contains(event.target)){sidebar.classList.remove('is-open');button.setAttribute('aria-expanded','false');}});
})();

document.querySelectorAll('[data-delete-listing]').forEach(form => {
    form.addEventListener('submit', event => {
        const title = form.closest('tr').querySelector('.listing-cell strong').textContent;
        if (!window.confirm(`آگهی «${title}» حذف شود؟`)) event.preventDefault();
    });
});

let movingLead;
document.querySelectorAll('.crm-board [data-stage]').forEach(column => {
    column.addEventListener('dragstart', event => {
        movingLead = event.target.closest('article');
        if (movingLead) event.dataTransfer.setData('text/plain', column.dataset.stage);
    });
    column.addEventListener('dragend', () => { movingLead = null; });
    column.addEventListener('dragover', event => { if (movingLead) event.preventDefault(); });
    column.addEventListener('drop', event => {
        event.preventDefault();
        if (!movingLead || column.contains(movingLead)) return;
        const form = movingLead.querySelector('form');
        form.elements.stage.value = column.dataset.stage;
        form.requestSubmit();
    });
});

for (const [field,target] of [['SEO_HOME_TITLE','[data-title]'],['SEO_HOME_DESCRIPTION','[data-description]']]) {
    const input=document.querySelector(`[name="${field}"]`);
    if (!input) continue;
    const show=()=>{document.querySelector(target).textContent=input.value;};
    input.addEventListener('input',show);
    show();
}

// Local calendar display with ISO values for PHP, including Esfand in leap years.
(() => {
    const inputs=document.querySelectorAll('input[type=date],input[type=datetime-local]');
    if (!inputs.length || !window.Intl || !window.HTMLDialogElement) return;
    const month=new Intl.DateTimeFormat('fa-IR-u-ca-persian',{year:'numeric',month:'long'});
    if (month.resolvedOptions().calendar!=='persian') return;
    const day=new Intl.DateTimeFormat('fa-IR-u-ca-persian',{day:'numeric'});
    const label=new Intl.DateTimeFormat('fa-IR-u-ca-persian',{year:'numeric',month:'long',day:'numeric'});
    const iso=d=>[d.getFullYear(),String(d.getMonth()+1).padStart(2,'0'),String(d.getDate()).padStart(2,'0')].join('-');
    const plus=(d,n)=>new Date(d.getFullYear(),d.getMonth(),d.getDate()+n,12);
    const first=d=>{while(month.format(plus(d,-1))===month.format(d)) d=plus(d,-1);return d;};
    const dialog=document.createElement('dialog');
    dialog.className='jalali';
    dialog.innerHTML=`<div class="flex items-center justify-between"><button type="button">ماه قبل</button><b></b><button type="button">ماه بعد</button></div><div class="days"></div><button type="button">بستن</button>`;
    document.body.append(dialog);
    const [prev,next,close]=dialog.querySelectorAll('button');
    const grid=dialog.querySelector('.days');
    let current,field;
    function render(d) {
        current=first(d);
        dialog.querySelector('b').textContent=month.format(current);
        grid.replaceChildren();
        for (const name of ['ش','ی','د','س','چ','پ','ج']) {
            const heading=document.createElement('small');
            heading.textContent=name;
            grid.append(heading);
        }
        for (let i=0;i<(current.getDay()+1)%7;i++) grid.append(document.createElement('span'));
        for (let cell=current;month.format(current)===month.format(cell);cell=plus(cell,1)) {
            const date=iso(cell);
            const b=document.createElement('button');
            b.textContent=day.format(cell);
            b.disabled=Boolean(field.min && date<field.min.slice(0,10));
            if (field.value.startsWith(date)) b.className='selected';
            b.onclick=()=>{
                field.value=date+(field.type==='date'?'':'T'+(field.value.slice(11,16)||'09:00'));
                field.dispatchEvent(new Event('change',{bubbles:true}));
                dialog.close();
            };
            grid.append(b);
        }
    }
    prev.onclick=()=>render(plus(current,-1));
    next.onclick=()=>render(plus(current,32));
    close.onclick=()=>dialog.close();
    inputs.forEach(input=>{
        const trigger=document.createElement('button');
        trigger.type='button';
        trigger.className='text-primary block text-xs mt-2';
        const update=()=>{trigger.textContent=input.value?label.format(new Date(input.value.slice(0,10)+'T12:00:00')):'انتخاب تاریخ شمسی';};
        trigger.onclick=()=>{field=input;render(input.value?new Date(input.value.slice(0,10)+'T12:00:00'):new Date());dialog.showModal();};
        input.addEventListener('change',update);
        input.after(trigger);
        update();
    });
})();

const blocks=document.querySelector('[data-blocks]');
if (blocks) {
    let moving;
    for (const row of Array.from(blocks.children)) {
        row.querySelector('[data-up]').onclick=()=>row.previousElementSibling?.before(row);
        row.querySelector('[data-down]').onclick=()=>row.nextElementSibling?.after(row);
        row.ondragstart=e=>{moving=row;e.dataTransfer.setData('text/plain',row.innerText);};
        row.ondragend=()=>{moving=null;};
        row.ondragover=e=>{if (moving) e.preventDefault();};
        row.ondrop=e=>{
            e.preventDefault();
            if (!moving || moving===row) return;
            const bounds=row.getBoundingClientRect();
            if (e.clientY>bounds.top+bounds.height/2) row.after(moving); else row.before(moving);
        };
    }
}
document.querySelectorAll('[data-source]').forEach(b=>b.addEventListener('click',()=>{
    const field=document.querySelector('#source');
    field.value=b.dataset.source;
    field.focus();
}));
