<?php
namespace App\Controllers\Api;

use CodeIgniter\HTTP\Exceptions\HTTPException;
use CodeIgniter\RESTful\ResourceController;

class FaktaPenduduk extends ResourceController
{
    protected $modelName = 'App\Models\FaktaPendudukModel';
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

    // GET /api/faktapenduduk
    // Opsional filter: ?tahun=&id_kelurahan=&id_jenis_kelamin=&id_usia=
    public function index()
    {
        $tahun          = $this->request->getGet('tahun');
        $idKelurahan    = $this->request->getGet('id_kelurahan');
        $idJenisKelamin = $this->request->getGet('id_jenis_kelamin');
        $idUsia         = $this->request->getGet('id_usia');

        if ($tahun) {
            $this->model->where('tahun', $tahun);
        }
        if ($idKelurahan) {
            $this->model->where('id_kelurahan', $idKelurahan);
        }
        if ($idJenisKelamin) {
            $this->model->where('id_jenis_kelamin', $idJenisKelamin);
        }
        if ($idUsia) {
            $this->model->where('id_usia', $idUsia);
        }

        $data = $this->model->orderBy('id', 'ASC')->findAll();

        return $this->respond([
            'status'  => 200,
            'message' => 'Daftar fakta penduduk',
            'total'   => count($data),
            'data'    => $data,
        ]);
    }

    // GET /api/faktapenduduk/{id}
    public function show($id = null)
    {
        $data = $this->model->find($id);

        if (! $data) {
            return $this->failNotFound("Data fakta penduduk dengan id ($id) tidak ditemukan.");
        }

        return $this->respond([
            'status'  => 200,
            'message' => 'Detail fakta penduduk',
            'data'    => $data,
        ]);
    }

    // POST /api/faktapenduduk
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
            'message' => 'Data fakta penduduk berhasil ditambahkan.',
            'data'    => $this->model->find($this->model->getInsertID()),
        ]);
    }

    // PUT/PATCH /api/faktapenduduk/{id}
    public function update($id = null)
    {
        if (! $this->model->find($id)) {
            return $this->failNotFound("Data fakta penduduk dengan id ($id) tidak ditemukan.");
        }

        $input = $this->getInput();
        if ($input === null) {
            return $this->fail('Body request harus berupa JSON dan tidak boleh kosong.', 400);
        }

        // Skenario 8: cek id sudah dimiliki data lain -> 400
        if (isset($input['id']) && (int)$input['id'] !== (int)$id) {
            if ($this->model->find($input['id'])) {
                return $this->fail(['id' => 'ID sudah terdaftar pada data lain.'], 400);
            }
        }

        if (! $this->model->update($id, $input)) {
            return $this->fail($this->model->errors(), 400);
        }

        return $this->respond([
            'status'  => 200,
            'message' => 'Data fakta penduduk berhasil diperbarui.',
            'data'    => $this->model->find($id),
        ]);
    }

    // DELETE /api/faktapenduduk/{id}
    public function delete($id = null)
    {
        if (! $this->model->find($id)) {
            return $this->failNotFound("Data fakta penduduk dengan id ($id) tidak ditemukan.");
        }

        $this->model->delete($id);

        return $this->respondDeleted([
            'status'  => 200,
            'message' => "Data fakta penduduk dengan id ($id) berhasil dihapus.",
        ]);
    }
}
