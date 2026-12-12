<?php
 
namespace App\Http\Controllers\Admin;
 
use App\Http\Controllers\Controller;
use App\Models\Tugas;
use App\Models\Kategori;
use Illuminate\Http\Request;
 
class TugasController extends Controller
{
    public function index()
    {
        $tugas = Tugas::with('kategori')->orderBy('nama_tugas')->get();
 
        return view('admin.data-tugas', compact('tugas'));
    }
 
    public function create()
    {
        $kategori = Kategori::orderBy('nama_kategori')->get();
        $tugas = new Tugas();
    
        return view('admin.tugas.create', compact('kategori', 'tugas'));
    }
 
    public function store(Request $request)
    {
        $data = $this->validasi($request);
    
        Tugas::create($data);
    
        return redirect()->route('admin.tugas.index')
            ->with('success', 'Tugas berhasil ditambahkan.');
    }
    
    public function show(Tugas $tugas)
    {
        return view('admin.tugas.show', compact('tugas'));
    }
    /**
     * Aturan validasi yang dipakai bersama oleh store() dan update().
     */
    private function validasi(Request $request): array
    {
        return $request->validate([
            'kategori_id'  => 'required|exists:kategori,id',
            'nama_tugas'   => 'required|string|max:150',
            'deskripsi'    => 'required|string|max:255',
            'deadline'     => 'required|date',
        ], [
            'required' => ':attribute wajib diisi.',
            'string'   => ':attribute harus berupa teks.',
            'date'     => ':attribute harus berupa tanggal yang valid.',
            'max'      => ':attribute melebihi batas yang diizinkan.',
            'exists'   => 'Kategori yang dipilih tidak valid.',
            'in'       => ':attribute yang dipilih tidak valid.',
        ], [
            'kategori_id'  => 'Kategori',
            'nama_tugas'   => 'Nama Tugas',
            'deskripsi'    => 'Deskripsi',
            'deadline' => 'Deadline',

        ]);
    }
 
    public function edit(Tugas $tugas)
    {
        $kategori = Kategori::orderBy('nama_kategori')->get();
    
        return view('admin.tugas.edit', compact('tugas', 'kategori'));
    }
 
    public function update(Request $request, Tugas $tugas)
    {
        $data = $this->validasi($request);
    
        $tugas->update($data);
    
        return redirect()->route('admin.tugas.index')
            ->with('success', 'Data tugas berhasil diperbarui.');
    }
 
    public function destroy(Tugas $tugas)
    {
        $tugas->delete();
    
        return redirect()->route('admin.tugas.index')
            ->with('success', 'Tugas "' . $tugas->nama_tugas . '" berhasil dihapus.');
    }
}