<?php

namespace App\Models;

use CodeIgniter\Model;

class EvaluationModel extends Model
{
    protected $table = 'evaluations';
    protected $primaryKey = 'id';
    protected $allowedFields = ['submission_uuid', 'marks'];
}
