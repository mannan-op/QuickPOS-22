# QuickPOS Landing Page

**Course:** CS4002 Fundamentals of Software Project Management, FAST-NUCES Chiniot-Faisalabad Campus
**Instructor:** Ms. Maham Saleem
**Group ID:** 22

## Purpose

QuickPOS is a fictional Point of Sale (POS) product. This repository contains its responsive, PHP-based marketing landing page and a working contact form with server-side validation. The project is the CS4002 semester project: besides the website itself, the team manages the work with Jira (Scrum, two one-week sprints), a reviewed GitHub workflow (branches, pull requests, code review) and GitHub Actions CI (PHP syntax checks and automated tests).

The page has six sections: Navigation & Header, Hero (with an HTML/CSS POS mockup), Features, Pricing, Contact and Footer.

## Group members

| Name | Roll No | GitHub |
|---|---|---|
| Abdul Mannan | 22F-3618 | [mannan-op](https://github.com/mannan-op) |
| Huzaifa Yaseen | 22F-3252 | [Huzaifa-Yaseen](https://github.com/Huzaifa-Yaseen) |

## Technologies

- PHP 8 (no framework, no database, no email sending)
- HTML5, CSS3 (custom design, CSS variables, grid/flexbox) and vanilla JavaScript
- Google Fonts (Plus Jakarta Sans) is the only external resource; the page falls back to system fonts without it
- Plain-PHP test script (no Composer or PHPUnit needed)
- GitHub Actions for CI, Jira for planning

## Project structure

```
index.php             home page (assembles the partials)
contact.php           handles the contact form POST
thank-you.php         page shown after a valid submission
includes/             header, hero, features, pricing, contact, footer partials + helpers
src/ContactValidator.php   pure validation logic (testable without a browser)
assets/css, js, img   styles, scripts, images
tests/run_tests.php   automated tests
.github/workflows/ci.yml   CI pipeline
```

## Run locally

Requirements: PHP 8.0 or newer (the CI uses 8.2) with the `mbstring` extension (bundled with most installs).

```bash
git clone <repository-url>
cd <repository-folder>
php -S localhost:8000
```

Then open <http://localhost:8000> in a browser. No database or configuration is needed.

### Contact form

The form posts to `contact.php`. Name, email and message are validated on the server (`src/ContactValidator.php`):

- name: required, 2 to 80 characters
- email: required, valid format (`filter_var` with `FILTER_VALIDATE_EMAIL`), at most 254 characters
- message: required, 10 to 1000 characters
- all input is trimmed first, and all output is escaped with `htmlspecialchars`

Invalid input re-displays the form with error messages and the previously entered values. Valid input is redirected to `thank-you.php`. The submission is only simulated: nothing is stored or emailed.

## Run the tests

```bash
php tests/run_tests.php
```

The script prints PASS/FAIL for every check and exits with a non-zero status if any assertion fails. It has 20 checks: empty name, whitespace-only name, invalid and empty email, empty message, overlong message (1001 chars), exact limits (1000-char message, 80-char name, 1-char name), valid input, trimming and missing fields.

## How CI works

The workflow `.github/workflows/ci.yml` runs on:

- pushes to `feature/**`, `bugfix/**` and `main`
- pull requests targeting `main`

It runs on `ubuntu-latest` and does the following:

1. Checks out the code (`actions/checkout@v4`).
2. Sets up PHP 8.2 (`shivammathur/setup-php@v2`).
3. Runs `php -l` on every `.php` file found with `find`; if any file has a syntax error the step prints it and fails.
4. Runs `php tests/run_tests.php`; any failed assertion makes the job fail (the script exits with code 1).

The tests step still has an `if [ -f tests/run_tests.php ]` check from the first version of the workflow, when the tests were not on `main` yet. Since PR #8 the file is always there, so the step always runs the tests.

Example of CI catching a problem: the first push of the tests branch had a wrong boundary test, the run failed with `19 passed, 1 failed` (https://github.com/mannan-op/QuickPOS-22/actions/runs/48596411012). It was logged as Jira bug QP-29, fixed on the same branch, and the next run passed (https://github.com/mannan-op/QuickPOS-22/actions/runs/48596778880). This failure was pushed on purpose as a demonstration for the course.

## Workflow

Work is tracked in Jira (project key `QP`). Every change is made on a `feature/QP-<n>-...` or `bugfix/QP-<n>-...` branch, commit messages start with the Jira key (for example `QP-5: Add server-side email validation`), and changes reach `main` only through pull requests that pass CI.

Note: the plan was that each PR is reviewed by the other member. On 10 Dec Huzaifa Yaseen was not available, so his stories were reassigned to Abdul Mannan in Jira, and Abdul merged all PRs himself without a peer review. Each PR has a comment that says this.
