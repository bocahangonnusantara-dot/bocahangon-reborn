<div class="m7-fields m2-grid m7-head-fields">
<label>Judul Akta<input readonly maxlength="200" value="{{ mb_strtoupper($title, 'UTF-8') }}"></label>
<label>Nomor Akta<input id="m7-nomor" type="text" maxlength="40" placeholder="100.-"></label>
<label>Tanggal Akta<input id="m7-date" maxlength="10" placeholder="dd-mm-yyyy" inputmode="numeric"><small id="m7-date-msg" role="status" aria-live="polite"></small></label>
<label>Hari<input id="m7-day" readonly placeholder="Otomatis"></label>
<label>Pukul<input id="m7-pukul" type="text" placeholder="HH.mm" maxlength="5" autocomplete="off"></label>
<label>Zona Waktu<select id="m7-zona"><option>WIB</option><option>WITA</option><option>WIT</option></select></label>
</div>
