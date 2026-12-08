<?php
namespace App\Services\Akta;

final class UniversalDraftValidationService
{
    public function __construct(private UniversalAktaFormEngine $engine) {}
    private function fail(): never { throw new \InvalidArgumentException('Invalid universal draft structure'); }
    private function exact(array $a, array $keys): void {
        if (count($a)!==count($keys) || array_diff($keys,array_keys($a))) $this->fail();
    }
    private function tree(mixed $v, int $depth=0): void {
        if ($depth>12) $this->fail();
        if (is_array($v)) {
            if(count($v)>1559) $this->fail();
            foreach($v as $k=>$x) { if(is_string($k) && (strlen($k)>255 || in_array($k,['__proto__','constructor','prototype'],true))) $this->fail(); $this->tree($x,$depth+1); }
        } elseif ($v!==null && (!is_string($v) || strlen($v)>65536 || !preg_match('//u',$v))) $this->fail();
    }
    private function record(mixed $v,array $keys,array $nested=[]): void {
        if(!is_array($v)) $this->fail(); $this->exact($v,$keys);
        foreach($v as $k=>$x) if(!in_array($k,$nested,true) && !is_string($x)) $this->fail();
    }
    private function list(mixed $v,int $max=100): void { if(!is_array($v)||!array_is_list($v)||count($v)>$max) $this->fail(); }
    private function region(mixed $v): void { $this->record($v,['id','nama'],['id']); if($v['id']!==null && !is_string($v['id'])) $this->fail(); }
    public function validate(int $serviceId,array $payload): array {
        if($serviceId===92 || $serviceId<1) $this->fail();
        $this->exact($payload,['layanan_id','schema_version','data_formulir']);
        if(strlen(json_encode($payload,JSON_THROW_ON_ERROR))>2000000) $this->fail();
        $sections=$this->engine->restoreDraftData($serviceId,$payload);
        $this->tree($sections);
        $rows=json_decode(<<<'JSON'
{"objek_tanah": ["Jenis hak", "Nomor sertipikat", "NIB bidang tanah", "Nomor surat ukur", "Tanggal surat ukur", "Luas tanah (m²)", "Luas bangunan (m²)", "Nama pemegang hak", "Alamat objek", "Batas utara", "Batas selatan", "Batas timur", "Batas barat", "NOP", "NJOP tanah (Rp)", "NJOP bangunan (Rp)", "Keterangan bangunan dan objek", "Provinsi", "Kabupaten / Kota", "Kecamatan", "Desa / Kelurahan"], "dasar_hak": ["Referensi objek (nomor sertipikat / identifikasi)", "Asal perolehan", "Jenis dokumen dasar", "Nomor dokumen", "Tanggal dokumen", "Penerbit dokumen", "Keterangan kepemilikan dan beban"], "jual_beli": ["Referensi objek", "Penjual (rujukan penghadap)", "Pembeli (rujukan penghadap)", "Harga transaksi (Rp)", "Cara pembayaran", "Rincian pembayaran"], "hibah": ["Referensi objek", "Pemberi hibah (rujukan penghadap)", "Penerima hibah (rujukan penghadap)", "Hubungan para pihak", "Ketentuan hibah"], "pembagian_hak": ["Referensi objek", "Pemegang hak (rujukan penghadap)", "Bagian sebelum pembagian", "Bagian setelah pembagian", "Dasar dan ketentuan pembagian"], "hak_tanggungan": ["Referensi objek", "Pemberi hak tanggungan", "Debitur", "Kreditur", "Nomor perjanjian utang", "Tanggal perjanjian", "Nilai utang (Rp)", "Nilai tanggungan (Rp)", "Peringkat tanggungan", "Ketentuan"], "kuasa_hak_tanggungan": ["Referensi objek", "Pemberi kuasa", "Penerima kuasa", "Debitur", "Kreditur", "Nomor perjanjian utang", "Tanggal perjanjian", "Nilai utang (Rp)", "Nilai tanggungan (Rp)", "Ruang lingkup dan jangka waktu kuasa"], "tukar_menukar": ["Pihak (rujukan penghadap)", "Referensi objek yang diserahkan", "Referensi objek yang diterima", "Nilai objek (Rp)", "Selisih nilai (Rp)", "Ketentuan penyerahan"], "inbreng": ["Referensi objek", "Pihak yang memasukkan objek", "Nama perusahaan penerima", "Nilai penyertaan (Rp)", "Dasar keputusan dan ketentuan"], "pemberian_hak": ["Referensi objek", "Pemberi hak", "Penerima hak", "Jenis hak yang diberikan", "Jangka waktu", "Imbalan (Rp)", "Ketentuan pemberian hak"], "data_keluarga": ["Nama (rujukan penghadap / pihak terkait)", "Hubungan keluarga", "Tempat lahir", "Tanggal lahir", "Status / kedudukan", "Dokumen pendukung", "Keterangan"], "akad_syariah": ["Jenis akad sesuai layanan", "Pihak dan kedudukan", "Dasar akad", "Tujuan akad"], "objek_akad": ["Identifikasi objek", "Uraian objek", "Nilai objek (Rp)", "Keterangan penyerahan"], "ketentuan_akad": ["Ketentuan sesuai jenis akad", "Nilai / nisbah / ujrah sesuai akad", "Jangka waktu", "Mekanisme pelaksanaan", "Penyelesaian perselisihan"], "substansi_kuasa_pernyataan": ["Pemberi kuasa / pihak yang menyatakan", "Penerima kuasa (jika relevan)", "Objek / pokok pernyataan", "Ruang lingkup kuasa atau isi pernyataan", "Jangka waktu (jika relevan)", "Ketentuan khusus"], "akta_sebelumnya": ["Judul / jenis akta", "Nomor akta", "Tanggal akta", "Nama Notaris / pejabat", "Kedudukan", "Nomor SK / penerimaan pemberitahuan (jika ada)", "Tanggal SK / penerimaan (jika ada)"], "dasar_keputusan": ["Jenis dasar keputusan", "Nomor / referensi dokumen", "Tanggal keputusan", "Pihak / organ yang mengambil keputusan", "Dasar kewenangan dan keterangan"], "materi_perubahan": ["Pasal / materi yang diubah", "Data atau redaksi sebelumnya", "Data atau redaksi setelah perubahan", "Tanggal berlaku (jika ada)"], "hasil_rapat": ["Jenis rapat", "Tanggal rapat", "Tempat rapat", "Pimpinan rapat", "Agenda", "Hasil keputusan", "Keterangan kuorum / persetujuan"], "pembubaran": ["Alasan / dasar pembubaran", "Tanggal efektif (jika ada)", "Nama likuidator (jika ada)", "Kewenangan dan penyelesaian kewajiban"], "penggabungan": ["Nama badan yang menggabungkan diri", "Nama badan penerima penggabungan", "Tanggal efektif (jika ada)", "Dasar dan ketentuan penggabungan"], "transaksi_saham": ["Nama pihak yang mengalihkan", "Nama pihak penerima", "Jenis pengalihan", "Jumlah saham", "Nilai transaksi (Rp), jika ada", "Ketentuan pengalihan"]}
JSON,true,512,JSON_THROW_ON_ERROR);
        foreach($sections as $key=>$v) {
            if(isset($rows[$key])) {
                $this->list($v); foreach($v as $r) {
                    $regions=$key==='objek_tanah'?['Provinsi','Kabupaten / Kota','Kecamatan','Desa / Kelurahan']:[];
                    $this->record($r,$rows[$key],$regions); foreach($regions as $f) $this->region($r[$f]);
                } continue;
            }
            switch($key) {
                case 'informasi_order': if($v!==['mode'=>'master','order_id'=>null] && $v!==['order_id'=>null,'mode'=>'master']) $this->fail(); break;
                case 'kepala_akta': $this->record($v,['judul','nomor','tanggal','hari','pukul','zona_waktu']); break;
                case 'identitas_pejabat': $keys=['nama','kedudukan','wilayah_jabatan']; if($this->engine->describe($serviceId)['jenis_pejabat']==='ppat') array_push($keys,'nomor_sk','tanggal_sk'); $this->record($v,$keys); break;
                case 'penutup': $this->record($v,['tempat','pembacaan','catatan_tanda_tangan','renvoi']); break;
                case 'penghadap':
                    $this->list($v); $seen=[]; foreach($v as $r){
                        $regions=['provinsi','kabupaten','kecamatan','desa'];
                        $this->record($r,array_merge(['id','klien_id','sapaan','warga','nama','gelar','lahir','tanggal','pekerjaan','nik','paspor','sementara','jalan','rt','rw','kapasitas','pihak_diwakili'],$regions),array_merge(['klien_id','kapasitas','pihak_diwakili'],$regions));
                        if(!preg_match('/^[0-9]{1,30}$/D',$r['id'])||isset($seen[$r['id']])) $this->fail(); $seen[$r['id']]=true;
                        foreach($regions as $f) $this->region($r[$f]);
                        $this->list($r['kapasitas'],3); $this->list($r['pihak_diwakili']);
                        foreach($r['kapasitas'] as $c) if(!in_array($c,['self','individual','corporate'],true)) $this->fail();
                        if(count(array_unique($r['kapasitas']))!==count($r['kapasitas'])) $this->fail();
                        if($r['klien_id']!==null && !is_string($r['klien_id'])) $this->fail();
                    } break;
                case 'saksi': $this->list($v,2); if(count($v)!==2) $this->fail(); foreach($v as $r) $this->record($r,['karyawan_id','sapaan','nama','tempat_lahir','tanggal_lahir','kewarganegaraan','pekerjaan','nik','provinsi','kabupaten','kecamatan','desa','jalan','rt','rw'],['karyawan_id']); break;
                case 'identitas_entitas': $this->record($v,['nama','provinsi','kabupaten','jangka_waktu','tahun'],['provinsi','kabupaten']); $this->region($v['provinsi']); $this->region($v['kabupaten']); break;
                case 'kegiatan_usaha': case 'tujuan_kegiatan':
                    if(array_key_exists('kbli',$v)){ $this->exact($v,['kbli']); $this->list($v['kbli'],1559); $seen=[]; foreach($v['kbli'] as $r){$this->record($r,['kode','judul','uraian']); if(!preg_match('/^[0-9]{5}$/D',$r['kode'])||isset($seen[$r['kode']])) $this->fail(); $seen[$r['kode']]=true;} } else $this->record($v,['tujuan_kegiatan']); break;
                case 'permodalan': $this->record($v,['modal_dasar','nominal_per_saham','modal_disetor','jumlah_saham_dasar','jumlah_saham_disetor','persentase_disetor']); break;
                case 'kekayaan_penyertaan': $this->record($v,['nominal','rincian']); break;
                case 'pemegang_saham': case 'susunan_saham': case 'pendiri_anggota_sekutu': case 'direksi_komisaris': case 'organ_entitas':
                    $this->list($v); foreach($v as $r){$keys=['nama','peran','person_id']; if(in_array($key,['pemegang_saham','susunan_saham'],true)) array_push($keys,'jumlah_saham','nominal','persentase'); elseif($key==='pendiri_anggota_sekutu' && is_array($r)&&array_key_exists('penyertaan',$r)) $keys[]='penyertaan'; $this->record($r,$keys,['person_id']);} break;
                case 'substansi_akta': $this->exact($v,['fields','para_pihak']); if(!is_array($v['fields'])) $this->fail(); $this->list($v['para_pihak']); foreach($v['para_pihak'] as $r) $this->record($r,['Nama pihak (sesuai penghadap)','Kedudukan / peran','Hak','Kewajiban']); break;
                default: $this->fail();
            }
        }
        return $this->engine->collectDraftData($serviceId,$sections);
    }
}
