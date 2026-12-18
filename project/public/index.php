<?php
declare(strict_types=1);

use App\Controllers\CourseController;
use App\Controllers\EnrollmentController;
use App\Controllers\UserController;
use App\Repositories\CourseRepository;
use App\Repositories\EnrollmentRepository;
use App\Repositories\UserRepository;

require_once dirname(__DIR__) . '/core.php';

$userRepo = new UserRepository($pdo);
$courseRepo = new CourseRepository($pdo);
$enrollmentRepo = new EnrollmentRepository($pdo);

$userController = new UserController($userRepo, $enrollmentRepo);
$courseController = new CourseController($courseRepo, $enrollmentRepo);
$enrollmentController = new EnrollmentController($enrollmentRepo, $userRepo, $courseRepo);

$action = $_GET['action'] ?? 'index';

switch ($action) {
    case 'show':
        $userController->show(max(0, (int) ($_GET['id'] ?? 0)));
        break;
    case 'create':
        $userController->create();
        break;
    case 'courses':
        $courseController->index();
        break;
    case 'course_show':
        $courseController->show(max(0, (int) ($_GET['id'] ?? 0)));
        break;
    case 'course_create':
        $courseController->create();
        break;
    case 'enroll_create':
        $enrollmentController->create();
        break;
    default:
        $userController->index();
}
