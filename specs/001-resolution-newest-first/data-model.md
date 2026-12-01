# Data Model: Resolution List Display

No entity, field, migration, or stored preference is required.

The existing `Resolution` model has a creation timestamp and the primary key `resolution_id`. The list orders existing resolution records by the timestamp and uses the primary key for consistent ties. The 30-row display cap is temporary UI state; it is not persisted. Resolution files and source approval dates are unchanged.
