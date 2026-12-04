import Swal from 'sweetalert2';
document.addEventListener('DOMContentLoaded', () => {
 const panel = document.getElementById('panelPenyusutan');
 if (!panel) return;
 const success = panel.querySelector('[data-susut-success]');
 const error = panel.querySelector('[data-susut-error]');
 if (error) Swal.fire({icon:'error',title:'Penyusutan Gagal',text:error.textContent.trim()});
 else if (success) Swal.fire({icon:'success',title:'Berhasil',text:success.textContent.trim()});
 const form = document.getElementById('formPenyusutanAset');
 if (!form) return;
 const display = document.getElementById('residuSusutTampilan');
 const raw = form.elements.nilai_residu;
 function format() {
   const parts = display.value.replace(/[^0-9,]/g,'').split(',');
   const integer = parts.shift().replace(/^0+(?=\d)/,'') || '0';
   const fraction = parts.join('').slice(0,2);
   display.value = integer.replace(/\B(?=(\d{3})+(?!\d))/g,'.') + (parts.length ? ','+fraction : '');
   raw.value = integer + (fraction ? '.'+fraction : '');
 }
 display.addEventListener('input',format);
 let busy = false;
 form.addEventListener('submit',async e => {
   e.preventDefault();
   const button = form.querySelector('button[type="submit"]');
   if (busy || button.disabled) return;
   format(); busy = true;
   try {
     const result = await Swal.fire({icon:'question',title:'Konfirmasi Penyusutan',text:'Catat penyusutan periode ini ke jurnal pusat?',showCancelButton:true,confirmButtonText:'Ya, Proses',cancelButtonText:'Batal',reverseButtons:true});
     if (result.isConfirmed) {button.disabled=true; HTMLFormElement.prototype.submit.call(form);}
   } finally {busy=false;}
 });
});
