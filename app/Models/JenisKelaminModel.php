<?php
namespace App\Models;

use CodeIgniter\Model;

class JenisKelaminModel extends Model
{
    protected $table            = 'dim_jenis_kelamin'; 
    protected $primaryKey       = 'id_jenis_kelamin'; 
    
    // Matikan auto-increment agar Anda bisa mengirim ID dari Postman
    protected $useAutoIncrement = false; 
    
    protected $returnType       = 'array';
    
    // Wajib memasukkan 'id_jenis_kelamin' ke sini agar tidak dibuang oleh CodeIgniter
    protected $allowedFields    = ['id_jenis_kelamin', 'jenis_kelamin']; 
    
    protected $useTimestamps = false; 

    protected $validationRules = [
        'id_jenis_kelamin' => 'required',
        'jenis_kelamin'    => 'required'
    ];

    protected $validationMessages = [
        'id_jenis_kelamin' => [
            'required' => 'ID Jenis Kelamin wajib diisi.'
        ],
        'jenis_kelamin' => [
            'required' => 'Jenis Kelamin wajib diisi.'
        ]
    ];
}