# Implementation Plan: Newest Resolution First and Show More

**Branch**: `Improve-displayArrangement` | **Date**: 2026-12-01 | **Spec**: [spec.md](spec.md)

**Input**: Feature specification from `specs/001-resolution-newest-first/spec.md`

## Summary

Sort the Overall, Provincial, and Municipal resolution queries by archive-entry time descending, with `resolution_id` descending as a stable tie-break. The existing server order was only applied to `index`; the Provincial and Municipal list methods remained unordered. On the shared Vue list page, initially show 30 matching rows and reveal up to 30 more per **Show more** click. Reset the visible count when the search, filters, or incoming result set changes.

## Technical Context

**Language/Version**: PHP 8.2+; JavaScript ES modules  
**Primary Dependencies**: Laravel 12, Inertia 2, Vue 3  
**Storage**: Existing database; no schema changes  
**Testing**: No automated test addition or execution requested; acceptance walkthrough documented in `quickstart.md`  
**Target Platform**: Authenticated archival web application  
**Project Type**: Laravel + Inertia web application  
**Performance Goals**: Apply ordering to existing queries and reveal only a slice of already loaded results; add no per-record queries  
**Constraints**: Preserve search, client-side filters, roles, visibility, and fields; keep other document lists and API ordering unchanged  
**Scale/Scope**: Three queries in `ResolutionController.php` and the shared `Resolutions.vue` list screen

## Constitution Check

- **Preserve Archival Records**: PASS — read ordering and client display only; no data/schema mutation.
- **Enforce Access at the Server**: PASS — visibility and authorization rules remain unchanged.
- **Extend the Existing Laravel and Vue Architecture**: PASS — use the existing Eloquent queries and Vue computed list.
- **Keep Integrations Compatible and Documented**: PASS — API controllers and external response order are untouched.
- **Verify Changes at the Right Boundaries**: PASS — manual acceptance steps are recorded; no test results will be claimed.
- **Operational Constraints**: PASS — no migration or deployment work is included.

## Project Structure

### Documentation (this feature)

```text
specs/001-resolution-newest-first/
├── spec.md
├── plan.md
├── research.md
├── data-model.md
├── quickstart.md
├── checklists/requirements.md
└── tasks.md
```

### Source Code

```text
app/Http/Controllers/ResolutionController.php
resources/js/Pages/Documents/Resolution/Resolutions.vue
```

**Structure Decision**: Apply ordering after each list query's existing search and category conditions. The Vue component already applies author, subject, and year filters without sorting; slice that filtered array for progressive display and reset its visible count when inputs change.

## Complexity Tracking

No constitution violations or additional infrastructure are introduced.
