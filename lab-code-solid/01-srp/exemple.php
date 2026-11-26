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

class SectionValidator
{
    public function validate(Section $section): bool
    {
        return strlen($section->nom) >= 4;
    }
}

class SectionDAO
{
    public function save(Section $section): string
    {
        return 'Section saved in database: ' . $section->nom;
    }
}

$section = new Section(1, 'Sport', 'Actualités sportives');
$validator = new SectionValidator();
$dao = new SectionDAO();

if (!$validator->validate($section)) {
    throw new RuntimeException('Le nom de la section devrait être valide.');
}

$result = $dao->save($section);
$expected = 'Section saved in database: Sport';

if ($result !== $expected) {
    throw new RuntimeException('La section ne correspond pas au résultat attendu.');
}

echo $result . PHP_EOL;
echo "Test SRP réussi." . PHP_EOL;
