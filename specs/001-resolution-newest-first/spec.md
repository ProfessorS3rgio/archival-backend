# Feature Specification: Newest Resolution First

**Feature Branch**: `Improve-displayArrangement`  
**Created**: 2026-12-01  
**Status**: Ready for Planning

**Input**: User description: "For the All Resolutions list, show the newest document that was added. Limit the display to 30 documents and add a button below like show more."

## User Scenarios & Testing

### User Story 1 - Find the Latest Added Resolution (Priority: P1)

As an archive user viewing resolutions, I want the most recently added resolution at the top so I can find and confirm new archive entries quickly.

**Why this priority**: Users should not have to search through older records to find the newest addition.

**Independent Test**: Open each resolution tab when the archive contains records added at different times and confirm the newest-added resolution appears first.

**Acceptance Scenarios**:

1. **Given** a resolution list contains records added at different times, **When** a user opens it, **Then** records appear from most recently added to least recently added.
2. **Given** a resolution was added after another but has an older approval date, **When** a user opens the list, **Then** the later-added resolution appears first.
3. **Given** a user searches or filters resolutions, **When** matching records are shown, **Then** they remain in newest-added-first order.
4. **Given** multiple resolutions share the same recorded addition time, **When** a user opens or refreshes the list, **Then** their relative order is consistent.

### User Story 2 - Browse a Long Resolution List (Priority: P2)

As an archive user, I want the list to start with a manageable number of resolutions and let me reveal more when needed.

**Why this priority**: The full archive contains many records, and showing them all at once makes the list harder to browse.

**Independent Test**: Open a list with more than 30 matching resolutions, confirm exactly 30 are initially displayed, then use the button below the list to reveal another group.

**Acceptance Scenarios**:

1. **Given** more than 30 resolutions match the current search and filters, **When** the list opens, **Then** it displays the first 30 in newest-added-first order.
2. **Given** more matching resolutions remain hidden, **When** the user selects **Show more**, **Then** the next 30 are revealed in order.
3. **Given** all matching resolutions are displayed, **When** the user views the bottom of the list, **Then** the **Show more** button is no longer shown.
4. **Given** a user changes a search or filter after revealing more rows, **When** new matching results are shown, **Then** the display resets to the first 30 results.

### Edge Cases

- The list has no resolutions or no resolutions match the active search or filters.
- Fewer than 30 matching resolutions are available.
- Several resolutions have identical recorded addition times.
- The final group contains fewer than 30 remaining resolutions.

## Requirements

### Functional Requirements

- **FR-001**: The Overall, Provincial, and Municipal resolution lists MUST show the newest-added resolution first by default.
- **FR-002**: Newest-added MUST mean when a resolution was entered into the archive, not the source document's approval or publication date.
- **FR-003**: Search and filter results MUST retain newest-added-first ordering.
- **FR-004**: The order of resolutions with the same addition time MUST remain consistent between list loads.
- **FR-005**: The list MUST display no more than 30 matching resolutions initially.
- **FR-006**: When more matching resolutions remain, a **Show more** button below the list MUST reveal up to 30 additional resolutions per selection.
- **FR-007**: The **Show more** button MUST disappear when all matching resolutions are displayed.
- **FR-008**: Changing the search, filters, or result set MUST return the visible list to its first 30 matches.
- **FR-009**: Existing resolution visibility, role permissions, filters, and displayed record content MUST remain unchanged.

### Key Entities

- **Resolution**: An archived provincial or municipal legislative resolution shown in a resolution list.
- **Addition time**: The time a resolution was entered into the archive.

## Success Criteria

### Measurable Outcomes

- **SC-001**: Each resolution tab begins with the most recently added record in its category.
- **SC-002**: Search and filter results appear in the same newest-added-first order.
- **SC-003**: No more than 30 matching resolutions are visible on initial load.
- **SC-004**: Selecting **Show more** increases the visible count by up to 30 until all matches are visible.
- **SC-005**: Existing visibility and role-based access outcomes remain unchanged.

## Assumptions

- The request covers the Overall, Provincial, and Municipal resolution tabs that share the resolution list screen. Other document lists and external JSON API ordering are outside this change.
- "Newest" refers to when a resolution was entered into the archive; approval and publication dates remain record data and do not control ordering.
- Existing search and filters continue to constrain the result set; the 30-row display cap applies to matching records.
- **Show more** reveals already loaded matching results; backend pagination is not requested.
