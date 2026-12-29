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
