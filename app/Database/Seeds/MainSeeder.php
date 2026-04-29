<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use App\Models\UserModel;
use App\Models\SubjectModel;

class MainSeeder extends Seeder
{
    public function run()
    {
        $userModel = new UserModel();
        // Insert Admin/Faculty
        if (!$userModel->where('email', 'faculty@test.com')->first()) {
            $userModel->insert([
                'name' => 'Faculty User',
                'email' => 'faculty@test.com',
                'password' => password_hash('password', PASSWORD_DEFAULT),
                'role' => 'faculty'
            ]);
        }
        
        // Insert Student
        if (!$userModel->where('email', 'student@test.com')->first()) {
            $userModel->insert([
                'name' => 'Student User',
                'email' => 'student@test.com',
                'password' => password_hash('password', PASSWORD_DEFAULT),
                'role' => 'student'
            ]);
        }

        $subjectModel = new SubjectModel();
        if ($subjectModel->countAll() === 0) {
            $subjectModel->insertBatch([
                ['name' => 'Computer Science (CS101)'],
                ['name' => 'Advanced Mathematics (M201)'],
                ['name' => 'Physics I (PHY110)'],
                ['name' => 'Cybersecurity (SEC400)'],
                ['name' => 'Artificial Intelligence (AI500)']
            ]);
        }
    }
}
