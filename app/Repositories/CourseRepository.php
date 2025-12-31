<?php

namespace App\Repositories;

use App\Models\Course;
use App\Models\CourseGoal;
use App\Traits\FileUploadTrait;

class CourseRepository
{
    use FileUploadTrait;

    public function saveCourse(array $data, $photo = null)
    {

        $course =  new Course();

        //remove course goals from data array
        $goals = $data['course_goals'];
        unset($data['course_goals']);

        if ($photo) {
            $data['course_image'] = $this->uploadFile($photo, 'course', $course->course_image);
        }

        $course->fill($data);
        $course->save();
        return $course;
    }
    public function getAllCourses()
    {
        return Course::with('category', 'subcategory')->orderby('id', 'ASC')->get();
    }
    public function findCourseById($id)
    {
        return Course::findOrFail($id);
    }

    public function updateCourse($id, array $data, $photo = null)
    {
        $goals = $data['course_goals'];
        unset($data['course_goals']);

        $course = $this->findCourseById($id);
        if ($photo) {
            $data['course_image'] = $this->uploadFile($photo, 'course', $course->course_image);
        }
        $course->update($data);
        return $course;
    }
    public function deleteCourse($id)
    {
        $course = $this->findCourseById($id);
        if ($course->course_image) {
            $imagePath = public_path(parse_url($course->course_image, PHP_URL_PATH));
            if (file_exists($imagePath)) {
                unlink($imagePath);
            }
        }
        $course->delete();
    }
    public function saveCourseGoals($courseId, $goals)
    {
        foreach ($goals as $goal) {
            if ($goal) {
                CourseGoal::create([
                    'course_id' => $courseId,
                    'goal_name' => $goal
                ]);
            }
        }
    }
    public function updateCourseGoals($courseId, $goals)
    {
        CourseGoal::where('course_id', $courseId)->delete();
        $this->saveCourseGoals($courseId, $goals);
    }
}
