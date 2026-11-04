# Changelog

All significant changes to this project will be documented in this file.

## [4.03] - 2026-11-04
### New Features and Improvements
- Added the location measures (width, height and depth) with automatic volume calculation.
- Limited the location search to 50 results when assigning a location to a variant.
- Raised the minimum core version to 2026.6.

### Bug Fixes
- Fixed the locations tab of the product list, which showed the new and delete buttons and the selection checkboxes.
- Fixed the locations tab of the product list, which could stay empty or show an outdated total for up to one hour after adding locations.
- Fixed the status filter of the locations tab of the product list on PostgreSQL.
- Fixed the editing of a variant location, which did not show the warehouse and only offered locations without a warehouse.
- Fixed the cleaning of the location text fields, which allowed HTML code to be saved.
- Added the missing translation for the "Not blocked" status.
