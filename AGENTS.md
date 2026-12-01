# Deployment conventions

- Use Git to synchronize application code with the droplet; do not copy code
  files directly with SCP or rsync.
- Production uses the `main` branch. It runs from `/var/www/archival-backend`
  on `152.42.229.207`.
- Keep `.env` separate for local development and production. Never commit it
  or overwrite the production file with the local file.
- Follow `DEPLOYMENT.md` for deployment commands. Build frontend assets on the
  server; keep dependencies, generated assets, certificates, and runtime data
  outside Git synchronization.

## Spec Kit project context

- Before drafting a feature spec or implementation plan, read
  `.specify/memory/system-context.md` and the relevant linked source files.
- Treat that summary as a navigation aid. Verify current behavior in code and
  the authoritative API/operational docs before relying on it.
