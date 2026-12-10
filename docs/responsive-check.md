# Responsive check (QP-21)

Checked on 10 Dec 2026 against `main` after PRs #1 to #8 were merged.

How: `php -S localhost:8000`, then headless Chromium at three widths (1280x800, 768x1024, 375x812).
For each page the script compares `document.documentElement.scrollWidth` with `window.innerWidth`.
If scrollWidth is bigger than the window width, the page scrolls sideways.

| Width (px) | Page | scrollWidth | innerWidth | No horizontal scroll |
|---|---|---|---|---|
| 1280 | home | 1280 | 1280 | yes |
| 1280 | contact-errors | 1280 | 1280 | yes |
| 1280 | thank-you | 1280 | 1280 | yes |
| 768 | home | 768 | 768 | yes |
| 768 | contact-errors | 768 | 768 | yes |
| 768 | thank-you | 768 | 768 | yes |
| 375 | home | 375 | 375 | yes |
| 375 | contact-errors | 375 | 375 | yes |
| 375 | thank-you | 375 | 375 | yes |

Pages: `home` is index.php, `contact-errors` is contact.php after an invalid submit, `thank-you` is thank-you.php after a valid submit.

Result: no horizontal scroll at any of the three widths. The mobile menu (hamburger) was also opened at 375px and fits the screen.
Screenshots of every width are in the evidence report.
