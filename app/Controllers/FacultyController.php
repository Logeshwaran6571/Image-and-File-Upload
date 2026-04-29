<?php

namespace App\Controllers;

use App\Models\AnswerSheetModel;
use App\Models\EvaluationModel;
use Dompdf\Dompdf;
use Dompdf\Options;

class FacultyController extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();
        $builder = $db->table('answer_sheets');
        $builder->select('answer_sheets.submission_uuid, answer_sheets.user_id, answer_sheets.subject_id, MIN(answer_sheets.created_at) as created_at, COUNT(answer_sheets.id) as pages, users.name as student_name, subjects.name as subject_name, evaluations.marks');
        $builder->join('users', 'users.id = answer_sheets.user_id');
        $builder->join('subjects', 'subjects.id = answer_sheets.subject_id');
        $builder->join('evaluations', 'evaluations.submission_uuid = answer_sheets.submission_uuid', 'left');
        $builder->groupBy(['answer_sheets.submission_uuid', 'answer_sheets.user_id', 'answer_sheets.subject_id', 'users.name', 'subjects.name', 'evaluations.marks']);
        $builder->orderBy('MIN(answer_sheets.created_at)', 'DESC');
        
        $data['submissions'] = $builder->get()->getResultArray();
        
        return view('faculty/dashboard', $data);
    }

    public function prepareMarksheet()
    {
        $userModel = new \App\Models\UserModel();
        $subjectModel = new \App\Models\SubjectModel();
        
        $data = [
            'students' => $userModel->where('role', 'student')->findAll(),
            'subjects' => $subjectModel->findAll(),
            'selected_student' => $this->request->getGet('student_id'),
            'selected_subject' => $this->request->getGet('subject_id'),
        ];
        
        return view('faculty/prepare_marksheet', $data);
    }

    public function downloadPdf($submission_uuid)
    {
        $answerSheetModel = new AnswerSheetModel();
        $sheets = $answerSheetModel->where('submission_uuid', $submission_uuid)->findAll();

        if (empty($sheets)) {
            return redirect()->to(base_url('faculty'));
        }

        $html = '<!DOCTYPE html><html><head><style>@page { margin: 0px; } body { margin: 0px; padding: 0px; text-align: center; background: #fff; } img { width: 100%; max-height: 100%; object-fit: contain; page-break-after: always; display: block; margin: 0; }</style></head><body>';
        foreach ($sheets as $sheet) {
            $path = FCPATH . $sheet['formatted_path'];
            if (file_exists($path)) {
                $type = pathinfo($path, PATHINFO_EXTENSION);
                $data = file_get_contents($path);
                $base64 = 'data:image/' . $type . ';base64,' . base64_encode($data);
                $html .= '<img src="' . $base64 . '">';
            }
        }
        $html .= '</body></html>';

        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', true);

        $dompdf = new Dompdf($options);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->loadHtml($html);
        $dompdf->render();

        $dompdf->stream("AnswerSheet_" . $submission_uuid . ".pdf", ["Attachment" => true]);
    }

    public function preview($submission_uuid)
    {
        $answerSheetModel = new AnswerSheetModel();
        $sheets = $answerSheetModel->where('submission_uuid', $submission_uuid)->findAll();

        if (empty($sheets)) {
            return redirect()->to(base_url('faculty'));
        }

        $db = \Config\Database::connect();
        $builder = $db->table('answer_sheets');
        $builder->select('answer_sheets.submission_uuid, MIN(answer_sheets.created_at) as created_at, users.name as student_name, subjects.name as subject_name');
        $builder->join('users', 'users.id = answer_sheets.user_id');
        $builder->join('subjects', 'subjects.id = answer_sheets.subject_id');
        $builder->where('answer_sheets.submission_uuid', $submission_uuid);
        $builder->groupBy(['answer_sheets.submission_uuid', 'users.name', 'subjects.name']);
        
        $metadata = $builder->get()->getRowArray();

        $evalModel = new EvaluationModel();
        $evaluation = $evalModel->where('submission_uuid', $submission_uuid)->first();
        $marks = $evaluation ? $evaluation['marks'] : null;

        $data = [
            'sheets' => $sheets,
            'metadata' => $metadata,
            'marks' => $marks
        ];

        return view('faculty/preview', $data);
    }

    public function saveMarks()
    {
        $submission_uuid = $this->request->getPost('submission_uuid');
        $marks = $this->request->getPost('marks');

        if ($marks < 0 || $marks > 100) {
            return redirect()->back()->with('error', 'Marks must be between 0 and 100.');
        }

        $evalModel = new EvaluationModel();
        $existing = $evalModel->where('submission_uuid', $submission_uuid)->first();

        if ($existing) {
            $evalModel->update($existing['id'], ['marks' => $marks]);
        } else {
            $evalModel->insert([
                'submission_uuid' => $submission_uuid,
                'marks' => $marks
            ]);
        }

        return redirect()->to(base_url('faculty'))->with('success', 'Marks saved successfully.');
    }

    public function reportCard($student_id)
    {
        $db = \Config\Database::connect();
        $builder = $db->table('answer_sheets');
        $builder->select('subjects.name as subject_name, COUNT(answer_sheets.id) as pages, MAX(evaluations.marks) as marks');
        $builder->join('subjects', 'subjects.id = answer_sheets.subject_id');
        $builder->join('evaluations', 'evaluations.submission_uuid = answer_sheets.submission_uuid', 'left');
        $builder->where('answer_sheets.user_id', $student_id);
        $builder->groupBy(['answer_sheets.submission_uuid', 'subjects.name']);
        
        $results = $builder->get()->getResultArray();

        $studentBuilder = $db->table('users')->where('id', $student_id)->select('name')->get()->getRowArray();
        
        $data = [
            'results' => $results,
            'student_name' => $studentBuilder['name']
        ];

        return view('faculty/report_card', $data);
    }
    public function uploadMarksheet()
    {
        $json = $this->request->getJSON(true);
        if (!$json) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Invalid data.']);
        }

        $student_id = $json['student_id'];
        $cropped_image = $json['image'];

        $image_parts = explode(";base64,", $cropped_image);
        $image_type_aux = explode("image/", $image_parts[0]);
        $image_type = $image_type_aux[1] ?? 'png';
        $image_base64 = base64_decode($image_parts[1]);

        $uploadPath = FCPATH . 'uploads/marksheets/';
        if (!is_dir($uploadPath)) {
            mkdir($uploadPath, 0777, true);
        }

        $fileName = uniqid('marksheet_') . '.' . $image_type;
        $filePath = $uploadPath . $fileName;
        file_put_contents($filePath, $image_base64);

        $marksheetModel = new \App\Models\MarksheetModel();
        $marksheetModel->insert([
            'student_id' => $student_id,
            'file_path' => 'uploads/marksheets/' . $fileName
        ]);

        return $this->response->setJSON(['status' => 'success', 'message' => 'Marksheet cropped and sent to student successfully.']);
    }
}
