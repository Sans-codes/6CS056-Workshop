<?php

namespace App\Http\Requests\Course;

// Courses have no unique field, so the update rules are identical to the
// store rules. Extending the store request keeps them written in one place.
class UpdateCourseRequest extends StoreCourseRequest
{
}
