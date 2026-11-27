---
marp: true
theme: default
paginate: true
size: 16:9
style: |
  :root {
    --bg: #0B1628;
    --surface: #16263D;
    --card: #20334D;
    --accent: #38BDF8;
    --accent-hover: #0EA5E9;
    --light: #BAE6FD;
    --text: #E2E8F0;
    --white: #FFFFFF;
    --muted: #8293A8;
    --border: #2B4365;
  }

  section {
    background: var(--bg);
    color: var(--text);
    font-family: 'Segoe UI', Arial, sans-serif;
    padding: 28px 48px 45px 48px;
    font-size: 24px;
    border-top: 4px solid var(--accent);
  }

  h1, h2, h3 {
    color: var(--white);
  }

  h1 {
    color: var(--accent);
    font-size: 42px;
    margin: 0 0 14px 0;
    font-weight: 700;
  }

  h2 {
    font-size: 30px;
    border-bottom: 2px solid var(--accent);
    padding-bottom: 6px;
    margin: 12px 0 10px 0;
  }

  h3 {
    color: var(--accent);
    font-size: 26px;
    margin: 10px 0 6px 0;
  }

  p {
    line-height: 1.45;
    margin: 6px 0;
    font-size: 1em;
  }

  ul, ol {
    line-height: 1.45;
    margin: 6px 0 10px 0;
    padding-left: 24px;
    font-size: 0.98em;
  }

  li {
    margin-bottom: 6px;
  }

  li::marker {
    color: var(--accent);
  }

  strong {
    color: var(--light);
  }

  code {
    background: var(--surface);
    color: var(--light);
    padding: 3px 8px;
    border-radius: 5px;
    font-size: 0.9em;
  }

  pre {
    background: #070D18 !important;
    border: 1px solid var(--border);
    border-left: 4px solid var(--accent);
    border-radius: 8px;
    padding: 10px 16px !important;
    margin: 8px 0 !important;
  }

  pre code {
    background: none !important;
    color: #F8FAFC !important;
    font-size: 16px !important;
    line-height: 1.35 !important;
  }

  pre code span, pre code * {
    color: #F8FAFC !important;
  }

  blockquote {
    background: var(--surface);
    border-left: 4px solid var(--accent);
    padding: 10px 16px;
    color: var(--light);
    border-radius: 0 6px 6px 0;
    margin: 10px 0;
  }

  table {
    display: table !important;
    width: 100% !important;
    border-collapse: collapse !important;
    margin: 16px 0 !important;
    background: var(--surface) !important;
    border: 1px solid var(--border) !important;
    border-radius: 8px !important;
    overflow: hidden !important;
  }

  th {
    background: #1E3A5F !important;
    color: var(--accent) !important;
    padding: 12px 18px !important;
    border: 1px solid var(--border) !important;
    text-align: left !important;
    font-weight: 700 !important;
    font-size: 21px !important;
    letter-spacing: 0.4px !important;
  }

  td {
    background: var(--surface) !important;
    color: var(--text) !important;
    padding: 10px 18px !important;
    border: 1px solid var(--border) !important;
    font-size: 20px !important;
    line-height: 1.45 !important;
  }

  tr:nth-child(even) td {
    background: var(--card) !important;
  }

  td code {
    background: #070D18 !important;
    color: var(--accent) !important;
    border: 1px solid var(--border) !important;
    padding: 3px 8px !important;
    border-radius: 4px !important;
    font-size: 19px !important;
    font-family: 'Consolas', 'Courier New', monospace !important;
  }

  /* Cover slide */

  section.cover,
  section[data-marpit-pagination="1"] {
    text-align: left !important;
    background: linear-gradient(145deg, #070D18 0%, #0B1628 50%, #16263D 100%) !important;
    padding: 46px 60px !important;
    display: flex !important;
    flex-direction: column !important;
    justify-content: flex-start !important;
    align-items: flex-start !important;
    border-top: 5px solid var(--accent);
  }

  section.cover p:first-of-type,
  section[data-marpit-pagination="1"] p:first-of-type {
    display: flex !important;
    justify-content: space-between !important;
    align-items: center !important;
    width: 100% !important;
    margin: 0 0 35px 0 !important;
  }

  section.cover img,
  section[data-marpit-pagination="1"] img {
    height: 85px !important;
    width: auto !important;
    object-fit: contain !important;
    margin: 0 !important;
    padding: 0 !important;
  }

  section.cover img[alt*="Solicode"],
  section[data-marpit-pagination="1"] img[alt*="Solicode"] {
    height: 105px !important;
  }

  section.cover img[alt*="OFPPT"],
  section[data-marpit-pagination="1"] img[alt*="OFPPT"],
  section.cover img[alt*="Ofppt"],
  section[data-marpit-pagination="1"] img[alt*="Ofppt"] {
    background: #FFFFFF !important;
    padding: 6px 14px !important;
    border-radius: 8px !important;
  }

  section.cover h1,
  section[data-marpit-pagination="1"] h1 {
    font-size: 50px !important;
    color: var(--white) !important;
    text-align: left !important;
    margin: 20px 0 14px 0 !important;
    font-weight: 700 !important;
    letter-spacing: -1px !important;
  }

  section.cover p:not(:first-of-type),
  section[data-marpit-pagination="1"] p:not(:first-of-type) {
    color: var(--text) !important;
    font-size: 26px !important;
    line-height: 1.6 !important;
    text-align: left !important;
    margin: 6px 0 !important;
  }

  section.cover p:not(:first-of-type) strong,
  section[data-marpit-pagination="1"] p:not(:first-of-type) strong {
    color: var(--accent) !important;
  }

  section.cover::after,
  section[data-marpit-pagination="1"]::after {
    display: none !important;
  }

  section.lead {
    text-align: center;
  }

  section::after {
    content: "" !important;
    display: none !important;
  }

  section:not([data-marpit-pagination="1"]) {
    background: #FFFFFF;
    color: #1F2937;
  }

  section:not([data-marpit-pagination="1"]) h1,
  section:not([data-marpit-pagination="1"]) h2,
  section:not([data-marpit-pagination="1"]) h3 {
    color: #0F3B5D;
  }

  section:not([data-marpit-pagination="1"]) h1,
  section:not([data-marpit-pagination="1"]) h3,
  section:not([data-marpit-pagination="1"]) li::marker {
    color: #0369A1;
  }

  section:not([data-marpit-pagination="1"]) strong {
    color: #075985;
  }

  section:not([data-marpit-pagination="1"]) code {
    background: #EAF4FA;
    color: #075985;
  }

  section:not([data-marpit-pagination="1"]) blockquote {
    background: #EAF4FA;
    color: #164E63;
  }

  section:not([data-marpit-pagination="1"]) table {
    background: #F8FAFC !important;
    border-color: #CBD5E1 !important;
  }

  section:not([data-marpit-pagination="1"]) th {
    background: #E0F2FE !important;
    color: #075985 !important;
    border-color: #CBD5E1 !important;
  }

  section:not([data-marpit-pagination="1"]) td {
    background: #FFFFFF !important;
    color: #1F2937 !important;
    border-color: #CBD5E1 !important;
  }

  section:not([data-marpit-pagination="1"]) tr:nth-child(even) td {
    background: #F1F5F9 !important;
  }

  section:not([data-marpit-pagination="1"]) td code {
    background: #EAF4FA !important;
    color: #075985 !important;
    border-color: #CBD5E1 !important;
  }
---

![Solicode](logo_solicode.png) ![OFPPT](ofppt_logo.png)

# Découvrir les cinq principes SOLID

**SRP · OCP · LSP · ISP · DIP**

Étudiante : Ranya Amzghar  
Encadrant : Es-sarraj Fouad

---

## Plan de présentation

1. Problème et besoin
2. Définitions
3. Solution et démonstrations

---

# 1. Problème et besoin

**Problème**

- Une classe peut cumuler trop de responsabilités.
- Des classes peuvent dépendre fortement les unes des autres.
- Le code devient difficile à comprendre, modifier, tester et maintenir.

**Besoin**

Apprendre à appliquer les cinq principes SOLID pour mieux organiser le code, réduire les dépendances et faciliter la maintenance et l'évolution.

---

# 2. Définitions — SOLID

**SOLID** regroupe cinq principes de conception orientée objet qui aident à créer des logiciels plus faciles à comprendre, à faire évoluer et à tester.

| Lettre | Principe |
|:---:|:---|
| S | Single Responsibility Principle |
| O | Open/Closed Principle |
| L | Liskov Substitution Principle |
| I | Interface Segregation Principle |
| D | Dependency Inversion Principle |

---

## SRP — Responsabilité unique

**Définition :** une classe doit avoir une responsabilité principale et une seule raison de changer.

**Exemple:** 

```php
class Section{
    public function __construct(
        public string $nom
    ) {}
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
```
Exemple complet : `01-srp/exemple.php`

---

## OCP — Ouvert à l'extension, fermé à la modification

**Définition :** un logiciel peut être étendu sans modifier le code stable qui utilise ses abstractions.

**Exemple:** 

```php
interface SectionFormatter{
    public function format(Section $section): string;
}

class HtmlFormatter implements SectionFormatter{
    public function format(Section $section): string{
        return '<h2>' . $section->nom . '</h2>';
    }
}

$display = new SectionDisplay(new HtmlFormatter());
```
Exemple complet : `02-ocp/exemple.php`

---

## LSP — Substitution de Liskov

**Définition :** un sous-type peut remplacer son type parent sans rompre les attentes du code qui utilise ce type.

**Exemple:** 

```php
class FeaturedSection extends Section{
    public function getDisplayName(): string{
        return 'À la une : ' . $this->nom;
    }
}

function showSection(Section $section): string{
    return $section->getDisplayName();
}

$regular = showSection(new Section(1, 'Sport', 'Actualités sportives'));
$featured = showSection(new FeaturedSection(2, 'Culture', 'Actualités culturelles'));
```
Exemple complet : `03-lsp/exemple.php`

---

## ISP — Ségrégation des interfaces

**Définition :** une interface doit rester ciblée afin qu'un client ne dépende que des opérations dont il a besoin.

**Exemple:** 

```php
interface SectionReader{
    public function findAll(): array;
}

interface SectionWriter{
    public function save(Section $section): void;
}

class SectionDAO implements SectionReader, SectionWriter{
    // Implémente la lecture et la sauvegarde.
}
```
Exemple complet : `04-isp/exemple.php`

---

## DIP — Inversion des dépendances

**Définition :** la logique métier dépend d'abstractions plutôt que d'implémentations techniques concrètes.

**Exemple:** 

```php
interface SectionRepository{
    public function save(Section $section): void;
    public function findByName(string $nom): ?Section;
}

$service = new SectionService(new SectionDAO());
```
Exemple complet : `05-dip/exemple.php`

---

# 3. Démonstrations
