<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class CourseController extends Controller
{
    // Berperan sebagai Provider
    public function show($id)
    {
        $course = [
            'id' => $id,
            'title' => 'Pengantar Pendidikan Inklusif',
            'credits' => 3,
            'description' => 'Mata kuliah dasar untuk mendukung pendidikan berkualitas SDG 4.'
        ];

        return response()->json($course, 200);
    }

    // Berperan sebagai Consumer
    public function getCourseStudents($courseId)
    {
        // Melakukan HTTP Request langsung ke StudentService
        try {
            // Asumsi StudentService berjalan di port 8080
            $response = Http::get("http://localhost:8080/api/students/course/{$courseId}");

            if ($response->successful()) {
                return response()->json([
                    'course_id' => $courseId,
                    'students' => $response->json(),
                    'message' => 'Data mahasiswa berhasil diambil'
                ], 200);
            }

            return response()->json(['error' => 'Gagal mengambil data dari Student Service'], 500);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Student Service tidak dapat dihubungi'], 503);
        }
    }
}