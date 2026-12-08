<div class="m7-change" data-change="{{ $section['key'] }}">
<p>Isian pengujian sementara. Sesuaikan dengan dokumen dan keputusan yang sebenarnya.</p>
@switch($section['key'])
@case('akta_sebelumnya')
<div data-change-rows></div><template data-change-template>
<div class="m7-change-row"><div class="m7-fields">
<label>Judul / jenis akta<input type="text" maxlength="255"></label>
<label>Nomor akta<input type="text" maxlength="255"></label>
<label>Tanggal akta<input type="text" data-change-date placeholder="dd-mm-yyyy" maxlength="10"></label>
<label>Nama Notaris / pejabat<input type="text" maxlength="255"></label>
<label>Kedudukan<input type="text" maxlength="255"></label>
<label>Nomor SK / penerimaan pemberitahuan (jika ada)<input type="text" maxlength="255"></label>
<label>Tanggal SK / penerimaan (jika ada)<input type="text" data-change-date placeholder="dd-mm-yyyy" maxlength="10"></label>
</div><button type="button" data-change-remove>Hapus baris</button></div>
</template><button type="button" data-change-add>+ Tambah data</button>
@break
@case('dasar_keputusan')
<div class="m7-change-row"><div class="m7-fields">
<label>Jenis dasar keputusan<select><option value="">Pilih</option><option>RUPS</option><option>Keputusan sirkuler</option><option>Rapat anggota</option><option>Rapat organ badan</option><option>Kesepakatan para pihak</option><option>Dokumen lain</option></select></label>
<label>Nomor / referensi dokumen<input type="text" maxlength="255"></label>
<label>Tanggal keputusan<input type="text" data-change-date placeholder="dd-mm-yyyy" maxlength="10"></label>
<label>Pihak / organ yang mengambil keputusan<input type="text" maxlength="255"></label>
<label>Dasar kewenangan dan keterangan<textarea rows="4" maxlength="20000"></textarea></label>
</div></div>
@break
@case('materi_perubahan')
<div data-change-rows></div><template data-change-template>
<div class="m7-change-row"><div class="m7-fields">
<label>Pasal / materi yang diubah<input type="text" maxlength="255"></label>
<label>Data atau redaksi sebelumnya<textarea rows="4" maxlength="20000"></textarea></label>
<label>Data atau redaksi setelah perubahan<textarea rows="4" maxlength="20000"></textarea></label>
<label>Tanggal berlaku (jika ada)<input type="text" data-change-date placeholder="dd-mm-yyyy" maxlength="10"></label>
</div><button type="button" data-change-remove>Hapus baris</button></div>
</template><button type="button" data-change-add>+ Tambah data</button>
@break
@case('hasil_rapat')
<div data-change-rows></div><template data-change-template>
<div class="m7-change-row"><div class="m7-fields">
<label>Jenis rapat<input type="text" maxlength="255"></label>
<label>Tanggal rapat<input type="text" data-change-date placeholder="dd-mm-yyyy" maxlength="10"></label>
<label>Tempat rapat<input type="text" maxlength="255"></label>
<label>Pimpinan rapat<input type="text" maxlength="255"></label>
<label>Agenda<textarea rows="4" maxlength="20000"></textarea></label>
<label>Hasil keputusan<textarea rows="4" maxlength="20000"></textarea></label>
<label>Keterangan kuorum / persetujuan<textarea rows="4" maxlength="20000"></textarea></label>
</div><button type="button" data-change-remove>Hapus baris</button></div>
</template><button type="button" data-change-add>+ Tambah data</button>
@break
@case('pembubaran')
<div class="m7-change-row"><div class="m7-fields">
<label>Alasan / dasar pembubaran<textarea rows="4" maxlength="20000"></textarea></label>
<label>Tanggal efektif (jika ada)<input type="text" data-change-date placeholder="dd-mm-yyyy" maxlength="10"></label>
<label>Nama likuidator (jika ada)<input type="text" maxlength="255"></label>
<label>Kewenangan dan penyelesaian kewajiban<textarea rows="4" maxlength="20000"></textarea></label>
</div></div>
@break
@case('penggabungan')
<div data-change-rows></div><template data-change-template>
<div class="m7-change-row"><div class="m7-fields">
<label>Nama badan yang menggabungkan diri<input type="text" maxlength="255"></label>
<label>Nama badan penerima penggabungan<input type="text" maxlength="255"></label>
<label>Tanggal efektif (jika ada)<input type="text" data-change-date placeholder="dd-mm-yyyy" maxlength="10"></label>
<label>Dasar dan ketentuan penggabungan<textarea rows="4" maxlength="20000"></textarea></label>
</div><button type="button" data-change-remove>Hapus baris</button></div>
</template><button type="button" data-change-add>+ Tambah data</button>
@break
@case('transaksi_saham')
<div data-change-rows></div><template data-change-template>
<div class="m7-change-row"><div class="m7-fields">
<label>Nama pihak yang mengalihkan<input type="text" maxlength="255"></label>
<label>Nama pihak penerima<input type="text" maxlength="255"></label>
<label>Jenis pengalihan<select><option value="">Pilih</option><option>Jual beli</option><option>Hibah</option><option>Pengalihan lainnya</option></select></label>
<label>Jumlah saham<input type="text" data-change-integer inputmode="numeric" maxlength="18"></label>
<label>Nilai transaksi (Rp), jika ada<input type="text" data-change-money inputmode="numeric" maxlength="24"></label>
<label>Ketentuan pengalihan<textarea rows="4" maxlength="20000"></textarea></label>
</div><button type="button" data-change-remove>Hapus baris</button></div>
</template><button type="button" data-change-add>+ Tambah data</button>
@break
@endswitch
</div>
