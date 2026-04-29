<?php

namespace App\Models;

use CodeIgniter\Model;

class MarksheetModel extends Model
{
    protected $table            = 'marksheets';
    protected $primaryKey       = 'id';
    protected $allowedFields    = ['student_id', 'subject_id', 'file_path'];
    protected $useTimestamps    = false;
}
