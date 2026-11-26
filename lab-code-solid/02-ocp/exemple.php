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

interface SectionFormatter
{
    public function format(Section $section): string;
}

class TextFormatter implements SectionFormatter
{
    public function format(Section $section): string
    {
        return 'Section : ' . $section->nom;
    }
}

class HtmlFormatter implements SectionFormatter
{
    public function format(Section $section): string
    {
        return '<h2>' . $section->nom . '</h2>';
    }
}

class SectionDisplay
{
    public function __construct(private SectionFormatter $formatter)
    {
    }

    public function show(Section $section): string
    {
        return $this->formatter->format($section);
    }
}

$section = new Section(1, 'Sport', 'Actualités sportives');
$text = (new SectionDisplay(new TextFormatter()))->show($section);
$html = (new SectionDisplay(new HtmlFormatter()))->show($section);

if ($text !== 'Section : Sport' || $html !== '<h2>Sport</h2>') {
    throw new RuntimeException('Le formatage ne correspond pas au résultat attendu.');
}

echo $text . PHP_EOL;
echo $html . PHP_EOL;
echo "Test OCP réussi." . PHP_EOL;
