# Feature Specification: Document Activity Search

**Created**: 2026-12-01  
**Status**: Implemented

## User need

Users need to find records in the home dashboard's Document Activity using information from the archive, including partial document numbers. Searching `9-1219` must find a Committee Report numbered `9-1219-26`, even when that number is absent from its title and extracted text.

## Requirements

- Search across all eleven document families listed in `.specify/memory/system-context.md`, including all four Programs categories.
- Match document numbers by case-insensitive substring for resolutions, ordinances, committee reports, MOAs, and national office communications where available. Include titles, authors, subjects, parties, relevant category details, dates, and extracted text supplied for activity search.
- Rank a number match above a comparable title, metadata, or extracted-text match. Keep document type, year, and author filters functional and retain newest-first ordering when no search is active.
- Avoid unnecessary expensive string comparisons during interactive search. Documents with no title must remain searchable through available metadata.
- Preserve current dashboard access permissions and existing document routes. Extracted text becomes searchable after its asynchronous extraction has completed.

## Acceptance scenarios

1. Given a committee report numbered `9-1219-26`, searching `9-1219` returns it in Document Activity, even if the title and extracted text omit the number.
2. Searching a partial ordinance, resolution, MOA, or national office number returns matching records when the number is present.
3. Searching a title, author, subject, party, or available extracted text still returns matching records; active filters continue to narrow the results.
4. Clearing the search restores the regular newest-first list.

## Implementation notes

The dashboard currently sends document metadata and extracted text to the browser and searches it there. The length check avoids impossible edit-distance comparisons, but the payload and per-query scan still grow with the archive; a server-side search and pagination would require a separate design if scale becomes a concern.

## Legislator Dashboard search

- Search the same eleven document families using document numbers, titles, authors, subjects, parties, category metadata, activity year, and available extracted text. For resolutions, ordinances, and their drafts, include attached-file names and extracted text as well as text stored on the record.
- Match case-insensitive substrings and require every whitespace-separated search term to appear in at least one searchable field. Do not silently substitute a spelling or drop a term; document numbers retain their punctuation. Exact document number matches rank highest.
- Preserve active type, activity-year, and author filters even when no records match. Filter choices should reflect the other active criteria while retaining selected values.
- Show 30 matching records initially and allow the user to show 30 more at a time. Reset the displayed count when search or filters change. Show available document numbers in results so users can identify the record.
- Acceptance: `9-1219` finds report `9-1219-26`; multiple search terms must all match across the record's searchable fields; a zero-result search must not silently clear a filter; all matches must remain accessible through Show more.
- Search runs on the authenticated server endpoint and returns 30 results at a time. The dashboard no longer receives the full archive text. Search considers stored record text and attached-file text where available, and returns a short excerpt when the first search term occurs in extracted text. PDF extraction and OCR are asynchronous and may not be complete.
- Exact substring matching is used for short words and partial numbers, including values that database full-text indexes may omit. This scans relevant text on the database and collects matching metadata on the server to compute filters and rank results; performance with production data must be measured. Pagination limits the response, not the database scan or server-side metadata collection.
