# Quickstart: Resolution List Display

## Prerequisites

- Start the local application using the existing project setup.
- Use a local or approved non-production database containing more than 30 resolutions entered at different times.
- Sign in with an account allowed to view the resolution lists.

## Manual acceptance walkthrough

1. Open each resolution tab: Overall, Provincial, and Municipal. Confirm the newest-added record in that category appears first, regardless of approval date.
2. Confirm no more than 30 matching rows are visible initially and the count says `Showing 30 of N resolutions` when there are more than 30 matches.
3. Select **Show more** and confirm the next group of up to 30 appears in newest-added-first order.
4. Continue until all matches are displayed; confirm the button disappears.
5. Reveal more rows, then change a search or filter. Confirm the list returns to the first 30 matching rows.
6. Confirm role-based visibility and existing record actions remain unchanged.

## Expected result

Each resolution tab starts with its newest-added record and displays up to 30 matching rows at a time. **Show more** reveals successive groups of up to 30. Other document lists and API response order are unchanged.
