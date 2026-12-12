import flatpickr from 'flatpickr';
import { Indonesian } from 'flatpickr/dist/l10n/id.js';
import 'flatpickr/dist/flatpickr.min.css';

function start() {
    // M7-D1-R1A-R2: reuse the existing dynamic calendar engine.
    const root = document.getElementById('m2a') || document.getElementById('m7-master-form');
    const universal = root?.id === 'm7-master-form';
    if (!root || !root.querySelector('#m2b-persons')) return;
    const selector = universal ? '#m2b-persons input[data-field="tanggal"]' : '#m2-tanggal, input[data-field="tanggal"], input[data-rep-birth], .m2d-other label:nth-child(4) input';
    const instances = new Map();
    const parse = value => {
        const m = /^(\d{2})-(\d{2})-(\d{4})$/.exec(value);
        if (!m) return undefined;
        const d = new Date(+m[3], +m[2]-1, +m[1]);
        return +m[3]>=1900 && d.getFullYear()===+m[3] && d.getMonth()===+m[2]-1 && d.getDate()===+m[1] ? d : undefined;
    };
    function syncYear(fp) {
        const year=fp.calendarContainer?.querySelector('.m3e-rep-year');
        if(year) year.value=String(fp.currentYear);
    }
    function init(el) {
        if (instances.has(el) || el._flatpickr || el.readOnly || el.disabled) return;
        const birth = el.id !== 'm2-tanggal';
        const original = el.value;
        const fp = flatpickr(el, {locale: Indonesian, dateFormat:'d-m-Y', allowInput:true,
            ...(el.matches('[data-rep-birth]') ? {static:true, clickOpens:true} : (el.closest('dialog') ? {appendTo:el.closest('dialog')} : {})), disableMobile:true, minDate:new Date(1900,0,1), maxDate:birth?new Date():new Date(9999,11,31),
            parseDate:(value,format)=>format==='d-m-Y'?parse(value):flatpickr.parseDate(value,format),
            onOpen:(_,__,instance)=>{const d=parse(el.value); if(d && (!birth || d<=new Date())) {instance.setDate(d,false); instance.jumpToDate(d);} else if(!el.value) instance.clear(false); syncYear(instance);},
            onMonthChange:(_,__,instance)=>syncYear(instance),
            onYearChange:(_,__,instance)=>syncYear(instance),
            onChange:()=>{el.setCustomValidity('');}
        });
        if (original && !fp.selectedDates.length) el.value=original;
        instances.set(el,fp);
        el.removeAttribute('inputmode');
        if (universal) {
            const header = fp.calendarContainer.querySelector('.flatpickr-current-month');
            if (header) {
                const year = document.createElement('select');
                year.className = 'm3e-rep-year';
                year.setAttribute('aria-label','Pilih tahun');
                year.style.cssText = 'width:42%;font-size:14px;background:white;color:#25334f;border:1px solid #cbd5e1';
                const nativeYear = header.querySelector('.numInputWrapper');
                if (nativeYear) nativeYear.style.display = 'none';
                const month = header.querySelector('.flatpickr-monthDropdown-months');
                if (month) month.style.width = '55%';
                for (let y = new Date().getFullYear(); y >= 1900; y--) year.add(new Option(String(y),String(y)));
                header.append(year);
                syncYear(fp);
                year.addEventListener('change',()=>{fp.changeYear(Number(year.value));syncYear(fp);});
            }
        }
        if (el.matches('[data-rep-birth]')) {
            const header=fp.calendarContainer.querySelector('.flatpickr-current-month');
            if(header){
                const year=document.createElement('select');
                year.className='m3e-rep-year'; year.setAttribute('aria-label','Pilih tahun');
                for(let y=new Date().getFullYear();y>=1900;y--){const option=document.createElement('option');option.value=String(y);option.textContent=String(y);year.append(option);}
                header.append(year); syncYear(fp);
                year.addEventListener('change',()=>{fp.changeYear(Number(year.value));syncYear(fp);});
            }
            const button=document.createElement('button');
            button.type='button'; button.className='m3e-rep-calendar-open';
            button.textContent='Pilih tanggal'; button.setAttribute('aria-label','Buka kalender tanggal lahir');
            el.parentElement.append(button);
            fp.config.ignoredFocusElements.push(button);
            button.addEventListener('mousedown',e=>e.preventDefault());
            button.addEventListener('click',e=>{e.preventDefault(); const d=parse(el.value); if(d && d<=new Date()){fp.setDate(d,false);fp.jumpToDate(d);} fp.open();syncYear(fp);});
            el.addEventListener('input',()=>{const d=parse(el.value);if(d && d<=new Date()){fp.setDate(d,false);fp.jumpToDate(d);syncYear(fp);}});
        }
    }
    function scan() {
        for (const [el,fp] of instances) if (!root.contains(el)) {fp.destroy();instances.delete(el);}
        root.querySelectorAll(selector).forEach(init);
    }
    root.addEventListener('focusin',e=>{if(e.target.matches(selector))init(e.target);});
    root.addEventListener('change',e=>{
        const el=e.target, fp=instances.get(el); if(!fp)return;
        const raw=el.value, d=parse(raw), birth=el.id!=='m2-tanggal';
        if(raw && (!d || (birth && d>new Date()))) {el.setCustomValidity('Gunakan tanggal yang valid (dd-mm-yyyy).');return;}
        el.setCustomValidity('');
        if(raw !== (fp.selectedDates[0]?fp.formatDate(fp.selectedDates[0],'d-m-Y'):'')) fp.setDate(raw,false,'d-m-Y');
    },true);
    new MutationObserver(scan).observe(root,{childList:true,subtree:true,attributes:true,attributeFilter:['disabled']});
    scan();
    const time = root.querySelector('#m2-pukul');
    if (time && !time._flatpickr) {
        const valid = v => /^([01]\d|2[0-3]):[0-5]\d$/.test(v);
        flatpickr(time, {locale: Indonesian, enableTime:true, noCalendar:true,
            dateFormat:'H:i', time_24hr:true, allowInput:true, disableMobile:true,
            onOpen:(_,__,instance)=>{if(valid(time.value)) instance.setDate(time.value,false,'H:i');},
            onChange:()=>time.setCustomValidity('')});
        const check = ()=>time.setCustomValidity(!time.value || valid(time.value)?'':'Gunakan pukul HH:mm (24 jam).');
        time.addEventListener('input',check);
        time.addEventListener('change',check);
    }
}
if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',start,{once:true});else start();

// M7-D1-R1A-R1: reuse the existing Flatpickr imports for universal master heads.
function startUniversalHead() {
    const root = document.getElementById('m7-master-form');
    if (!root) return;
    const date = root.querySelector('#m7-date');
    const time = root.querySelector('#m7-pukul');
    const parse = value => {
        const m = /^(\d{2})-(\d{2})-(\d{4})$/.exec(value);
        if (!m) return undefined;
        const d = new Date(+m[3], +m[2]-1, +m[1]);
        return +m[3]>=1900 && d.getFullYear()===+m[3] && d.getMonth()===+m[2]-1 && d.getDate()===+m[1] ? d : undefined;
    };
    if (date && !date._flatpickr) {
        flatpickr(date, {locale: Indonesian, dateFormat:'d-m-Y', allowInput:true, disableMobile:true,
            minDate:new Date(1900,0,1), maxDate:new Date(9999,11,31),
            parseDate:(value,format)=>format==='d-m-Y'?parse(value):flatpickr.parseDate(value,format),
            onOpen:(_,__,fp)=>{const d=parse(date.value);if(d){fp.setDate(d,false);fp.jumpToDate(d);}else if(!date.value)fp.clear(false);},
            onChange:()=>{date.dispatchEvent(new Event('input',{bubbles:true}));}
        });
        date.removeAttribute('inputmode');
    }
    if (time && !time._flatpickr) {
        const valid = v => /^([01]\d|2[0-3])\.[0-5]\d$/.test(v);
        flatpickr(time,{locale:Indonesian,enableTime:true,noCalendar:true,dateFormat:'H.i',time_24hr:true,allowInput:true,disableMobile:true,
            onOpen:(_,__,fp)=>{if(valid(time.value))fp.setDate(time.value,false,'H.i');},
            onChange:()=>time.setCustomValidity('')});
        const check=()=>time.setCustomValidity(!time.value||valid(time.value)?'':'Gunakan pukul HH.mm (24 jam).');
        time.addEventListener('input',check);time.addEventListener('change',check);
    }
}
if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',startUniversalHead,{once:true});else startUniversalHead();


// M9-04-R1: reuse existing Flatpickr imports; scoped to Proses only.
function startM904Calendar() {
    const root = document.getElementById('m904');
    if (!root) return;
    const parse = value => {
        const m = /^(\d{2})-(\d{2})-(\d{4})$/.exec(value);
        if (!m || +m[3] < 1000) return undefined;
        const d = new Date(+m[3], +m[2]-1, +m[1]);
        return d.getFullYear()===+m[3] && d.getMonth()===+m[2]-1 && d.getDate()===+m[1] ? d : undefined;
    };
    for (const el of root.querySelectorAll('[data-date]')) {
        if (el._flatpickr) continue;
        const button = root.querySelector('[data-calendar="'+el.dataset.date+'"]');
        const fp = flatpickr(el, {locale:Indonesian,dateFormat:'d-m-Y',allowInput:true,disableMobile:true,clickOpens:false,
            minDate:new Date(1000,0,1),maxDate:new Date(9999,11,31),
            parseDate:(value,format)=>format==='d-m-Y'?parse(value):flatpickr.parseDate(value,format),
            onChange:()=>el.dispatchEvent(new Event('input',{bubbles:true}))});
        fp.config.ignoredFocusElements.push(button);
        button.addEventListener('mousedown',e=>e.preventDefault());
        button.addEventListener('click',()=>{const raw=el.value,d=parse(raw);if(d){fp.setDate(d,false);fp.jumpToDate(d);}else if(!raw)fp.clear(false);fp.open();});
        // Preserve invalid manual text so the existing inline validator can report it.
        el.addEventListener('blur',e=>{if(el.value&&!parse(el.value)){e.stopImmediatePropagation();el.dispatchEvent(new Event('input',{bubbles:true}));}},true);
    }
}
if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',startM904Calendar,{once:true});else startM904Calendar();


// M9-05B: reuse existing Flatpickr imports; scoped to Proses only.
function startM905BCalendar() {
    const root = document.getElementById('m905b');
    if (!root) return;
    const parse = value => {
        const m = /^(\d{2})-(\d{2})-(\d{4})$/.exec(value);
        if (!m || +m[3] < 1000) return undefined;
        const d = new Date(+m[3], +m[2]-1, +m[1]);
        return d.getFullYear()===+m[3] && d.getMonth()===+m[2]-1 && d.getDate()===+m[1] ? d : undefined;
    };
    for (const el of root.querySelectorAll('[data-date]')) {
        if (el._flatpickr) continue;
        const button = root.querySelector('[data-calendar="'+el.dataset.date+'"]');
        const fp = flatpickr(el, {locale:Indonesian,dateFormat:'d-m-Y',allowInput:true,disableMobile:true,clickOpens:false,
            minDate:new Date(1000,0,1),maxDate:new Date(9999,11,31),
            parseDate:(value,format)=>format==='d-m-Y'?parse(value):flatpickr.parseDate(value,format),
            onChange:()=>el.dispatchEvent(new Event('input',{bubbles:true}))});
        fp.config.ignoredFocusElements.push(button);
        button.addEventListener('mousedown',e=>e.preventDefault());
        button.addEventListener('click',()=>{const raw=el.value,d=parse(raw);if(d){fp.setDate(d,false);fp.jumpToDate(d);}else if(!raw)fp.clear(false);fp.open();});
        // Preserve invalid manual text so the existing inline validator can report it.
        el.addEventListener('blur',e=>{if(el.value&&!parse(el.value)){e.stopImmediatePropagation();el.dispatchEvent(new Event('input',{bubbles:true}));}},true);
    }
}
if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',startM905BCalendar,{once:true});else startM905BCalendar();


// M9-05D: reuse existing Flatpickr imports; scoped to Proses only.
function startM905DCalendar() {
    const root = document.getElementById('m905d');
    if (!root) return;
    const parse = value => {
        const m = /^(\d{2})-(\d{2})-(\d{4})$/.exec(value);
        if (!m || +m[3] < 1000) return undefined;
        const d = new Date(+m[3], +m[2]-1, +m[1]);
        return d.getFullYear()===+m[3] && d.getMonth()===+m[2]-1 && d.getDate()===+m[1] ? d : undefined;
    };
    for (const el of root.querySelectorAll('[data-date]')) {
        if (el._flatpickr) continue;
        const button = root.querySelector('[data-calendar="'+el.dataset.date+'"]');
        const fp = flatpickr(el, {locale:Indonesian,dateFormat:'d-m-Y',allowInput:true,disableMobile:true,clickOpens:false,
            minDate:new Date(1000,0,1),maxDate:new Date(9999,11,31),
            parseDate:(value,format)=>format==='d-m-Y'?parse(value):flatpickr.parseDate(value,format),
            onChange:()=>el.dispatchEvent(new Event('input',{bubbles:true}))});
        fp.config.ignoredFocusElements.push(button);
        button.addEventListener('mousedown',e=>e.preventDefault());
        button.addEventListener('click',()=>{const raw=el.value,d=parse(raw);if(d){fp.setDate(d,false);fp.jumpToDate(d);}else if(!raw)fp.clear(false);fp.open();});
        // Preserve invalid manual text so the existing inline validator can report it.
        el.addEventListener('blur',e=>{if(el.value&&!parse(el.value)){e.stopImmediatePropagation();el.dispatchEvent(new Event('input',{bubbles:true}));}},true);
    }
}
if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',startM905DCalendar,{once:true});else startM905DCalendar();


// M10-02: reuse existing Flatpickr imports; scoped to Pendaftaran only.
function startM1002Calendar() {
    const root = document.getElementById('m1002');
    if (!root) return;
    const parse = value => {
        const m = /^(\d{2})-(\d{2})-(\d{4})$/.exec(value);
        if (!m || +m[3] < 1000) return undefined;
        const d = new Date(+m[3], +m[2]-1, +m[1]);
        return d.getFullYear()===+m[3] && d.getMonth()===+m[2]-1 && d.getDate()===+m[1] ? d : undefined;
    };
    for (const el of root.querySelectorAll('[data-date]')) {
        if (el._flatpickr) continue;
        const button = root.querySelector('[data-calendar="'+el.dataset.date+'"]');
        const fp = flatpickr(el, {locale:Indonesian,dateFormat:'d-m-Y',allowInput:true,disableMobile:true,clickOpens:false,
            minDate:new Date(1000,0,1),maxDate:new Date(9999,11,31),
            parseDate:(value,format)=>format==='d-m-Y'?parse(value):flatpickr.parseDate(value,format),
            onChange:()=>el.dispatchEvent(new Event('input',{bubbles:true}))});
        fp.config.ignoredFocusElements.push(button);
        button.addEventListener('mousedown',e=>e.preventDefault());
        button.addEventListener('click',()=>{const raw=el.value,d=parse(raw);if(d){fp.setDate(d,false);fp.jumpToDate(d);}else if(!raw)fp.clear(false);fp.open();});
        // Preserve invalid manual text so the existing inline validator can report it.
        el.addEventListener('blur',e=>{if(el.value&&!parse(el.value)){e.stopImmediatePropagation();el.dispatchEvent(new Event('input',{bubbles:true}));}},true);
    }
}
if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',startM1002Calendar,{once:true});else startM1002Calendar();
