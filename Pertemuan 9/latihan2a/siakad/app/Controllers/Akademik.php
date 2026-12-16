<?php

namespace App\Controllers;

class Akademik extends BaseController
{
    private function user()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }

        return null;
    }

    private function student()
    {
        if ($response = $this->user()) {
            return $response;
        }

        if (session()->get('user_role') !== 'mahasiswa') {
            return redirect()->to('/dashboard')
                ->with('error', 'Akses hanya untuk mahasiswa.');
        }

        return null;
    }

    private function lecturer()
    {
        if ($response = $this->user()) {
            return $response;
        }

        if (session()->get('user_role') !== 'dosen') {
            return redirect()->to('/dashboard')
                ->with('error', 'Akses hanya untuk dosen.');
        }

        return null;
    }

    private function studentData()
    {
        $db = \Config\Database::connect();

        return $db->table('mahasiswa')
            ->where('user_id', session()->get('user_id'))
            ->get()->getRowArray();
    }

    private function lecturerData()
    {
        $db = \Config\Database::connect();

        return $db->table('dosen')
            ->where('user_id', session()->get('user_id'))
            ->get()->getRowArray();
    }


    public function courses()
    {
        if ($response = $this->student()) {
            return $response;
        }

        $db = \Config\Database::connect();
        $student = $this->studentData();

        if (!$student) {
            return redirect()->to('/dashboard')
                ->with('error', 'Profil mahasiswa belum tersedia.');
        }

        $courses = $db->table('mata_kuliah')
            ->select('mata_kuliah.*, users.name AS dosen')
            ->join('dosen', 'dosen.id = mata_kuliah.dosen_id', 'left')
            ->join('users', 'users.id = dosen.user_id', 'left')
            ->where('mata_kuliah.program_studi_id', $student['program_studi_id'])
            ->orderBy('mata_kuliah.kode', 'ASC')
            ->get()
            ->getResultArray();

        return view('akademik/mata_kuliah', [
            'courses' => $courses
        ]);
    }

    public function students()
    {
        if ($response = $this->lecturer()) {
            return $response;
        }

        $db = \Config\Database::connect();
        $lecturer = $this->lecturerData();

        if (!$lecturer) {
            return redirect()->to('/dashboard')
                ->with('error', 'Profil dosen belum tersedia.');
        }

        $students = $db->table('mahasiswa')
            ->select('mahasiswa.id, mahasiswa.nim, mahasiswa.angkatan, users.name, users.email, program_studi.nama AS program_studi')
            ->join('users', 'users.id = mahasiswa.user_id')
            ->join('program_studi', 'program_studi.id = mahasiswa.program_studi_id')
            ->where('mahasiswa.program_studi_id', $lecturer['program_studi_id'])
            ->orderBy('users.name', 'ASC')
            ->get()
            ->getResultArray();

        return view('akademik/daftar_mahasiswa', [
            'students' => $students
        ]);
    }
    public function krs()
    {
        if ($response = $this->student()) {
            return $response;
        }

        $db = \Config\Database::connect();
        $student = $this->studentData();

        if (!$student) {
            return redirect()->to('/dashboard')
                ->with('error', 'Profil mahasiswa belum tersedia.');
        }

        $year = $this->request->getGet('tahun') ?? date('Y') . '/' . (date('Y') + 1);
        $semester = $this->request->getGet('semester') ?? 'Ganjil';

        $krs = $db->table('krs')
            ->where('mahasiswa_id', $student['id'])
            ->where('tahun_ajaran', $year)
            ->where('semester', $semester)
            ->get()->getRowArray();

        $details = [];
        $totalSks = 0;

        if ($krs) {
            $details = $db->table('krs_detail')
                ->select('krs_detail.id, mata_kuliah.kode, mata_kuliah.nama, mata_kuliah.sks, users.name AS dosen')
                ->join('mata_kuliah', 'mata_kuliah.id = krs_detail.mata_kuliah_id')
                ->join('dosen', 'dosen.id = mata_kuliah.dosen_id', 'left')
                ->join('users', 'users.id = dosen.user_id', 'left')
                ->where('krs_detail.krs_id', $krs['id'])
                ->get()->getResultArray();

            foreach ($details as $detail) {
                $totalSks += (int) $detail['sks'];
            }
        }

        $courses = $db->table('mata_kuliah')
            ->where('program_studi_id', $student['program_studi_id'])
            ->get()->getResultArray();

        return view('akademik/krs', [
            'krs' => $krs,
            'details' => $details,
            'courses' => $courses,
            'totalSks' => $totalSks,
            'year' => $year,
            'semester' => $semester
        ]);
    }

    public function createKrs()
    {
        if ($response = $this->student()) {
            return $response;
        }

        $student = $this->studentData();

        if (!$student) {
            return redirect()->to('/dashboard')->with('error', 'Profil mahasiswa tidak ditemukan.');
        }

        $year = $this->request->getPost('tahun_ajaran');
        $semester = $this->request->getPost('semester');

        if (!preg_match('/^\d{4}\/\d{4}$/', $year) || !in_array($semester, ['Ganjil', 'Genap'], true)) {
            return redirect()->back()->with('error', 'Tahun ajaran atau semester tidak valid.');
        }

        $db = \Config\Database::connect();

        $existing = $db->table('krs')
            ->where('mahasiswa_id', $student['id'])
            ->where('tahun_ajaran', $year)
            ->where('semester', $semester)
            ->countAllResults();

        if ($existing) {
            return redirect()->to('/akademik/krs?tahun=' . urlencode($year) . '&semester=' . $semester)
                ->with('error', 'KRS untuk semester tersebut sudah tersedia.');
        }

        $db->table('krs')->insert([
            'mahasiswa_id' => $student['id'],
            'tahun_ajaran' => $year,
            'semester' => $semester,
            'status' => 'Draft',
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ]);

        return redirect()->to('/akademik/krs?tahun=' . urlencode($year) . '&semester=' . $semester)
            ->with('success', 'KRS berhasil dibuat.');
    }

    public function addCourse()
    {
        if ($response = $this->student()) {
            return $response;
        }

        $db = \Config\Database::connect();
        $student = $this->studentData();
        $krsId = (int) $this->request->getPost('krs_id');
        $courseId = (int) $this->request->getPost('mata_kuliah_id');

        $krs = $db->table('krs')
            ->where('id', $krsId)
            ->where('mahasiswa_id', $student['id'])
            ->get()->getRowArray();

        if (!$krs || $krs['status'] !== 'Draft') {
            return redirect()->back()->with('error', 'KRS tidak ditemukan atau sudah disetujui.');
        }

        $course = $db->table('mata_kuliah')
            ->where('id', $courseId)
            ->where('program_studi_id', $student['program_studi_id'])
            ->get()->getRowArray();

        if (!$course) {
            return redirect()->back()->with('error', 'Mata kuliah tidak tersedia untuk program studi Anda.');
        }

        $exists = $db->table('krs_detail')
            ->where('krs_id', $krsId)
            ->where('mata_kuliah_id', $courseId)
            ->countAllResults();

        if ($exists) {
            return redirect()->back()->with('error', 'Mata kuliah sudah ditambahkan.');
        }

        $db->table('krs_detail')->insert([
            'krs_id' => $krsId,
            'mata_kuliah_id' => $courseId,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ]);

        return redirect()->back()->with('success', 'Mata kuliah berhasil ditambahkan.');
    }

    public function removeCourse($id)
    {
        if ($response = $this->student()) {
            return $response;
        }

        $db = \Config\Database::connect();
        $student = $this->studentData();

        $detail = $db->table('krs_detail')
            ->select('krs_detail.id')
            ->join('krs', 'krs.id = krs_detail.krs_id')
            ->where('krs_detail.id', $id)
            ->where('krs.mahasiswa_id', $student['id'])
            ->where('krs.status', 'Draft')
            ->get()->getRowArray();

        if (!$detail) {
            return redirect()->back()->with('error', 'Mata kuliah tidak dapat dihapus.');
        }

        $db->table('krs_detail')->where('id', $id)->delete();

        return redirect()->back()->with('success', 'Mata kuliah dihapus dari KRS.');
    }

    public function lecturerKrs()
    {
        if ($response = $this->lecturer()) {
            return $response;
        }

        $db = \Config\Database::connect();
        $lecturer = $this->lecturerData();

        if (!$lecturer) {
            return redirect()->to('/dashboard')->with('error', 'Profil dosen tidak ditemukan.');
        }

        $records = $db->table('krs')
            ->select('krs.id, krs.tahun_ajaran, krs.semester, krs.status, users.name AS mahasiswa, mahasiswa.nim')
            ->join('mahasiswa', 'mahasiswa.id = krs.mahasiswa_id')
            ->join('users', 'users.id = mahasiswa.user_id')
            ->join('krs_detail', 'krs_detail.krs_id = krs.id')
            ->join('mata_kuliah', 'mata_kuliah.id = krs_detail.mata_kuliah_id')
            ->where('mata_kuliah.dosen_id', $lecturer['id'])
            ->groupBy('krs.id')
            ->orderBy('krs.id', 'DESC')
            ->get()->getResultArray();

        return view('akademik/dosen_krs', ['records' => $records]);
    }

    public function approveKrs($id)
    {
        if ($response = $this->lecturer()) {
            return $response;
        }

        $db = \Config\Database::connect();
        $lecturer = $this->lecturerData();

        $krs = $db->table('krs')
            ->where('id', $id)
            ->get()->getRowArray();

        if (!$krs || !$lecturer) {
            return redirect()->back()->with('error', 'Pengajuan KRS tidak ditemukan.');
        }

        $hasCourse = $db->table('krs_detail')
            ->join('mata_kuliah', 'mata_kuliah.id = krs_detail.mata_kuliah_id')
            ->where('krs_detail.krs_id', $id)
            ->where('mata_kuliah.dosen_id', $lecturer['id'])
            ->countAllResults();

        if (!$hasCourse || $krs['status'] !== 'Draft') {
            return redirect()->back()->with('error', 'KRS tidak dapat disetujui.');
        }

        $db->table('krs')->where('id', $id)->update([
            'status' => 'Disetujui',
            'updated_at' => date('Y-m-d H:i:s')
        ]);

        return redirect()->back()->with('success', 'KRS berhasil disetujui.');
    }

    public function grades()
    {
        if ($response = $this->lecturer()) {
            return $response;
        }

        $db = \Config\Database::connect();
        $lecturer = $this->lecturerData();

        if (!$lecturer) {
            return redirect()->to('/dashboard')->with('error', 'Profil dosen tidak ditemukan.');
        }

        $records = $db->table('krs_detail')
            ->select('krs_detail.id AS detail_id, mata_kuliah.kode, mata_kuliah.nama AS mata_kuliah, mahasiswa.nim, users.name AS mahasiswa, krs.status, nilai.nilai_angka, nilai.nilai_huruf')
            ->join('krs', 'krs.id = krs_detail.krs_id')
            ->join('mahasiswa', 'mahasiswa.id = krs.mahasiswa_id')
            ->join('users', 'users.id = mahasiswa.user_id')
            ->join('mata_kuliah', 'mata_kuliah.id = krs_detail.mata_kuliah_id')
            ->join('nilai', 'nilai.krs_detail_id = krs_detail.id', 'left')
            ->where('mata_kuliah.dosen_id', $lecturer['id'])
            ->where('krs.status', 'Disetujui')
            ->orderBy('users.name', 'ASC')
            ->get()->getResultArray();

        return view('akademik/nilai', ['records' => $records]);
    }

    public function saveGrade($id)
    {
        if ($response = $this->lecturer()) {
            return $response;
        }

        $db = \Config\Database::connect();
        $lecturer = $this->lecturerData();
        $score = (float) $this->request->getPost('nilai_angka');

        if ($score < 0 || $score > 100 || !$lecturer) {
            return redirect()->back()->with('error', 'Nilai harus berada antara 0 sampai 100.');
        }

        $detail = $db->table('krs_detail')
            ->select('krs_detail.id')
            ->join('krs', 'krs.id = krs_detail.krs_id')
            ->join('mata_kuliah', 'mata_kuliah.id = krs_detail.mata_kuliah_id')
            ->where('krs_detail.id', $id)
            ->where('krs.status', 'Disetujui')
            ->where('mata_kuliah.dosen_id', $lecturer['id'])
            ->get()->getRowArray();

        if (!$detail) {
            return redirect()->back()->with('error', 'Data nilai tidak ditemukan atau tidak memiliki akses.');
        }

        if ($score >= 85) {
            $letter = 'A';
        } elseif ($score >= 80) {
            $letter = 'AB';
        } elseif ($score >= 75) {
            $letter = 'B';
        } elseif ($score >= 70) {
            $letter = 'BC';
        } elseif ($score >= 60) {
            $letter = 'C';
        } elseif ($score >= 50) {
            $letter = 'D';
        } else {
            $letter = 'E';
        }

        $existing = $db->table('nilai')
            ->where('krs_detail_id', $id)
            ->get()->getRowArray();

        $data = [
            'nilai_angka' => $score,
            'nilai_huruf' => $letter,
            'updated_at' => date('Y-m-d H:i:s')
        ];

        if ($existing) {
            $db->table('nilai')->where('id', $existing['id'])->update($data);
        } else {
            $data['krs_detail_id'] = $id;
            $data['created_at'] = date('Y-m-d H:i:s');
            $db->table('nilai')->insert($data);
        }

        return redirect()->back()->with('success', 'Nilai berhasil disimpan.');
    }

    public function transcript()
    {
        if ($response = $this->student()) {
            return $response;
        }

        $db = \Config\Database::connect();
        $student = $this->studentData();

        if (!$student) {
            return redirect()->to('/dashboard')->with('error', 'Profil mahasiswa tidak ditemukan.');
        }

        $records = $db->table('nilai')
            ->select('mata_kuliah.kode, mata_kuliah.nama, mata_kuliah.sks, nilai.nilai_angka, nilai.nilai_huruf, krs.tahun_ajaran, krs.semester')
            ->join('krs_detail', 'krs_detail.id = nilai.krs_detail_id')
            ->join('krs', 'krs.id = krs_detail.krs_id')
            ->join('mata_kuliah', 'mata_kuliah.id = krs_detail.mata_kuliah_id')
            ->where('krs.mahasiswa_id', $student['id'])
            ->where('krs.status', 'Disetujui')
            ->orderBy('krs.tahun_ajaran', 'ASC')
            ->get()->getResultArray();

        $points = [
            'A' => 4.0,
            'AB' => 3.5,
            'B' => 3.0,
            'BC' => 2.5,
            'C' => 2.0,
            'D' => 1.0,
            'E' => 0.0
        ];

        $totalSks = 0;
        $totalPoints = 0;

        foreach ($records as $record) {
            $sks = (int) $record['sks'];
            $totalSks += $sks;
            $totalPoints += $sks * ($points[$record['nilai_huruf']] ?? 0);
        }

        $ipk = $totalSks > 0 ? round($totalPoints / $totalSks, 2) : 0;

        return view('akademik/transkrip', [
            'records' => $records,
            'totalSks' => $totalSks,
            'ipk' => $ipk
        ]);
    }
}

