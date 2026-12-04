<?php
namespace App\Http\Controllers;
use App\Models\PeraturanKategori;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Database\UniqueConstraintViolationException;
class PeraturanKategoriController extends Controller {
 public function index() { return view('peraturan.kategori.index',['kategori'=>PeraturanKategori::orderBy('urutan')->orderBy('id')->get()]); }
 public function create() { return view('peraturan.kategori.form',['item'=>new PeraturanKategori(['aktif'=>true,'urutan'=>(PeraturanKategori::max('urutan') ?? 0)+1])]); }
 public function edit(PeraturanKategori $kategori) { return view('peraturan.kategori.form',['item'=>$kategori]); }
 private function data(Request $request, ?PeraturanKategori $kategori=null): array {
  $request->merge(['nama'=>is_string($request->nama)?trim($request->nama):$request->nama]);
  $unique=Rule::unique('peraturan_kategori','nama'); if($kategori) $unique->ignore($kategori->id);
  return $request->validate(['nama'=>['required','string','max:150',$unique],'deskripsi'=>'nullable|string|max:2000','urutan'=>'required|integer|min:0|max:999999','aktif'=>'required|boolean']);
 }
 public function store(Request $request) {
  $data=$this->data($request);
  try { PeraturanKategori::create($data); } catch(UniqueConstraintViolationException $e) { return back()->withInput()->withErrors(['nama'=>'Nama kategori sudah digunakan.']); }
  return redirect()->route('peraturan.kategori')->with('success','Kategori berhasil ditambahkan.');
 }
 public function update(Request $request, PeraturanKategori $kategori) {
  $data=$this->data($request,$kategori);
  try { $kategori->update($data); } catch(UniqueConstraintViolationException $e) { return back()->withInput()->withErrors(['nama'=>'Nama kategori sudah digunakan.']); }
  return redirect()->route('peraturan.kategori')->with('success','Kategori berhasil diperbarui.');
 }
}
