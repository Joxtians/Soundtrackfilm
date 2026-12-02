<?php
namespace App\Controllers\Api;

use CodeIgniter\HTTP\Exceptions\HTTPException;
use CodeIgniter\RESTful\ResourceController;

class WilayahKabupaten extends ResourceController
{
    protected $modelName = 'App\Models\WilayahKabupatenModel';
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

    // GET /api/wilayahkabupaten (opsional: ?q=kata_kunci)
    public function index()
    {
        $q = $this->request->getGet('q');
        if ($q) {
            $this->model->groupStart()
                        ->like('nama_kabupaten_kota', $q, 'both', null, true)
                        ->groupEnd();
        }

        $data = $this->model->orderBy('id_kabupaten', 'ASC')->findAll();

        return $this->respond([
            'status'  => 200,
            'message' => 'Daftar wilayah kabupaten/kota',
            'total'   => count($data),
            'data'    => $data,
        ]);
    }

    // GET /api/wilayahkabupaten/{id}
    public function show($id = null)
    {
        $data = $this->model->find($id);

        if (! $data) {
            return $this->failNotFound("Data kabupaten dengan id ($id) tidak ditemukan.");
        }

        return $this->respond([
            'status'  => 200,
            'message' => 'Detail wilayah kabupaten/kota',
            'data'    => $data,
        ]);
    }

    // POST /api/wilayahkabupaten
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
            'message' => 'Data kabupaten berhasil ditambahkan.',
            'data'    => $this->model->find($this->model->getInsertID()),
        ]);
    }

    // PUT/PATCH /api/wilayahkabupaten/{id}
    public function update($id = null)
    {
        if (! $this->model->find($id)) {
            return $this->failNotFound("Data kabupaten dengan id ($id) tidak ditemukan.");
        }

        $input = $this->getInput();
        if ($input === null) {
            return $this->fail('Body request harus berupa JSON dan tidak boleh kosong.', 400);
        }

        // Skenario 8: cek id_kabupaten sudah dimiliki data lain -> 400
        if (isset($input['id_kabupaten']) && (int)$input['id_kabupaten'] !== (int)$id) {
            if ($this->model->find($input['id_kabupaten'])) {
                return $this->fail(['id_kabupaten' => 'ID Kabupaten sudah terdaftar pada data lain.'], 400);
            }
        }

        if (! $this->model->update($id, $input)) {
            return $this->fail($this->model->errors(), 400);
        }

        return $this->respond([
            'status'  => 200,
            'message' => 'Data kabupaten berhasil diperbarui.',
            'data'    => $this->model->find($id),
        ]);
    }

    // DELETE /api/wilayahkabupaten/{id}
    public function delete($id = null)
    {
        if (! $this->model->find($id)) {
            return $this->failNotFound("Data kabupaten dengan id ($id) tidak ditemukan.");
        }

        $this->model->delete($id);

        return $this->respondDeleted([
            'status'  => 200,
            'message' => "Data kabupaten dengan id ($id) berhasil dihapus.",
        ]);
    }
}
