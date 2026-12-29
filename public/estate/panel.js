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
