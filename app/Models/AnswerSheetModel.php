<?php

namespace App\Models;

use CodeIgniter\Model;

class AnswerSheetModel extends Model
{
    protected $table = 'answer_sheets';
    protected $primaryKey = 'id';
    protected $allowedFields = ['submission_uuid', 'user_id', 'subject_id', 'file_path', 'formatted_path'];
}
