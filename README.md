# Gestion des Formations — PHP OOP Exercise (TP 3: Classes & Objects)

A **PHP Object-Oriented Programming (OOP)** practical exercise (**TP 3 : Classes et objets — Exercice 1**) implementing trainee (`Stagiaire`) and training course (`formation`) management with a web interface.

---

## Technologies Used

- **PHP (7.4+)** — Object-Oriented Programming with classes, encapsulation (`private` typed properties), constructors, getters, type declarations, and `GET` form handling.
- **HTML5** — Semantic page structure and search form (`method="GET"`).
- **CSS3** — Custom styling with **CSS Grid** (`grid-template-columns: repeat(3, 1fr)`), card layout, shadows, and accent borders.
- **WampServer** — Local Apache/PHP development server.

---

## Project Structure

```text
php_ex/
├── assets/
│   └── tp-exercice.png   # Original TP exercise sheet
├── stagiaire.php         # Stagiaire class definition
├── formation.php         # formation class definition
├── index.php             # Main web interface, test data & search form
└── README.md             # Project documentation
```

---

## Implemented Classes & Features

### 1. `Stagiaire` ([`stagiaire.php`](stagiaire.php))
- **Attributes:** `private string $nom`, `private array $notes`
- **Methods:**
  - `__construct(string $nom, array $notes)`
  - `getNom(): string` / `getNotes(): array`
  - `calculerMoyenne(): float` — Calculates the average grade of the trainee (formatted to 2 decimals).
  - `trouverMax(): float` — Returns the highest grade.
  - `trouverMin(): float` — Returns the lowest grade.

### 2. `formation` ([`formation.php`](formation.php))
- **Attributes:** `private string $intitule`, `private int $nbrJours`, `private array $stagiaires`
- **Methods:**
  - `__construct(string $intitule, int $nbrJours, array $stagiaires)`
  - `getIntitule(): string` / `getNbrJours(): int` / `getStagiaires(): array`
  - `calculerMoyenneFormation(): float` — Calculates the overall average across all trainees.
  - `getIndexMax(): int` — Returns the array index of the trainee with the highest average.
  - `afficherNomMax(): string` — Returns the name of the top-performing trainee.
  - `afficherMinMax(): float` — Returns the lowest grade of the top-performing trainee.
  - `trouverMoyenneParNom($nomSearch)` — Searches for a trainee by name and returns their average (or `null` if not found).

### 3. Web Interface ([`index.php`](index.php))
- Generates 30 `Stagiaire` instances with randomized grades (`8` to `20`) inside a `"Développement Web"` (`30` days) `formation`.
- Displays trainee cards in a 3-column CSS Grid showing each trainee's average, max grade, and min grade.
- Displays overall formation statistics (formation average, best trainee's position, name, and minimum grade).
- Provides a `GET` search form to look up a trainee's average by name, with output escaping via `htmlspecialchars()`.

---

## How to Run Locally

1. Place the `php_ex` folder inside your local server root (e.g., `c:\wamp64\www\php_ex`).
2. Start **WampServer** (Apache).
3. Open your browser and navigate to:
   ```text
   http://localhost/php_ex/
   ```

---

## Exercise Statement (TP 3 — Exercice 1)

![TP 3 : Classes et objets - Exercice 1](assets/tp-exercice.png)
