# Mini Helpdesk PHP

A minimal, object-oriented helpdesk system built with PHP 8+, PDO, and SQLite.

## Features

- Ticket creation and resolution
- Object-Oriented Programming (OOP) structure
- Secure database interactions using PDO prepared statements
- XSS protection using `htmlspecialchars`
- Automatic database table creation

## Requirements

- PHP 8.0 or higher
- PDO SQLite extension enabled

## Installation

1. Clone the repository:
   ```bash
   git clone https://github.com/tu-usuario/nombre-repo.git
   cd nombre-repo
   ```

2. Start the local server:
   ```bash
   php -S localhost:8000
   ```

3. Open your browser and go to `http://localhost:8000`.

## Project Structure

```text
mini-helpdesk/
├── index.php          # Main entry point (Controller + View)
├── src/
│   └── Ticket.php     # Model class
├── data/              # SQLite database (auto-generated, ignored by git)
└── .gitignore
```

## License

MIT

## Status

[![PHP Validation](https://github.com/DiegoVina/mini-helpdesk/actions/workflows/php.yml/badge.svg)](https://github.com/DiegoVina/mini-helpdesk/actions/workflows/php.yml)