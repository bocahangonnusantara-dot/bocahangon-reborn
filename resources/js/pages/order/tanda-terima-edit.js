/* =========================================
   ENOTARIUS - FORM EDIT TANDA TERIMA
========================================= */

import { initTandaTerimaForm } from './tanda-terima-form.js';


/* =========================================
   01. INISIALISASI FORM EDIT
========================================= */

function initTandaTerimaEdit() {

    initTandaTerimaForm('edit');

}


/* =========================================
   02. INISIALISASI HALAMAN
========================================= */

if (document.readyState === 'loading') {

    document.addEventListener(
        'DOMContentLoaded',
        initTandaTerimaEdit
    );

} else {

    initTandaTerimaEdit();

}