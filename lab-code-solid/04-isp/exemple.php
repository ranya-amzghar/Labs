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

interface SectionReader
{
    public function findAll(): array;
}

interface SectionWriter
{
    public function save(Section $section): void;
}

class SectionDAO implements SectionReader, SectionWriter
{
    private array $sections = [];

    public function save(Section $section): void
    {
        $this->sections[] = $section;
    }

    public function findAll(): array
    {
        return $this->sections;
    }
}

function listSectionNames(SectionReader $reader): string
{
    $names = [];

    foreach ($reader->findAll() as $section) {
        $names[] = $section->nom;
    }

    return implode(', ', $names);
}

$dao = new SectionDAO();
$dao->save(new Section(1, 'Sport', 'Actualités sportives'));
$dao->save(new Section(2, 'Culture', 'Actualités culturelles'));
$names = listSectionNames($dao);

if ($names !== 'Sport, Culture') {
    throw new RuntimeException('La liste ne correspond pas au résultat attendu.');
}

echo 'Sections : ' . $names . PHP_EOL;
echo "Test ISP réussi." . PHP_EOL;
