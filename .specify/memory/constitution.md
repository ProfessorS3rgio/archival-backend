# Archival System Constitution

## Core Principles

### I. Preserve Archival Records
Treat archival records, metadata, and stored files as durable public records. Preserve existing identifiers, file references, and history during changes. Make destructive actions explicit, authorized, and auditable; prefer additive database migrations and document any data-loss implications.

### II. Enforce Access at the Server
Validate input and enforce authentication, authorization, and visibility rules in Laravel on every relevant route, API, download, and file operation. Do not rely on frontend controls to protect records. Keep private documents and profile pictures behind authenticated or explicitly authorized delivery paths.

### III. Extend the Existing Laravel and Vue Architecture
Use the current Laravel application (PHP 8.2+, Laravel 12), Inertia, Vue 3, and Vite patterns. Reuse established routes, policies, services, components, validation, and response conventions. Add a new abstraction only when it solves a concrete need.

### IV. Keep Integrations Compatible and Documented
Treat documented REST API behavior and existing integrations as contracts. Preserve authentication, response shapes, filters, and visibility rules unless a requested change explicitly revises them. Update API and integration documentation when behavior changes.

### V. Verify Changes at the Right Boundaries
For changes with automated coverage, update or add focused Laravel/PHPUnit or Node tests for the affected behavior. For behavior not covered by automation, record a practical verification step in the plan. Include authorization, validation, failure handling, and relevant existing-record behavior in the review.

## Technical and Operational Constraints

- Production runs from `/var/www/archival-backend` on branch `main`; use Git to synchronize application code. Follow `DEPLOYMENT.md` for release steps.
- Keep local and production `.env` files separate. Never commit or overwrite production credentials with local values.
- Keep dependencies, generated frontend assets, certificates, and runtime data outside Git synchronization as documented.
- Production private document storage uses Cloudflare R2. Follow the existing private-disk and authenticated-delivery patterns.
- PDF text extraction uses the database queue and requires the documented worker and OCR tools in production. Account for asynchronous completion in user-facing behavior and verification.
- Do not run destructive database operations such as `migrate:fresh` against production. Assess migrations against existing archival data and document rollback effects.
- Preserve the existing deployment branch and host; a deployment is a separate, explicit operation governed by `DEPLOYMENT.md`.

## Development Workflow

- Before drafting a feature specification or plan, read `.specify/memory/system-context.md` and inspect the relevant source files and authoritative docs. Use the context file as a navigation aid, not as a substitute for verifying current behavior. Keep feature plans scoped to the requested behavior.
- Before implementation, state observable acceptance criteria and identify affected routes, permissions, data, API contracts, and deployment requirements.
- Prefer additive, backward-compatible changes. Call out any intentional behavior or schema break in the spec and plan.
- Run focused checks when requested or required by the implementation task, and report what ran and any environment limits. Do not claim verification that was not performed.
- Update relevant user, API, operational, and deployment documentation alongside behavior changes.

## Governance

This constitution guides Spec Kit specifications, plans, tasks, and implementation for the Archival System. Existing repository instructions, especially `AGENTS.md` and `DEPLOYMENT.md`, remain authoritative for their stated operational procedures. If a proposed change conflicts with this constitution or those instructions, surface the conflict in the plan and resolve it before implementation. Amend this document when project-wide principles or constraints change; feature-specific decisions belong in that feature's spec or plan.

**Version**: 1.1.0 | **Ratified**: 2026-12-01 | **Last Amended**: 2026-12-01

