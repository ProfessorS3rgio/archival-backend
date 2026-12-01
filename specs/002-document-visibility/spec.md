# Feature Specification: Visibility Across Archive Documents

**Feature Branch**: `document-visibility-all-types`  
**Created**: 2026-12-01  
**Status**: Implemented

**Input**: User request: "In the add documents form, we need to add a toggle for Public / Private since we need to hide some documents, and our tables have a column is_visible. And also for the edit form and we need to apply this to all of document types." Follow-up: show a Visibility Status in document details, including Programs such as Boundary Disputes.

## User Scenarios & Testing

### User Story 1 - Set visibility while creating or editing any archive document (Priority: P1)

As an authorized archive user, I want to set each document to Public or Private when creating or editing it, so that private records are hidden from public archive services.

**Acceptance Scenarios**:

1. **Given** a user creates any supported archive document, **When** they choose Public or Private and save it, **Then** that visibility is saved with the record.
2. **Given** a document exists, **When** an authorized user edits it and changes visibility, **Then** the new visibility is saved without changing unrelated document fields.
3. **Given** an existing record has no explicit visibility value, **When** it is loaded or edited, **Then** the existing system default is treated as Public unless current schema or record data says otherwise.

### User Story 2 - See visibility on document details (Priority: P1)

As an archive user viewing a document, I want the details page to identify its Public or Private status, so that I can confirm its exposure setting.

**Acceptance Scenarios**:

1. **Given** a document is public, **When** its details are opened, **Then** Visibility Status reads Public.
2. **Given** a document is private, **When** its details are opened, **Then** Visibility Status reads Private.

## Supported document types

Visibility controls apply to every archive document family below, including each visible category or jurisdiction variant. “Programs” is a navigation group; Administrative Cases and Boundary Disputes are document categories within it. **Administrative Case** and **Boundary Dispute** are the canonical document type names. The older Accomplishment and Project names are retained as implementation identifiers in code and routes; their tables are renamed to `administrative_cases` and `boundary_disputes` by migration.

| Navigation group | UI category | Record family | Create/edit form | Detail page |
|---|---|---|---|---|
| Legislation | Resolutions: overall, provincial, municipal | Resolution | `resources/js/Pages/Forms/ResolutionForm.vue` | `resources/js/Pages/Show/ResolutionShow.vue` |
| Legislation | Ordinances: overall, provincial, municipal | Ordinance | `resources/js/Pages/Forms/OrdinanceForm.vue` | `resources/js/Pages/Show/OrdinanceShow.vue` |
| Legislation | Draft Resolutions | Draft Resolution | `resources/js/Pages/Forms/DraftResolutionForm.vue` | `resources/js/Pages/Show/DraftResolutionShow.vue` |
| Legislation | Draft Ordinances | Draft Ordinance | `resources/js/Pages/Forms/DraftOrdinanceForm.vue` | `resources/js/Pages/Show/DraftOrdinanceShow.vue` |
| Offices | Municipal Communications | Municipal Communication | `resources/js/Pages/Forms/MunicipalCommunicationForm.vue` | `resources/js/Pages/Show/MunicipalCommunicationShow.vue` |
| Offices | National Office Communications | National Office Communication | `resources/js/Pages/Forms/NationalOfficeForm.vue` | `resources/js/Pages/Show/NationalOfficeCommunicationShow.vue` |
| Offices | Provincial Offices | Provincial Office Communication | `resources/js/Pages/Forms/ProvincialOfficeForm.vue` | `resources/js/Pages/Show/ProvincialOfficeShow.vue` |
| Programs | Administrative Cases | Administrative Case (legacy identifier: Accomplishment) | `resources/js/Pages/Forms/AdministrativeCaseForm.vue` | `resources/js/Pages/Show/AdministrativeCaseShow.vue` |
| Programs | Boundary Disputes | Boundary Dispute (legacy identifier: Project) | `resources/js/Pages/Forms/BoundaryDisputeForm.vue` | `resources/js/Pages/Show/BoundaryDisputeShow.vue` |
| Programs | MOAs | Memorandum of Agreement | `resources/js/Pages/Forms/MemorandumOfAgreementForm.vue` | `resources/js/Pages/Show/MemorandumOfAgreementShow.vue` |
| Programs | Committee Reports | Committee Report | `resources/js/Pages/Forms/CommitteeReportForm.vue` | `resources/js/Pages/Show/CommitteeReportShow.vue` |

The dashboard's inline detail views for Resolutions, Ordinances, Draft Resolutions, and Draft Ordinances also show Visibility Status through the shared status component.

## Requirements

- **FR-001**: Each supported document form MUST expose the shared Public/Private visibility field on create and edit.
- **FR-002**: Create and update actions MUST persist the selected value in the record's `is_visible` field.
- **FR-003**: Each supported document detail page MUST display the record's visibility status.
- **FR-004**: Private documents MUST remain excluded from the public Sangguniang integration and protected by existing server-side visibility checks.
- **FR-005**: Adding a document family or category MUST trigger review of this complete inventory and corresponding visibility field, persistence, detail status, and public-access behavior.
- **FR-006**: Existing visibility defaults, role permissions, and private file delivery rules MUST be preserved unless separately changed by an approved feature.

## Source of truth

The full current archive category roster is also maintained in `.specify/memory/system-context.md`. Verify both references against `resources/js/Components/AppSidebar.vue`, `routes/web.php`, the document forms/details, controllers, models, and migrations before changing document-wide behavior.
