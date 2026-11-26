<?php

declare(strict_types=1);

class Section
{
    public function __construct(
        public int $id,
        public string $nom,
        public string $description
    ) {
    }
}

interface SectionRepository
{
    public function save(Section $section): void;

    public function findByName(string $nom): ?Section;
}

class SectionDAO implements SectionRepository
{
    private array $sections = [];

    public function save(Section $section): void
    {
        $this->sections[$section->nom] = $section;
    }

    public function findByName(string $nom): ?Section
    {
        return $this->sections[$nom] ?? null;
    }
}

class SectionService
{
    public function __construct(private SectionRepository $repository)
    {
    }

    public function create(Section $section): void
    {
        $this->repository->save($section);
    }

    public function find(string $nom): ?Section
    {
        return $this->repository->findByName($nom);
    }
}

$service = new SectionService(new SectionDAO());
$service->create(new Section(1, 'Sport', 'Actualités sportives'));
$section = $service->find('Sport');

if ($section === null || $section->description !== 'Actualités sportives') {
    throw new RuntimeException('La section créée devrait être retrouvée.');
}

echo 'Section trouvée : ' . $section->nom . PHP_EOL;
echo "Test DIP réussi." . PHP_EOL;
