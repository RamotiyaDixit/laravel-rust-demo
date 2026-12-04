# Laravel × Rust — Processing Lab

A full-stack microservice demo in which **Laravel 13** handles the dashboard, request validation, and orchestration, while **Rust / Axum 0.8** performs text and numerical analysis.

## Features

- Responsive dark-themed Blade dashboard
- Text analysis: word count, Unicode character count, top-five word frequencies
- Numeric analytics: count, sum, mean, median, minimum, and maximum
- Server-side validation, bounded payloads, timeouts, and friendly service errors
- Docker Compose with an internal-only Rust service and health check
- Automated PHP feature tests and Rust unit/integration tests in GitHub Actions

## Architecture

```text
Browser -> Laravel :8080 -> HTTP/JSON -> Rust Axum :3000 (internal)
              |                         |
          Blade + CSRF             Pure algorithms
          Validation               JSON responses
          Error handling
```

Laravel is the public-facing application. Rust is only accessible on the internal Compose network; Laravel forwards validated requests to it via `RUST_SERVICE_URL`.

## Quick start

Requires **Docker** with Compose.

```bash
git clone https://github.com/RamotiyaDixit/laravel-rust-demo.git
cd laravel-rust-demo
docker compose up --build
```

Open **http://localhost:8080**. Run `docker compose down` to stop both services.

The first build downloads PHP and Rust dependencies and compiles the Rust binary. `APP_KEY` in `compose.yaml` is a fixed **development-only** placeholder: generate a secure key and configure secrets before any real deployment.

## API contract (internal Rust service)

| Method | Endpoint | Request body | Response |
|---|---|---|---|
| GET | `/health` | — | `{"status":"ok"}` |
| POST | `/analyze/text` | `{"text":"Rust rust!"}` | `word_count`, `character_count`, `top_words` |
| POST | `/analyze/numbers` | `{"numbers":[1,2,3,4]}` | `count`, `sum`, `mean`, `median`, `min`, `max` |

To try Rust independently:

```bash
cd rust
cargo run
# In another terminal:
curl -X POST http://localhost:3000/analyze/text -H 'content-type: application/json' -d '{"text":"Rust and Laravel work together"}'
```

For local Laravel development, run `composer install` in `laravel`, copy `.env.example` to `.env`, run `php artisan key:generate`, and then `php artisan serve --port=8080`. Set `RUST_SERVICE_URL=http://127.0.0.1:3000` in `.env` when running Rust locally.

## Test

```bash
cd rust && cargo fmt --check && cargo clippy --all-targets -- -D warnings && cargo test
cd ../laravel && composer install && php artisan test
```

CI runs Rust formatting, Clippy, Rust tests and Laravel feature tests on pushes and pull requests. No database, Node runtime, or API keys are required.

## Project layout

```text
laravel/
  app/Http/Controllers/AnalysisController.php
  app/Services/RustProcessor.php
  resources/views/dashboard.blade.php
  routes/web.php
  tests/Feature/AnalysisTest.php
rust/
  src/lib.rs
  src/main.rs
  tests/api.rs
compose.yaml
.github/workflows/ci.yml
```

## Design decisions

- **Why separate services?** Shows a realistic service boundary and allows independent scaling.
- **Why Blade?** A functional UI without a JavaScript build chain keeps focus on Laravel–Rust communication.
- **Why no database?** Both analyses are deterministic and stateless.

### Production notes

This is an educational demo, not a production deployment template. Replace the development `APP_KEY`, set `APP_DEBUG=false`, use a production web server, add authentication and rate limiting, implement observability, and deploy locked dependencies before production use.

## License

MIT — see [LICENSE](LICENSE).
