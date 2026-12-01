# Research: Resolution Order and Progressive Display

## Decisions

1. Order each of the three resolution list queries by archive-entry timestamp descending and then `resolution_id` descending.
2. Keep the full matching resolution collection available to the existing client-side filters, initially render the first 30 matches, and reveal the next 30 on each **Show more** action. Reset the visible count when search/filter inputs or incoming results change.

## Rationale

- `ResolutionController::index` now has explicit newest-first ordering, but `provincialIndex` and `municipalIndex` still call `get()` without an order. This explains why a new record can appear last when a user is viewing one of those tabs.
- The `Resolution` model declares `resolution_id` as its primary key. Descending key order makes same-timestamp records consistent and places newer auto-incremented records first.
- The resolution Vue page already filters the server-provided array without sorting it. Its displayed order therefore follows the controller query.
- The page currently receives all matching records and computes client-side filters. A visible slice and incremental button preserve the current search/filter behavior without introducing server pagination or changing API contracts.
- The previous local sort edit is still uncommitted on `Improve-displayArrangement`; production runs `main` per `DEPLOYMENT.md`. A live production page cannot reflect that local edit until it is committed, pushed, and deployed through the documented release process.

## Alternatives considered

- **Sort by approval date**: Rejected; it describes the source resolution, not when the archive record was added.
- **Use backend pagination**: Deferred; the request limits what is displayed and asks for a button. Existing filters operate over the complete in-memory result set.
- **Change every document type or the API**: Rejected; the request is scoped to the resolution list screen.
