<?php
 
namespace App\Models;
 
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
 
class Tugas extends Model
{
    use HasFactory;   // agar model dapat memakai TugasFactory
 
    protected $table = 'tugas';
 
    protected $fillable = [
        'kategori_id',
        'nama_tugas',
        'deskripsi',
        'deadline',
    ];
 
    // Setiap buku dimiliki oleh satu kategori
    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }
}