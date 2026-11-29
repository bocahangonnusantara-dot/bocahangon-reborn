/* =========================================
   ENOTARIUS - FORM EDIT SERAH TERIMA
========================================= */

import { initSerahTerimaForm } from './serah-terima-form.js';


/* =========================================
   01. INISIALISASI FORM EDIT
========================================= */

function initSerahTerimaEdit() {

    initSerahTerimaForm('edit');

}


/* =========================================
   02. INISIALISASI HALAMAN
========================================= */

if (document.readyState === 'loading') {

    document.addEventListener(
        'DOMContentLoaded',
        initSerahTerimaEdit
    );

} else {

    initSerahTerimaEdit();

}