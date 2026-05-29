<?php

declare(strict_types=1);

final class DatabaseRepository
{
    public function __construct(private PDO $pdo)
    {
    }

    public static function connect(array $config): self
    {
        $dsn = sprintf(
            'mysql:host=%s;port=%s;dbname=%s;charset=%s',
            $config['host'],
            $config['port'],
            $config['database'],
            $config['charset']
        );

        $pdo = new PDO($dsn, $config['username'], $config['password'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);

        $pdo->query('SELECT 1');

        return new self($pdo);
    }

    public function findUserByEmail(string $email): ?array
    {
        $statement = $this->pdo->prepare('SELECT * FROM users WHERE email = :email LIMIT 1');
        $statement->execute(['email' => $email]);
        $user = $statement->fetch();

        return $user ?: null;
    }

    public function getStats(array $user): array
    {
        $average = (int) $this->pdo->query('SELECT COALESCE(ROUND(AVG(total)), 0) FROM results')->fetchColumn();

        return [
            'modules' => (int) $this->pdo->query('SELECT COUNT(*) FROM modules')->fetchColumn(),
            'assignments' => (int) $this->pdo->query('SELECT COUNT(*) FROM assignments')->fetchColumn(),
            'materials' => (int) $this->pdo->query('SELECT COUNT(*) FROM study_materials')->fetchColumn(),
            'past_papers' => (int) $this->pdo->query('SELECT COUNT(*) FROM past_papers')->fetchColumn(),
            'average' => $average,
        ];
    }

    public function getModules(array $filters = []): array
    {
        $sql = 'SELECT code, module_name, lecturer, semester, credits, ca_score, ue_score, description FROM modules';
        return $this->queryWithFilters($sql, $filters, ['semester' => 'semester'], ['module_name', 'code', 'lecturer', 'description'], 'module_name');
    }

    public function getAssignments(array $filters = []): array
    {
        $sql = 'SELECT a.title, m.module_name, m.code AS module_code, a.lecturer, a.deadline, a.submission_type, a.status, a.semester
                FROM assignments a
                JOIN modules m ON m.id = a.module_id';
        return $this->queryWithFilters($sql, $filters, ['module_name' => 'm.module_name', 'semester' => 'a.semester', 'submission_type' => 'a.submission_type', 'status' => 'a.status'], ['a.title', 'm.module_name', 'm.code', 'a.lecturer'], 'a.deadline');
    }

    public function getMaterials(array $filters = []): array
    {
        $sql = 'SELECT sm.file_name, m.module_name, m.code AS module_code, sm.date_uploaded, sm.file_size, sm.file_type, sm.semester, sm.file_path
                FROM study_materials sm
                JOIN modules m ON m.id = sm.module_id';
        return $this->queryWithFilters($sql, $filters, ['module_name' => 'm.module_name', 'semester' => 'sm.semester', 'file_type' => 'sm.file_type'], ['sm.file_name', 'm.module_name', 'm.code'], 'sm.date_uploaded DESC');
    }

    public function getPastPapers(array $filters = []): array
    {
        $sql = 'SELECT pp.academic_year, pp.study_year, pp.semester, pp.exam_type, m.module_name, m.code AS module_code, pp.file_path
                FROM past_papers pp
                JOIN modules m ON m.id = pp.module_id';
        return $this->queryWithFilters($sql, $filters, ['academic_year' => 'pp.academic_year', 'study_year' => 'pp.study_year', 'semester' => 'pp.semester', 'exam_type' => 'pp.exam_type'], ['m.module_name', 'm.code', 'pp.exam_type'], 'm.module_name');
    }

    public function getResults(array $filters = []): array
    {
        $sql = 'SELECT m.module_name, m.code AS module_code, r.ca_score, r.ue_score, r.total, r.grade, r.status, r.semester
                FROM results r
                JOIN modules m ON m.id = r.module_id';
        return $this->queryWithFilters($sql, $filters, ['semester' => 'r.semester', 'status' => 'r.status'], ['m.module_name', 'm.code', 'r.grade'], 'm.module_name');
    }

    public function getTimetable(array $filters = []): array
    {
        $sql = 'SELECT t.day, t.time_slot AS time, m.module_name, m.code AS module_code, t.lecturer, t.room
                FROM timetable t
                JOIN modules m ON m.id = t.module_id';
        return $this->queryWithFilters($sql, $filters, ['day' => 't.day'], ['m.module_name', 'm.code', 't.lecturer', 't.room'], 'FIELD(t.day, "Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday"), t.time_slot');
    }

    public function getAnnouncements(array $filters = []): array
    {
        $sql = 'SELECT title, body, author, date_posted, class_group FROM announcements';
        return $this->queryWithFilters($sql, $filters, ['class_group' => 'class_group'], ['title', 'body', 'author', 'class_group'], 'date_posted DESC');
    }

    public function createMaterial(array $data): void
    {
        $moduleStatement = $this->pdo->prepare('SELECT id FROM modules WHERE code = :module_code OR module_name = :module_code LIMIT 1');
        $moduleStatement->execute(['module_code' => $data['module_code']]);
        $moduleId = $moduleStatement->fetchColumn();

        if (!$moduleId) {
            throw new RuntimeException('Selected module was not found.');
        }

        $statement = $this->pdo->prepare(
            'INSERT INTO study_materials (module_id, file_name, file_path, file_size, file_type, semester, uploaded_by)
             VALUES (:module_id, :file_name, :file_path, :file_size, :file_type, :semester, :uploaded_by)'
        );

        $statement->execute([
            'module_id' => $moduleId,
            'file_name' => $data['file_name'],
            'file_path' => $data['file_path'],
            'file_size' => $data['file_size'],
            'file_type' => $data['file_type'],
            'semester' => $data['semester'],
            'uploaded_by' => $data['uploaded_by'],
        ]);
    }

    private function queryWithFilters(string $sql, array $filters, array $exactFields, array $searchFields, string $orderBy): array
    {
        $where = [];
        $params = [];

        foreach ($exactFields as $field => $column) {
            if (!empty($filters[$field])) {
                $where[] = $column . ' = :' . $field;
                $params[$field] = $filters[$field];
            }
        }

        if (!empty($filters['search'])) {
            $searchParts = [];
            foreach ($searchFields as $index => $field) {
                $placeholder = 'search_' . $index;
                $searchParts[] = $field . ' LIKE :' . $placeholder;
                $params[$placeholder] = '%' . $filters['search'] . '%';
            }
            $where[] = '(' . implode(' OR ', $searchParts) . ')';
        }

        if ($where !== []) {
            $sql .= ' WHERE ' . implode(' AND ', $where);
        }

        $sql .= ' ORDER BY ' . $orderBy;

        $statement = $this->pdo->prepare($sql);
        $statement->execute($params);

        return $statement->fetchAll();
    }
}
