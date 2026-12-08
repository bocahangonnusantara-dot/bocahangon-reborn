<div class="m2b-body shared-kbli-picker"><div class="m2b-head"><strong>Daftar Kegiatan Usaha</strong><button type="button" id="m2b-open-kbli">+ Pilih KBLI</button></div><p id="m2b-kbli-msg" role="status"></p><div class="m2r-table"><table><colgroup><col style="width:12%"><col style="width:25%"><col style="width:55%"><col style="width:8%"></colgroup><thead><tr><th>Kode KBLI</th><th>Judul KBLI</th><th>Uraian</th><th>Aksi</th></tr></thead><tbody id="m2b-kblis"></tbody></table></div><dialog id="m2b-kbli-dialog" aria-labelledby="m2b-kbli-title"><div class="m2b-modal-head"><h2 id="m2b-kbli-title">Pemilihan KBLI 2025</h2><button type="button" id="m2b-close-kbli">Tutup</button></div><div class="m2b-modal-body"><label>Pencarian KBLI<input id="m2b-search-kbli" type="search" placeholder="Cari kode, judul atau uraian..." autocomplete="off"></label><button type="button" id="m2b-back-kbli" hidden>Kembali ke kategori</button><p id="m2b-kbli-info" role="status"></p><div id="m2b-kbli-list"></div></div><div class="m2b-modal-foot"><span id="m2b-kbli-count"></span><button type="button" id="m2b-add-kbli">Tambahkan KBLI Terpilih</button></div></dialog></div>
<style>
/* Non-pilot uses the shared picker; isolate it from family button styles. */
#m7-master-form .shared-kbli-picker .m2b-head{background:#fff;border-radius:0;padding:12px 20px;border-bottom:1px solid #dce5ef}
#m7-master-form .shared-kbli-picker button{background:#fff;color:#25334f;border:1px solid #b8c7d9;border-radius:8px;padding:10px 14px;font-size:14px;font-weight:600;margin:0;min-height:42px}
#m7-master-form .shared-kbli-picker button:disabled{opacity:.45;cursor:not-allowed}
#m7-master-form .shared-kbli-picker button:hover:not(:disabled){background:#eaf0fa;color:#25334f;border-color:#8fa8ce}
#m7-master-form .shared-kbli-picker #m2b-kbli-dialog .m2b-category{color:#25334f;background:#fff;margin:8px 0;padding:10px 14px;min-height:56px}
#m7-master-form .shared-kbli-picker #m2b-kbli-dialog .m2b-category:hover{background:#eaf0fa}
#m7-master-form .shared-kbli-picker .m2b-cat-name,#m7-master-form .shared-kbli-picker .m2b-code-title{color:#25334f;visibility:visible;opacity:1}
#m7-master-form .shared-kbli-picker #m2b-kbli-dialog .m2b-modal-head{background:#253047;padding:16px 22px}
#m7-master-form .shared-kbli-picker #m2b-add-kbli:not(:disabled){background:#fff;color:#25334f;border-color:#b8c7d9}
#m7-master-form .shared-kbli-picker #m2b-search-kbli{font-weight:600}
#m7-master-form .shared-kbli-picker .m2b-modal-body>label{font-weight:600}
#m7-master-form .shared-kbli-picker .m2r-table th{background:#edf2f7}
</style>
