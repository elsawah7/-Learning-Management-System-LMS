<?php

namespace App\Repositories;

use App\Models\CourseLecture;

class LectureRepository
{
    public function createLecture(array $data)
    {
        return CourseLecture::create($data);
    }

    public function updateLecture(array $data, $id)
    {
        return CourseLecture::where('id', $id)->update($data);
    }
}
