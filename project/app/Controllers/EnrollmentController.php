<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Repositories\CourseRepository;
use App\Repositories\EnrollmentRepository;
use App\Repositories\UserRepository;
use Throwable;

final class EnrollmentController
{
    public function __construct(
        private EnrollmentRepository $enrollments,
        private UserRepository $users,
        private CourseRepository $courses
    ) {}

    public function create(): void
    {
        $errors = [];
        $usersList = $this->users->findAll();
        $coursesList = $this->courses->findAll();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $userId = (int) ($_POST['user_id'] ?? 0);
            $courseId = (int) ($_POST['course_id'] ?? 0);

            try {
                $this->enrollments->create($userId, $courseId);
                header('Location: index.php?action=show&id=' . $userId);
                exit;
            } catch (Throwable $e) {
                $errors[] = $e->getMessage();
            }
        }

        require APP_ROOT . '/app/Views/enrollments/create.php';
    }
}
