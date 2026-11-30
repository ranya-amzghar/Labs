<?php

// Example avec SRP
class Section{
    public function __construct(
        public int $id,
        public string $nom,
        public string $description
    ) {
    }
}

class SectionValidator{
    public function validate(Section $section): bool{
        return strlen($section->nom) >= 4;
    }
}

class SectionDAO{
    public function save(Section $section): string{
        return 'Section saved in database: ' . $section->nom;
    }
}