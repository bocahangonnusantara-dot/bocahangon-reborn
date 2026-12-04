import Swal from 'sweetalert2';

export function cents(value) {
    if (!/^[0-9]{1,16}(?:[.,][0-9]{1,2})?$/.test(value)) return null;
    const [whole, fraction = ''] = value.replace(',', '.').split('.');
    return BigInt(whole) * 100n + BigInt(fraction.padEnd(2, '0'));
}
export function previewAmount(value, balance) {
    const amount = cents(value), available = cents(balance);
    if (amount === null || available === null || amount <= 0n || amount > available) return null;
    return available - amount;
}
export function formatNominal(value) {
    if (!/^[0-9.]*,?[0-9]{0,2}$/.test(value)) return null;
    const [whole, fraction] = value.split(',');
    const digits = whole.replace(/\./g, '');
    if (digits.length > 16 || (fraction !== undefined && !digits)) return null;
    return digits.replace(/\B(?=(\d{3})+(?!\d))/g, '.') + (fraction === undefined ? '' : ',' + fraction);
}
export function canonicalNominal(value) {
    if (!/^(?:[0-9]{1,16}|[0-9]{1,3}(?:\.[0-9]{3})+)(?:,[0-9]{1,2})?$/.test(value)) return null;
    const raw = value.replace(/\./g, '').replace(',', '.');
    return cents(raw) === null ? null : raw;
}
export function isoDate(value, max) {
    const m = /^(\d{2})-(\d{2})-(\d{4})$/.exec(value);
    if (!m) return '';
    const iso = `${m[3]}-${m[2]}-${m[1]}`;
    const d = new Date(iso + 'T00:00:00Z');
    return !Number.isNaN(d.getTime()) && d.toISOString().slice(0,10) === iso && iso <= max ? iso : '';
}
function rupiah(n) {
    return 'Rp' + (n / 100n).toLocaleString('id-ID') + (n % 100n ? ',' + String(n % 100n).padStart(2, '0') : '');
}
function init() {
    const form = document.getElementById('titipan-preview-form');
    if (!form) return;
    const panel = document.getElementById('titipan-form-panel');
    const result = document.getElementById('titipan-preview-result');
    const select = form.elements.invoice_rincian_id;
    const amount = form.elements.jumlah;
    const date = form.elements.tanggal_tampil;
    const syncDate = () => {
        const iso = isoDate(date.value, form.elements.tanggal.dataset.max);
        form.elements.tanggal.value = iso;
        date.setCustomValidity(iso ? '' : 'Gunakan tanggal dd-mm-yyyy yang valid dan tidak melebihi hari ini.');
    };
    amount.addEventListener('input', () => {
        const formatted = formatNominal(amount.value);
        if (formatted !== null) amount.value = formatted;
        amount.setCustomValidity(canonicalNominal(amount.value) === null && amount.value !== '' ? 'Nominal tidak valid.' : '');
    });
    date.addEventListener('input', syncDate);
    const buttons = document.querySelectorAll('[data-titipan-open]');
    const setActive = active => buttons.forEach(button => button.setAttribute('aria-pressed', String(button === active)));
    const reset = () => { form.reset(); document.getElementById('titipan-extra').open = false; amount.setCustomValidity(''); syncDate(); };
    const balance = () => select.selectedOptions[0]?.dataset.sisa || '';
    let revision = 0, busy = false, kind = null;
    const preview = document.getElementById('titipan-preview');
    const save = document.getElementById('titipan-save');
    let pending = null;
    const notify = (icon, title, text) => Swal.fire({icon, title, text, confirmButtonText: 'OK'});
    const fail = async (message) => { result.dataset.error = 'true'; result.textContent = message; await notify('warning', 'Periksa Data', message); };
    const refresh = () => {
        revision++;
        const n = cents(balance());
        document.getElementById('titipan-sisa').textContent = n === null ? '—' : rupiah(n);
        result.textContent = ''; result.dataset.error = 'false';
    };
    buttons.forEach(button => button.addEventListener('click', () => {
        if (busy) return;
        kind = button.dataset.titipanOpen;
        reset();
        panel.hidden = false; setActive(button);
        document.getElementById('titipan-form-title').textContent = button.dataset.titipanOpen === 'penggunaan' ? 'Penggunaan Dana' : 'Pengembalian Dana';
        refresh(); select.focus();
    }));
    form.addEventListener('submit', event => event.preventDefault());
    form.addEventListener('input', refresh);
    form.addEventListener('change', refresh);
    document.getElementById('titipan-close').addEventListener('click', () => { if (busy) return; reset(); refresh(); panel.hidden = true; setActive(null); });
    save.addEventListener('click', async () => {
        if (busy) return;
        syncDate();
        if (!form.reportValidity()) return;
        const raw = canonicalNominal(amount.value);
        if (raw === null || previewAmount(raw, balance()) === null) { await fail('Nominal tidak valid atau melebihi sisa titipan.'); return; }
        const payload = {invoice_rincian_id:select.value, jenis:kind, tanggal:form.elements.tanggal.value, jumlah:raw, metode:form.elements.metode.value, penerima:form.elements.penerima.value, keterangan:form.elements.keterangan.value};
        const key = JSON.stringify(payload);
        if (pending && pending.key !== key) { await fail('Status penyimpanan sebelumnya belum pasti. Muat ulang dan periksa riwayat.'); return; }
        const version = revision;
        busy = true; save.disabled = true; preview.disabled = true;
        let committed = false;
        try {
            const confirmed = await Swal.fire({icon:'question', title:kind === 'penggunaan' ? 'Simpan Penggunaan Dana?' : 'Simpan Pengembalian Dana?', text:'Mutasi sebesar ' + rupiah(cents(raw)) + ' akan dicatat bersama jurnal pembukuan.', showCancelButton:true, confirmButtonText:'Ya, Simpan', cancelButtonText:'Batal', confirmButtonColor:'#386b65', reverseButtons:true});
            if (!confirmed.isConfirmed || version !== revision) return;
            pending = pending || {key, id:crypto.randomUUID()};
            Swal.fire({title:'Menyimpan...', text:'Mohon tunggu.', allowOutsideClick:false, allowEscapeKey:false, showConfirmButton:false, didOpen:() => Swal.showLoading()});
            const response = await fetch(form.dataset.store,{method:'POST',credentials:'same-origin',headers:{'Accept':'application/json','Content-Type':'application/json','X-CSRF-TOKEN':form.elements._token.value},body:JSON.stringify({...payload,request_id:pending.id})});
            if (response.status === 422) { const data=await response.json(); const message=Object.values(data.errors||{}).flat().join('\n') || 'Data tidak valid.'; if (!message.includes('sudah tercatat')) pending=null; await fail(message); return; }
            if (!response.ok) throw new Error('Penyimpanan belum terverifikasi. Periksa riwayat sebelum mencoba kembali.');
            const data=await response.json();
            if (!data.mutasi_id) throw new Error('Respons belum terverifikasi. Periksa riwayat.');
            committed = true;
            await Swal.fire({icon:'success', title:'Berhasil Disimpan', text:'Mutasi dana dan jurnal pembukuan berhasil dicatat.', confirmButtonText:'OK', allowOutsideClick:false, allowEscapeKey:false});
            window.location.reload();
        } catch(error) { result.dataset.error='true'; result.textContent=error.message; await notify('error','Penyimpanan Belum Terverifikasi',error.message); }
        finally { if (!committed) { busy=false; save.disabled=false; preview.disabled=false; } }
    });
    preview.addEventListener('click', async () => {
        if (busy) return;
        syncDate();
        if (!form.reportValidity()) return;
        const raw = canonicalNominal(amount.value);
        const remaining = raw === null ? null : previewAmount(raw, balance());
        if (remaining === null) { await fail('Nominal tidak valid atau melebihi sisa titipan.'); return; }
        const version = ++revision;
        busy = true; preview.disabled = true;
        result.dataset.error = 'false'; result.textContent = 'Memeriksa saldo teralokasi pada server...';
        try {
            const payload = {invoice_rincian_id: select.value, jenis: kind, tanggal: form.elements.tanggal.value, jumlah: raw, metode: form.elements.metode.value, penerima: form.elements.penerima.value, keterangan: form.elements.keterangan.value, request_id: crypto.randomUUID()};
            const response = await fetch(form.action, {method:'POST', credentials:'same-origin', headers:{'Accept':'application/json','Content-Type':'application/json','X-CSRF-TOKEN':form.elements._token.value}, body:JSON.stringify(payload)});
            if (version !== revision) return;
            if (response.status === 419 || response.status === 401) throw new Error('Sesi berakhir. Muat ulang halaman.');
            if (response.status === 422) { const data = await response.json(); throw new Error(Object.values(data.errors || {}).flat().join('\n') || 'Data tidak valid.'); }
            if (!response.ok) throw new Error('Pratinjau gagal. Silakan coba kembali.');
            const data = await response.json();
            if (version !== revision) return;
            const before = cents(data.sisa_sebelum), after = cents(data.sisa_sesudah), nominal = cents(data.jumlah);
            if (before === null || after === null || nominal === null || data.siap_posting !== false) throw new Error('Respons server tidak sesuai.');
            result.textContent = 'Saldo sebelum: ' + rupiah(before) + '\nJumlah mutasi: ' + rupiah(nominal) + '\nPerkiraan sisa setelah mutasi: ' + rupiah(after) + '\nValidasi saldo teralokasi berhasil. Belum tersimpan; saldo jurnal belum diverifikasi.';
        } catch (error) {
            if (version === revision) { result.dataset.error = 'true'; result.textContent = error.message || 'Pratinjau gagal.'; await notify('warning','Pratinjau Gagal',result.textContent); }
        } finally { busy = false; preview.disabled = false; }

    });
}
if (typeof document !== 'undefined') {
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init); else init();
}
