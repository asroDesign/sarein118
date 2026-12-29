import {toJalaali, toGregorian, jalaaliMonthLength} from 'jalaali-js';

// Work on calendar days, never UTC timestamps. The hidden controls keep Laravel's
// date and Tehran wall-clock contracts, including native min/max and required.
const months = ['فروردین','اردیبهشت','خرداد','تیر','مرداد','شهریور','مهر','آبان','آذر','دی','بهمن','اسفند'];
const weekdays = ['شنبه','یکشنبه','دوشنبه','سه‌شنبه','چهارشنبه','پنجشنبه','جمعه'];
const fa = value => String(value).replace(/\d/g, d => '۰۱۲۳۴۵۶۷۸۹'[d]);
const pad = n => String(n).padStart(2,'0');
const parse = iso => toJalaali(...iso.slice(0,10).split('-').map(Number));
const isoDay = ({gy,gm,gd}) => `${gy}-${pad(gm)}-${pad(gd)}`;
const caption = ({jy,jm,jd}) => `${fa(jd)} ${months[jm-1]} ${fa(jy)}`;
const now = new Intl.DateTimeFormat('en-CA',{timeZone:'Asia/Tehran',year:'numeric',month:'2-digit',day:'2-digit'});
function today() {
    const parts = Object.fromEntries(now.formatToParts(new Date()).map(p=>[p.type,p.value]));
    return `${parts.year}-${parts.month}-${parts.day}`;
}

class JalaliPicker extends HTMLElement {
    connectedCallback() {
        if (this.trigger || !window.HTMLDialogElement?.prototype.showModal) return;
        const input = this.querySelector('input');
        const timed = input.type==='datetime-local';
        const name = input.labels[0]?.textContent.trim() || 'تاریخ';
        const trigger = document.createElement('button');
        this.trigger = trigger;
        trigger.type='button';
        trigger.className='date-trigger';
        trigger.setAttribute('aria-haspopup','dialog');
        trigger.innerHTML='<span></span><svg aria-hidden="true" class="p-icon"><use href="/estate/solar.svg#i-calendar"/></svg>';
        const update = () => {
            const text = input.value ? caption(parse(input.value)) + (timed ? '، '+fa(input.value.slice(11,16)) : '') : 'انتخاب تاریخ شمسی';
            trigger.firstElementChild.textContent=text;
            trigger.setAttribute('aria-label',`${name}، ${text}`);
            trigger.disabled=input.disabled;
        };
        const open = () => this.open(input, timed, name);
        trigger.onclick = open;
        input.addEventListener('invalid',event=>{
            event.preventDefault();
            if (!document.querySelector('dialog[open]')) open();
        });
        input.addEventListener('change',update);
        input.form?.addEventListener('reset',()=>queueMicrotask(update));
        update();
        input.before(trigger);
        input.hidden=true;
    }

    open(input, timed, name) {
        const current=today();
        const min=input.min.slice(0,10), max=input.max.slice(0,10);
        const allowed=date=>(!min || date>=min) && (!max || date<=max);
        let selected=input.value.slice(0,10);
        const initial=selected || (allowed(current) ? current : min && min>current ? min : max);
        const {jy,jm}=parse(initial);
        const dialog=document.createElement('dialog');
        dialog.className='jalali';
        dialog.setAttribute('aria-label','تقویم شمسی، '+name);
        dialog.innerHTML=`
          <header><strong></strong><button type="button" data-cancel aria-label="بستن"><svg class="p-icon" aria-hidden="true"><use href="/estate/solar.svg#i-close"/></svg></button></header>
          <div class="date-nav">
            <button type="button" data-prev aria-label="ماه قبل"><svg class="p-icon rotate-180" aria-hidden="true"><use href="/estate/solar.svg#i-arrow"/></svg></button>
            <select aria-label="ماه"></select><select aria-label="سال"></select>
            <button type="button" data-next aria-label="ماه بعد"><svg class="p-icon" aria-hidden="true"><use href="/estate/solar.svg#i-arrow"/></svg></button>
          </div>
          <div class="days"></div>
          <p class="date-selection" aria-live="polite"></p>
          <div class="date-time"><span>ساعت تهران</span><div dir="ltr"><select aria-label="ساعت"></select> : <select aria-label="دقیقه"></select></div></div>
          <footer><button type="button" data-today>امروز</button><button type="button" data-clear>پاک کردن</button><button type="button" data-apply>تأیید</button></footer>`;
        const get=selector=>dialog.querySelector(selector);
        const [month,year,hour,minute]=dialog.querySelectorAll('select');
        const grid=get('.days'), apply=get('[data-apply]');
        get('strong').textContent=name;
        months.forEach((title,i)=>month.add(new Option(title,i+1)));
        const base=parse(current).jy;
        const start=min ? parse(min).jy : Math.min(base-120,jy);
        const end=max ? parse(max).jy : Math.max(base+100,jy);
        for(let y=start;y<=end;y++) year.add(new Option(fa(y),y));
        year.value=jy;
        month.value=jm;
        if(timed) {
            for(let i=0;i<60;i++) {
                if(i<24) hour.add(new Option(fa(pad(i)),pad(i)));
                minute.add(new Option(fa(pad(i)),pad(i)));
            }
            hour.value=input.value.slice(11,13)||'09';
            minute.value=input.value.slice(14,16)||'00';
        } else {
            get('.date-time').remove();
            get('.date-selection').hidden=true;
        }
        function updateSelection() {
            apply.disabled=!selected || !allowed(selected);
            get('.date-selection').textContent=apply.disabled ? 'یک روز را انتخاب کنید' : caption(parse(selected));
        }
        function save(value) {
            input.value=value;
            input.dispatchEvent(new Event('input',{bubbles:true}));
            input.dispatchEvent(new Event('change',{bubbles:true}));
            dialog.close();
        }
        function commit() {
            if(selected && allowed(selected)) save(selected+(timed ? `T${hour.value}:${minute.value}` : ''));
        }
        function render() {
            const y=Number(year.value), m=Number(month.value);
            const {gy,gm,gd}=toGregorian(y,m,1);
            const offset=(new Date(Date.UTC(gy,gm-1,gd)).getUTCDay()+1)%7;
            get('[data-prev]').disabled=y===start && m===1;
            get('[data-next]').disabled=y===end && m===12;
            updateSelection();
            grid.replaceChildren();
            weekdays.forEach(name=>{
                const heading=document.createElement('abbr');
                heading.title=name;
                heading.textContent=name[0];
                grid.append(heading);
            });
            for(let i=0;i<offset;i++) grid.append(document.createElement('span'));
            for(let d=1;d<=jalaaliMonthLength(y,m);d++) {
                const date=isoDay(toGregorian(y,m,d));
                const button=document.createElement('button');
                button.type='button';
                button.disabled=!allowed(date);
                button.dataset.date=date;
                button.textContent=fa(d);
                button.setAttribute('aria-label',caption({jy:y,jm:m,jd:d}));
                button.setAttribute('aria-pressed',String(selected===date));
                if(date===current) button.setAttribute('aria-current','date');
                button.onclick=()=>{
                    selected=date;
                    if(!timed) return commit();
                    grid.querySelector('[aria-pressed=true]')?.setAttribute('aria-pressed','false');
                    button.setAttribute('aria-pressed','true');
                    updateSelection();
                };
                grid.append(button);
            }
        }
        function move(delta) {
            const index=month.selectedIndex+delta;
            year.selectedIndex+=Math.floor(index/12);
            month.selectedIndex=(index+12)%12;
            render();
        }
        year.onchange=month.onchange=render;
        get('[data-prev]').onclick=()=>move(-1);
        get('[data-next]').onclick=()=>move(1);
        get('[data-today]').disabled=!allowed(current);
        get('[data-today]').onclick=()=>{
            selected=current;
            if(!timed) return commit();
            year.value=parse(current).jy;
            month.value=parse(current).jm;
            render();
        };
        get('[data-clear]').hidden=input.required;
        get('[data-clear]').onclick=()=>save('');
        get('[data-cancel]').onclick=()=>dialog.close();
        apply.hidden=!timed;
        apply.onclick=commit;
        dialog.onclose=()=>{dialog.remove();this.trigger.focus();};
        render();
        document.body.append(dialog);
        dialog.showModal();
        (grid.querySelector('[aria-pressed=true]:enabled') || grid.querySelector('[aria-current]:enabled') || month).focus();
    }
}
customElements.define('jalali-picker',JalaliPicker);
