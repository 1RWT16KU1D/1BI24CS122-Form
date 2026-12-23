# Online Registration Portal

A production-quality university admissions registration web application built with semantic HTML5, CSS3, JavaScript, jQuery, and PHP 8.4, packaged with Docker for deployment on Render.

## Features

- **Editorial University Admissions Design**: Warm off-white canvas, deep navy typography, muted coral accents, numbered sections, and responsive two-column desktop / single-column mobile layout.
- **Interactive Registration Progress**: Live progress bar and section completion indicators that update as fields are completed.
- **Dual-Layer Validation**:
  - Client-side validation using jQuery and JavaScript with inline field error messages and smooth scroll-to-error.
  - Authoritative server-side validation in PHP with input sanitization, strict whitelists, and preserved form values when validation fails.
- **Printable Confirmation Receipt**:
  - Generates a unique application reference number (`AU-YYYY-XXXXXX`) and timestamp upon successful submission.
  - Includes a dedicated print stylesheet (`@media print`) and **Print Receipt** button.
  - Handles direct `GET` requests to `process.php` gracefully.

## Project Structure

```text
Registration-Portal/
├── index.php                # Registration form view
├── process.php              # Server-side handler & confirmation receipt
├── includes/
│   └── validation.php       # Shared option lists, sanitization, and validation
├── css/
│   └── style.css            # Editorial stylesheet & print media rules
├── js/
│   └── script.js            # jQuery/JS client-side validation & progress tracking
├── assets/
│   └── logo.svg             # Custom SVG university crest
├── Dockerfile               # php:8.4-apache container configured for Render
├── .dockerignore
└── README.md
```

## Local Development

### Option 1: PHP Built-in Server

```bash
cd Registration-Portal
php -S 127.0.0.1:8080
```

Open `http://127.0.0.1:8080` in your browser.

### Option 2: Docker

```bash
cd Registration-Portal
docker build -t registration-portal .
docker run --rm -p 10000:10000 -e PORT=10000 registration-portal
```

Open `http://localhost:10000` in your browser.

## Deploying on Render

1. Push the `Registration-Portal` repository to GitHub or GitLab.
2. In the [Render Dashboard](https://dashboard.render.com/), click **New +** &rarr; **Web Service**.
3. Connect your repository and set:
   - **Language / Runtime**: `Docker`
   - **Root Directory**: `Registration-Portal` (if the repository contains a parent folder; leave blank if `Dockerfile` is at the repository root)
   - **Instance Type**: Free (or your preferred tier)
4. Click **Create Web Service**. Render will build the `php:8.4-apache` image, inject the `$PORT` environment variable, and serve `index.php` on `0.0.0.0:$PORT`.
