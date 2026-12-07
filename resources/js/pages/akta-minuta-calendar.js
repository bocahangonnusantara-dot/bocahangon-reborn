import flatpickr from 'flatpickr';
import { Indonesian } from 'flatpickr/dist/l10n/id.js';
import 'flatpickr/dist/flatpickr.min.css';

function start() {
    const root = document.getElementById('m2a');
    if (!root || !root.querySelector('#m2b-persons')) return;
    const selector = '#m2-tanggal, input[data-field="tanggal"], .m2d-other label:nth-child(4) input';
    const instances = new Map();
    const parse = value => {
        const m = /^(\d{2})-(\d{2})-(\d{4})$/.exec(value);
        if (!m) return undefined;
        const d = new Date(+m[3], +m[2]-1, +m[1]);
        return +m[3]>=1900 && d.getFullYear()===+m[3] && d.getMonth()===+m[2]-1 && d.getDate()===+m[1] ? d : undefined;
    };
    function init(el) {
        if (instances.has(el) || el._flatpickr || el.readOnly || el.disabled) return;
        const birth = el.id !== 'm2-tanggal';
        const original = el.value;
        const fp = flatpickr(el, {locale: Indonesian, dateFormat:'d-m-Y', allowInput:true,
            disableMobile:true, minDate:'01-01-1900', maxDate:birth?'today':'31-12-9999',
            parseDate:parse, onOpen:(_,__,instance)=>{const d=parse(el.value); if(d && (!birth || d<=new Date())) {instance.setDate(d,false); instance.jumpToDate(d);} else if(!el.value) instance.clear(false);},
            onChange:()=>{el.setCustomValidity('');}
        });
        if (original && !fp.selectedDates.length) el.value=original;
        instances.set(el,fp);
        el.removeAttribute('inputmode');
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
