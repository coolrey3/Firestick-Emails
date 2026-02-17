# Firestick Emails

A simple PHP web tool for bulk-generating sequential Amazon Firestick email addresses. Useful for managing multiple Firestick devices with a shared email domain.

## Screenshot

![Firestick Emails UI](screenshot.png)
> _Screenshot placeholder — add `screenshot.png` to the repo root after running locally._

## Features

- Generate 1–500 sequential `firestick{N}@mobilerepairtechs.com` email addresses
- Clean, centered table layout
- Sanitized input with min/max validation
- Single-file PHP — no dependencies required

## Requirements

- PHP 7.4 or higher (PHP 8.x supported)
- A web server with PHP support (Apache, Nginx, or PHP's built-in dev server)

## Usage

### Quick start (PHP built-in server)

```bash
git clone https://github.com/coolrey3/Firestick-Emails.git
cd Firestick-Emails
php -S localhost:8000
```

Then open [http://localhost:8000/firestickemail.php](http://localhost:8000/firestickemail.php) in your browser.

### Apache / Nginx

Copy `firestickemail.php` to your web root (e.g. `/var/www/html/`) and navigate to it in your browser.

### Steps

1. Enter the number of email addresses you need (1–500)
2. Click **Generate**
3. The table will display numbered email addresses with placeholder passwords

## Generated format

| # | Amazon E-mail | Password |
|---|--------------|----------|
| 1. | firestick1@mobilerepairtechs.com | **** |
| 2. | firestick2@mobilerepairtechs.com | **** |
| … | … | … |

## Development

```bash
# Syntax check
php -l firestickemail.php

# Run tests
php tests/FirestickEmailTest.php
```

## CI

This project uses GitHub Actions for automated PHP syntax checking on every push and pull request. See [`.github/workflows/ci.yml`](.github/workflows/ci.yml).

## License

MIT
