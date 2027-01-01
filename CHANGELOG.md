# Changelog

## 0.2.1 (2027-01-01)

- Fixed (#1): the saved work and the settings of the exercise reach JavaScript as data attributes of the element, not as js_call_amd arguments, which Moodle limits to 1024 characters. A developer debugging notice on the submission pages is gone.

## 0.2.0 (2026-12-27)

- Refactored `editor.js` to delegate to `filter_aisim/registry-lazy` (dynamic per-simulation lazy loading) and added a dynamic localized scenario dropdown (`settings-lazy.js`) in assignment settings.
- Localized all 13 simulation names in the assignment settings (`sim_cm` through `sim_rnn` in `en`, `sr_lt`, `sr_cr`).
- Oversized submissions (> 256 KB) now report a clear validation error instead of silently saving an empty submission, and invalid JSON in `Extra simulation JSON` is rejected on form validation.
- Added PHPUnit tests (`tests/locallib_test.php`) and enabled `phpunit` and `savepoints` in CI.
- Added `source`, `tracker` and `documentation` metadata in `version.php`, raised maturity to `MATURITY_BETA`, and updated `description.html` with the full 4-plugin family and live demo link.
- Requires `filter_aisim` `1.1.0` (`2026122701`).

## 0.1.0 (2026-12-15)

- First release: AI Simulation as an assignment submission type. Students run and tune an interactive AI or machine learning simulation directly in the assignment.
- The teacher opens every submission in the Moodle grader next to the rubric and the feedback.
- Settings of the assignment: choose the simulation type, an optional scenario and optional JSON options.
- Backup and restore, the Privacy API (export and deletion), copy of a submission, remove and delete of an assignment.
- Strings in English, Serbian Latin and Serbian Cyrillic.
- Requires filter_aisim 2026111405.
