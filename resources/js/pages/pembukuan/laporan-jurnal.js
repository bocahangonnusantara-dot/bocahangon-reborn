import flatpickr from 'flatpickr';
import { Indonesian } from 'flatpickr/dist/l10n/id.js';
import 'flatpickr/dist/flatpickr.min.css';
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.lj-filter input[type=date]').forEach(el => {
        if (!el._flatpickr) flatpickr(el,{locale:Indonesian,dateFormat:'Y-m-d',altInput:true,altFormat:'d-m-Y',allowInput:false,disableMobile:true,minDate:'1900-01-01',maxDate:'9999-12-31'});
    });
});
