<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Models\Enrollment;
use InvalidArgumentException;
use PDO;
use RuntimeException;

final class EnrollmentRepository
{
    private const ALLOWED_STATUSES = ['active', 'completed', 'cancelled'];

    public function __construct(private PDO $pdo) {}

    public function create(int $userId, int $courseId, string $status = 'active'): int
    {
        if (!in_array($status, self::ALLOWED_STATUSES, true)) {
            throw new InvalidArgumentException('Недопустимый статус записи.');
        }

        $userStmt = $this->pdo->prepare('SELECT id FROM users WHERE id = :id');
        $userStmt->execute(['id' => $userId]);
        if (!$userStmt->fetch()) {
            throw new RuntimeException('Пользователь не найден.');
        }

        $courseStmt = $this->pdo->prepare('SELECT id FROM courses WHERE id = :id');
        $courseStmt->execute(['id' => $courseId]);
        if (!$courseStmt->fetch()) {
            throw new RuntimeException('Курс не найден.');
        }

        $dupStmt = $this->pdo->prepare(
            'SELECT id FROM enrollments WHERE user_id = :user_id AND course_id = :course_id'
        );
        $dupStmt->execute(['user_id' => $userId, 'course_id' => $courseId]);
        if ($dupStmt->fetch()) {
            throw new RuntimeException('Пользователь уже записан на этот курс.');
        }

        $stmt = $this->pdo->prepare(
            'INSERT INTO enrollments (user_id, course_id, status) VALUES (:user_id, :course_id, :status)'
        );
        $stmt->execute([
            'user_id' => $userId,
            'course_id' => $courseId,
            'status' => $status,
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    public function findById(int $id): ?Enrollment
    {
        $stmt = $this->pdo->prepare(
            'SELECT id, user_id, course_id, enrolled_at, status FROM enrollments WHERE id = :id'
        );
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();

        return $row ? Enrollment::fromArray($row) : null;
    }

    public function findByUserId(int $userId): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT id, user_id, course_id, enrolled_at, status FROM enrollments WHERE user_id = :user_id ORDER BY id DESC'
        );
        $stmt->execute(['user_id' => $userId]);

        return array_map(
            static fn(array $row): Enrollment => Enrollment::fromArray($row),
            $stmt->fetchAll()
        );
    }

    public function findByCourseId(int $courseId): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT id, user_id, course_id, enrolled_at, status FROM enrollments WHERE course_id = :course_id ORDER BY id DESC'
        );
        $stmt->execute(['course_id' => $courseId]);

        return array_map(
            static fn(array $row): Enrollment => Enrollment::fromArray($row),
            $stmt->fetchAll()
        );
    }

    public function updateStatus(int $id, string $status): bool
    {
        if (!in_array($status, self::ALLOWED_STATUSES, true)) {
            throw new InvalidArgumentException('Недопустимый статус записи.');
        }

        $stmt = $this->pdo->prepare(
            'UPDATE enrollments SET status = :status WHERE id = :id'
        );
        $stmt->execute(['id' => $id, 'status' => $status]);

        return $stmt->rowCount() > 0;
    }

    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare('DELETE FROM enrollments WHERE id = :id');
        $stmt->execute(['id' => $id]);

        return $stmt->rowCount() > 0;
    }
}
