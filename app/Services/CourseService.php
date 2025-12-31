<?php

namespace App\Services;

use App\Repositories\CourseRepository;

class CourseService
{
    protected $courseRepository;
    public function __construct(CourseRepository $courseRepository)
    {
        $this->courseRepository = $courseRepository;
    }
    public function saveCourse(array $data, $photo = null)
    {
        //call repository to save or update course
        return $this->courseRepository->saveCourse($data, $photo);
    }
    public function getAllCourses()
    {
        return $this->courseRepository->getAllCourses();
    }
    public function findCourseById($id)
    {
        return $this->courseRepository->findCourseById($id);
    }

    public function updateCourse($id, array $data, $photo = null)
    {
        return $this->courseRepository->updateCourse($id, $data, $photo);
    }

    public function deleteCourse($id)
    {
        return $this->courseRepository->deleteCourse($id);
    }
    public function saveCourseGoals($courseId, $goals)
    {
        return $this->courseRepository->saveCourseGoals($courseId, $goals);
    }
    public function updateCourseGoals($courseId, $goals)
    {
        return $this->courseRepository->updateCourseGoals($courseId, $goals);
    }
}
