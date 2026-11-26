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

    public function getDisplayName(): string
    {
        return $this->nom;
    }
}

class FeaturedSection extends Section
{
    public function getDisplayName(): string
    {
        return 'À la une : ' . $this->nom;
    }
}

function showSection(Section $section): string
{
    return $section->getDisplayName();
}

$regularSection = showSection(new Section(1, 'Sport', 'Actualités sportives'));
$featuredSection = showSection(new FeaturedSection(2, 'Culture', 'Actualités culturelles'));

if ($regularSection !== 'Sport' || $featuredSection !== 'À la une : Culture') {
    throw new RuntimeException('Les sections ne correspondent pas au résultat attendu.');
}

echo $regularSection . PHP_EOL;
echo $featuredSection . PHP_EOL;
echo "Test LSP réussi." . PHP_EOL;
