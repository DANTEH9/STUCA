<?php

declare(strict_types=1);

final class DemoRepository
{
    public function __construct(private array $data)
    {
        if (!empty($_SESSION['demo_materials'])) {
            $this->data['materials'] = array_merge($_SESSION['demo_materials'], $this->data['materials']);
        }
    }

    public function findUserByEmail(string $email): ?array
    {
        foreach ($this->data['users'] as $user) {
            if (strcasecmp($user['email'], $email) === 0) {
                return $user;
            }
        }

        return null;
    }

    public function getStats(array $user): array
    {
        $average = 0;
        if (count($this->data['results']) > 0) {
            $average = (int) round(array_sum(array_column($this->data['results'], 'total')) / count($this->data['results']));
        }

        return [
            'modules' => count($this->data['modules']),
            'assignments' => count($this->data['assignments']),
            'materials' => count($this->data['materials']),
            'past_papers' => count($this->data['past_papers']),
            'average' => $average,
        ];
    }

    public function getModules(array $filters = []): array
    {
        return $this->filter($this->data['modules'], $filters);
    }

    public function getAssignments(array $filters = []): array
    {
        return $this->filter($this->data['assignments'], $filters);
    }

    public function getMaterials(array $filters = []): array
    {
        return $this->filter($this->data['materials'], $filters);
    }

    public function getPastPapers(array $filters = []): array
    {
        return $this->filter($this->data['past_papers'], $filters);
    }

    public function getResults(array $filters = []): array
    {
        return $this->filter($this->data['results'], $filters);
    }

    public function getTimetable(array $filters = []): array
    {
        return $this->filter($this->data['timetable'], $filters);
    }

    public function getAnnouncements(array $filters = []): array
    {
        return $this->filter($this->data['announcements'], $filters);
    }

    public function createMaterial(array $data): void
    {
        foreach ($this->data['modules'] as $module) {
            if (($module['code'] ?? '') === ($data['module_code'] ?? '')) {
                $data['module_name'] = $module['module_name'];
                break;
            }
        }

        $_SESSION['demo_materials'] ??= [];
        array_unshift($_SESSION['demo_materials'], $data);
    }

    private function filter(array $items, array $filters): array
    {
        return array_values(array_filter($items, function (array $item) use ($filters): bool {
            foreach ($filters as $key => $value) {
                $value = trim((string) $value);

                if ($value === '') {
                    continue;
                }

                if ($key === 'search') {
                    $haystack = strtolower(implode(' ', array_map('strval', $item)));
                    if (!str_contains($haystack, strtolower($value))) {
                        return false;
                    }

                    continue;
                }

                $candidate = strtolower((string) ($item[$key] ?? ''));
                if ($candidate !== strtolower($value)) {
                    return false;
                }
            }

            return true;
        }));
    }
}
