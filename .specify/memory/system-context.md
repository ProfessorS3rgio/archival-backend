# System Context for Spec Kit

**Last reviewed:** 2026-12-01  
**Purpose:** A compact map of the existing Archival System for future feature specifications and plans. This describes observed code and documentation; it is not a replacement for either. Recheck the linked sources when behavior matters, and treat current code plus current operational docs as authoritative if this summary is stale.

## Product and users

The application manages a searchable digital archive of provincial legislative and administrative records. It also supplies read-only archive data to an external Sangguniang Panlalawigan website. The archive contains resolutions, ordinances, drafts, municipal and government-office communications, projects, accomplishments, memorandums of agreement, committee reports, and related Sangguniang Panlalawigan terms, officials, and profile pictures.

The main web application is authenticated. `admin` users have administrative functions. `staff` users can review and download archive records, create records, and manage their own records; staff do not have system-wide administration and can only edit or delete records they created. These rules are enforced across middleware and resource handlers; verify the affected route and model behavior for every change rather than assuming one global policy covers all paths. See `AdminMiddleware`, `RestrictStaffAccess`, `StaffDocumentAccess`, and `DEPLOYMENT.md`.

## Architecture

- **Server:** PHP 8.2+ and Laravel 12. Web controllers and API controllers are under `app/Http/Controllers`; domain records are represented by Eloquent models under `app/Models`.
- **Web client:** Vue 3 pages and components use Inertia. Vite builds frontend assets. The application has authenticated routes in `routes/web.php` and JSON routes in `routes/api.php`.
- **Persistence:** Laravel migrations in `database/migrations` define schema changes. Record families generally have separate models/tables; many document types have dedicated controllers and API serializers.
- **Supporting services:** `app/Services` contains archive, file, PDF, profile-picture, logging, and related application services. Prefer extending the closest existing pattern before introducing a parallel subsystem.
- **Verification:** PHP feature checks live under `tests/php`; JavaScript tests live under `tests/js`. Available commands are in `composer.json` and `package.json`.

## Main request surfaces

1. **Authenticated archive UI:** users sign in and work with document lists, details, uploads, downloads, profile settings, and other role-appropriate functions. Administrative areas such as account management, settings, system logs, and Sangguniang Panlalawigan management are restricted to admins or separately guarded routes.
2. **Versioned REST API:** document routes live under `/api/v1`. The documented integration uses a Sanctum bearer token with `documents:read`; the routes also support a signed-in Sanctum session. API clients are separately restricted by middleware. The Sangguniang integration receives visible, non-draft documents; hidden records are omitted and direct reads/downloads return not found. It can also read Sangguniang terms, officials, and profile pictures. Read `API_INTEGRATION.md` before changing this contract and `API_DOCUMENTATION.md` for route and field details.
3. **Archive chat/assistant:** archive chat routes and assistant endpoints are in `routes/api.php`; local/public behavior is controlled by middleware and configuration. The assistant is intended to answer from visible, approved records. Read `docs/ARCHIVE_ASSISTANT.md` and its tests before changing sources, access, or exposure.

## Records, access, and files

- Visibility is part of the archive contract. The public Sangguniang integration must not expose hidden records or draft ordinances/resolutions. Do not infer that all authenticated web users or all API clients share identical access.
- Staff can read/download all archive records, while ownership checks restrict their edit/delete actions. Administrative operations require admin access. Confirm the exact behavior through the route, middleware, controller/service, and focused tests affected by a proposed change.
- Document files and profile pictures use the `private` storage disk. Production stores private files in Cloudflare R2. Serve files through existing authenticated, authorized, or short-lived signed routes; do not introduce public object URLs for private records.
- Upload, preview, conversion, and download flows are implemented in controllers/services and are security-sensitive. Preserve server-side validation, path traversal protections, content handling, visibility checks, and activity logging where applicable.

## Asynchronous PDF processing

Stored document records can trigger `QueuePdfTextExtraction`, which dispatches `ExtractStoredPdfText` to the database queue. Text extraction supports PDFs and uses `pdftoppm` plus Tesseract OCR for image-only PDFs when available. Extraction is asynchronous, so searchable text may appear after upload. Production worker, OCR prerequisites, queue migration, and restart procedures are documented in `DEPLOYMENT.md`. Do not assume browser-side PDF.js performs OCR; it reads an embedded text layer for optional form autofill.

## Operational invariants

- Production runs on branch `main` at `/var/www/archival-backend` on the droplet. Use Git to synchronize application code and follow `DEPLOYMENT.md` for releases.
- Keep `.env`, credentials, runtime data, certificates, installed dependencies, and generated assets out of Git synchronization. Never copy local environment values into production.
- Evaluate schema changes against existing archival data. Production migrations are explicit; do not use `migrate:fresh` or import SQL backups as a routine deployment step.
- A feature spec does not authorize deployment. Production deployment remains a separate, explicit request.

## Source map

| Concern | Primary project sources |
|---|---|
| Project and runtime requirements | `composer.json`, `package.json`, `.env.example` |
| Web and API route surface | `routes/web.php`, `routes/api.php` |
| Authorization and API client restrictions | `app/Http/Middleware`, `app/Support/StaffDocumentAccess.php`, `app/Providers/AppServiceProvider.php` |
| Archive data model | `app/Models`, `database/migrations` |
| External API contract | `API_INTEGRATION.md`, `API_DOCUMENTATION.md`, `app/Http/Controllers/Api` |
| File storage and PDF processing | `app/Http/Controllers/FileController.php`, `app/Services`, `app/Jobs`, `app/Observers` |
| Archive assistant | `docs/ARCHIVE_ASSISTANT.md`, `app/Services/ArchiveAssistant.php`, `app/Http/Controllers/Api/ArchiveChatController.php` |
| Production procedures | `AGENTS.md`, `DEPLOYMENT.md`, `deploy/` |
| Existing automated checks | `tests/php`, `tests/js`, `composer.json`, `package.json` |

## How to use this context

Before drafting a Spec Kit feature specification or plan, read this file and the relevant linked sources. Use it to identify existing actors, access boundaries, data and integrations that the feature may affect. Keep the feature spec focused on requested user value; put implementation choices in the plan. If the requested behavior conflicts with current policy or documentation, surface the conflict rather than silently treating the current behavior as the new requirement.
