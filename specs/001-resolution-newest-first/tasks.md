---
description: "Task list for newest-first resolution ordering and progressive display"
---

# Tasks: Newest Resolution First and Show More

**Input**: Design documents from `specs/001-resolution-newest-first/`

**Prerequisites**: `plan.md`, `spec.md`, `research.md`, `data-model.md`, `quickstart.md`

**Tests**: No automated test tasks were requested; acceptance steps are documented in `quickstart.md`.

## Format: `[ID] [P?] [Story] Description`

## Phase 1: Setup

**Purpose**: Existing Laravel project is already initialized; no setup work is required.

## Phase 2: Foundational

**Purpose**: No shared prerequisite is needed for these changes.

## Phase 3: User Story 1 - Find the Latest Added Resolution (Priority: P1)

**Goal**: All resolution tabs show the newest-added resolution first.

**Independent Test**: Follow steps 1 and 6 in `specs/001-resolution-newest-first/quickstart.md`.

### Implementation

- [x] T001 [US1] Order the Overall, Provincial, and Municipal resolution queries by `created_at` descending and `resolution_id` descending for ties in `app/Http/Controllers/ResolutionController.php`.

## Phase 4: User Story 2 - Browse a Long Resolution List (Priority: P2)

**Goal**: Show up to 30 matching resolutions initially and reveal more on demand.

**Independent Test**: Follow steps 2 through 5 in `specs/001-resolution-newest-first/quickstart.md`.

### Implementation

- [x] T002 [US2] In `resources/js/Pages/Documents/Resolution/Resolutions.vue`, render the first 30 filtered resolutions, add a below-list **Show more** button that reveals up to 30 additional rows, update the visible/matching count, hide the button when complete, and reset the visible count when filters, search, or incoming resolution results change.

## Dependencies & Execution Order

### Phase Dependencies

- Setup: no tasks.
- Foundational: no tasks.
- US1 and US2 are independent and can be implemented in either order.

### User Story Dependencies

- US1 has no dependencies on US2.
- US2 has no dependencies on US1; both operate on the existing resolution list.

### Parallel Opportunities

- T001 and T002 affect different files and can be implemented in parallel.

## Implementation Strategy

Complete both stories for the requested result. Preserve the current API, permissions, filters, and other document list behavior. Use the manual acceptance walkthrough when verification is requested.

