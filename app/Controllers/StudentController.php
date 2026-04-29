<?php

namespace App\Controllers;

use App\Models\SubjectModel;
use App\Models\AnswerSheetModel;

class StudentController extends BaseController
{
    public function index()
    {
        $subjectModel = new \App\Models\SubjectModel();
        $marksheetModel = new \App\Models\MarksheetModel();
        
        $db = \Config\Database::connect();
        $marksheetBuilder = $db->table('marksheets');
        $marksheetBuilder->select('marksheets.*, subjects.name as subject_name');
        $marksheetBuilder->join('subjects', 'subjects.id = marksheets.subject_id', 'left');
        $marksheetBuilder->where('marksheets.student_id', session()->get('id'));
        $marksheets = $marksheetBuilder->get()->getResultArray();

        $data = [
            'subjects' => $subjectModel->findAll(),
            'marksheets' => $marksheets
        ];

        return view('student/upload', $data);
    }

    public function upload()
    {
        $json = $this->request->getJSON(true);
        if (!$json) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Invalid JSON payload.']);
        }

        $subject_id = $json['subject_id'] ?? null;
        $images = $json['images'] ?? []; // Array of base64 strings

        if (empty($images) || !$subject_id) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Missing subject or images.']);
        }

        $submission_uuid = sprintf(
            '%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
            mt_rand(0, 0xffff), mt_rand(0, 0xffff),
            mt_rand(0, 0xffff),
            mt_rand(0, 0x0fff) | 0x4000,
            mt_rand(0, 0x3fff) | 0x8000,
            mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff)
        );

        $uploadPath = FCPATH . 'uploads/answers/';
        if (!is_dir($uploadPath)) {
            mkdir($uploadPath, 0777, true);
        }

        $answerSheetModel = new AnswerSheetModel();

        foreach ($images as $cropped_image) {
            $image_parts = explode(";base64,", $cropped_image);
            if (count($image_parts) < 2) continue;
            
            $image_type_aux = explode("image/", $image_parts[0]);
            $image_type = $image_type_aux[1] ?? 'png';
            $image_base64 = base64_decode($image_parts[1]);

            $fileName = uniqid('answersheet_') . '.' . $image_type;
            $filePath = $uploadPath . $fileName;
            file_put_contents($filePath, $image_base64);

            try {
                // Processing: A4 size is roughly 1:1.414, 1200x1697
                \Config\Services::image()
                    ->withFile($filePath)
                    ->resize(1200, 1697, true, 'height') 
                    ->save($filePath, 75); 
            } catch (\CodeIgniter\Images\Exceptions\ImageException $e) {
                // Proceed even if resize fails
            }

            $answerSheetModel->insert([
                'submission_uuid' => $submission_uuid,
                'user_id' => session()->get('id'),
                'subject_id' => $subject_id,
                'file_path' => 'uploads/answers/' . $fileName,
                'formatted_path' => 'uploads/answers/' . $fileName
            ]);
        }

        return $this->response->setJSON(['status' => 'success', 'message' => 'Answer sheet(s) uploaded successfully.']);
    }
}
