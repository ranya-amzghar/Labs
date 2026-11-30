<?php

// example sans SRP

class Section {

    public function __construct(
        public int $id,
        public string $nom,
        public string $description
    ) {
    }

    // Responsibility 1: Validation
    public function validate(): bool {
        return strlen($this->nom) >= 4;
    }

    // Responsibility 2: Saving
    public function save(): string {
        return 'Section saved in database: ' . $this->nom;
    }
}
