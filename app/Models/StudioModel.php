<?php

namespace App\Models;

use CodeIgniter\Model;

class StudioModel extends Model
{
    protected $DBGroup          = 'bioskop';
    protected $table            = 'studios';
    protected $primaryKey       = 'studio_id';
    protected $useAutoIncrement = false;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'studio_id',
        'cinema_name',
        'kecamatan',
        'address',
        'studio_name',
        'studio_type',
        'capacity',
        'base_price',
    ];
    protected $useTimestamps = false;

    /**
     * Mengambil daftar studio beserta bioskop, opsi filter berdasarkan jenis studio (IMAX / Regular)
     *
     * @param string|null $type
     * @return array
     */
    public function getStudios(?string $type = null): array
    {
        $builder = $this->builder();
        if ($type !== null && $type !== '' && $type !== 'ALL') {
            $builder->like('studio_type', $type);
        }
        $builder->orderBy('cinema_name', 'ASC');

        return $builder->get()->getResultArray();
    }
}
