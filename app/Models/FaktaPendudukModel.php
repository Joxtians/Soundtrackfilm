<?php

namespace App\Models;

use CodeIgniter\Model;

class FaktaPendudukModel extends Model
{
    protected $table            = 'fakta_penduduk';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = false;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'id',
        'id_kelurahan',
        'id_usia',
        'id_jenis_kelamin',
        'tahun',
        'jumlah_penduduk',
        'jumlah_penduduk_minmax',
        'jumlah_penduduk_zscore',
    ];
    protected $useTimestamps = false;

    protected $validationRules = [
        'id'               => 'required|integer',
        'id_kelurahan'     => 'required|integer',
        'id_usia'          => 'required|integer',
        'id_jenis_kelamin' => 'required|integer',
        'tahun'            => 'required|integer',
        'jumlah_penduduk'  => 'required|integer',
    ];

    protected $validationMessages = [
        'id' => [
            'required' => 'ID wajib diisi.',
            'integer'  => 'ID harus berupa angka.',
        ],
        'id_kelurahan' => [
            'required' => 'ID Kelurahan wajib diisi.',
            'integer'  => 'ID Kelurahan harus berupa angka.',
        ],
        'id_usia' => [
            'required' => 'ID Usia wajib diisi.',
            'integer'  => 'ID Usia harus berupa angka.',
        ],
        'id_jenis_kelamin' => [
            'required' => 'ID Jenis Kelamin wajib diisi.',
            'integer'  => 'ID Jenis Kelamin harus berupa angka.',
        ],
        'tahun' => [
            'required' => 'Tahun wajib diisi.',
            'integer'  => 'Tahun harus berupa angka.',
        ],
        'jumlah_penduduk' => [
            'required' => 'Jumlah Penduduk wajib diisi.',
            'integer'  => 'Jumlah Penduduk harus berupa angka.',
        ],
    ];

    /**
     * Mengambil agregasi jumlah penduduk usia muda (15-29 tahun) per kabupaten/kota di DKI Jakarta
     * ID Usia 4 (15-19), 5 (20-24), 6 (25-29)
     *
     * @param int|null $tahun
     * @return array
     */
    public function getPendudukUsiaMudaPerKabupaten(?int $tahun = null): array
    {
        $targetYear = $tahun ?? 2016;

        $builder = $this->builder();
        $builder->select('k.id_kabupaten, k.nama_kabupaten_kota, SUM(fakta_penduduk.jumlah_penduduk) as total_pemuda');
        $builder->join('dim_wilayah_kelurahan kel', 'kel.id_kelurahan = fakta_penduduk.id_kelurahan');
        $builder->join('dim_wilayah_kecamatan kec', 'kec.id_kecamatan = kel.id_kecamatan');
        $builder->join('dim_wilayah_kabupaten k', 'k.id_kabupaten = kec.id_kabupaten');
        $builder->whereIn('fakta_penduduk.id_usia', [4, 5, 6]);
        $builder->where('fakta_penduduk.tahun', $targetYear);
        $builder->groupBy(['k.id_kabupaten', 'k.nama_kabupaten_kota']);
        $builder->orderBy('total_pemuda', 'DESC');

        return $builder->get()->getResultArray();
    }
}
