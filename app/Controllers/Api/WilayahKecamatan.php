<?php
namespace App\Controllers\Api;

use CodeIgniter\HTTP\Exceptions\HTTPException;
use CodeIgniter\RESTful\ResourceController;

class WilayahKecamatan extends ResourceController
{
    protected $modelName = 'App\Models\WilayahKecamatanModel';
    protected $format    = 'json';

    private function getInput(): ?array
    {
        try {
            $input = $this->request->getJSON(true);
        } catch (HTTPException $e) {
            return null;
        }
        return empty($input) ? null : $input;
    }

    // GET /api/wilayahkecamatan (opsional: ?q=kata_kunci)
    public function index()
    {
        $q = $this->request->getGet('q');
        if ($q) {
            $this->model->groupStart()
                        ->like('nama_kecamatan', $q, 'both', null, true)
                        ->groupEnd();
        }

        $data = $this->model->orderBy('id_kecamatan', 'ASC')->findAll();

        return $this->respond([
            'status'  => 200,
            'message' => 'Daftar wilayah kecamatan',
            'total'   => count($data),
            'data'    => $data,
        ]);
    }

    // GET /api/wilayahkecamatan/{id}
    public function show($id = null)
    {
        $data = $this->model->find($id);

        if (! $data) {
            return $this->failNotFound("Data kecamatan dengan id ($id) tidak ditemukan.");
        }

        return $this->respond([
            'status'  => 200,
            'message' => 'Detail wilayah kecamatan',
            'data'    => $data,
        ]);
    }

    // POST /api/wilayahkecamatan
    public function create()
    {
        $input = $this->getInput();
        if ($input === null) {
            return $this->fail('Body request harus berupa JSON dan tidak boleh kosong.', 400);
        }

        if (! $this->model->insert($input)) {
            return $this->fail($this->model->errors(), 400);
        }

        return $this->respondCreated([
            'status'  => 201,
            'message' => 'Data kecamatan berhasil ditambahkan.',
            'data'    => $this->model->find($this->model->getInsertID()),
        ]);
    }

    // PUT/PATCH /api/wilayahkecamatan/{id}
    public function update($id = null)
    {
        if (! $this->model->find($id)) {
            return $this->failNotFound("Data kecamatan dengan id ($id) tidak ditemukan.");
        }

        $input = $this->getInput();
        if ($input === null) {
            return $this->fail('Body request harus berupa JSON dan tidak boleh kosong.', 400);
        }

        // Skenario 8: cek id_kecamatan sudah dimiliki data lain -> 400
        if (isset($input['id_kecamatan']) && (int)$input['id_kecamatan'] !== (int)$id) {
            if ($this->model->find($input['id_kecamatan'])) {
                return $this->fail(['id_kecamatan' => 'ID Kecamatan sudah terdaftar pada data lain.'], 400);
            }
        }

        if (! $this->model->update($id, $input)) {
            return $this->fail($this->model->errors(), 400);
        }

        return $this->respond([
            'status'  => 200,
            'message' => 'Data kecamatan berhasil diperbarui.',
            'data'    => $this->model->find($id),
        ]);
    }

    // DELETE /api/wilayahkecamatan/{id}
    public function delete($id = null)
    {
        if (! $this->model->find($id)) {
            return $this->failNotFound("Data kecamatan dengan id ($id) tidak ditemukan.");
        }

        $this->model->delete($id);

        return $this->respondDeleted([
            'status'  => 200,
            'message' => "Data kecamatan dengan id ($id) berhasil dihapus.",
        ]);
    }
}
