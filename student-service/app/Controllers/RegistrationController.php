<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;

class RegistrationController extends ResourceController
{
    protected $format = 'json';

    public function register()
    {
        $json = $this->request->getJSON();
        $courseId = $json->course_id ?? null;
        $studentName = $json->student_name ?? null;

        if (!$courseId || !$studentName) {
            return $this->failValidationError('Course ID dan Student Name wajib diisi.');
        }

        // Consumer memanggil CourseService (Laravel) via HTTP cURL
        $client = \Config\Services::curlrequest();

        try {
            $response = $client->get('http://localhost:8000/api/courses/' . $courseId);

            if ($response->getStatusCode() == 200) {
                $courseData = json_decode($response->getBody(), true);

                $data = [
                    'student_name' => $studentName,
                    'course_id' => $courseId,
                    'course_title' => $courseData['title'],
                    'status' => 'Terdaftar',
                    'created_at' => date('Y-m-d H:i:s')
                ];

                return $this->respondCreated($data, 'Pendaftaran kelas berhasil dilakukan.');
            } else {
                return $this->failNotFound('Program Pelatihan / Course tidak ditemukan.');
            }
        } catch (\Exception $e) {
            return $this->failServerError('Gagal terhubung ke Course Service.');
        }
    }
}