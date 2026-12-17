# Changelog

All notable changes to `customfield_conditional` will be documented in this file.

## [1.0.0] - 2026-12-17

### Added
- Initial stable release for Moodle 5.2 and 5.3.
- Multi-root, unlimited-depth conditional tree schema with 11 node types (`select`, `radio`, `yesno`, `multiselect`, `text`, `textarea`, `number`, `date`, `time`, `datetime`, `url`).
- Interactive visual tree builder with Live Preview, JSON Import/Export, Fullscreen modal toggle, and Starter Presets.
- Active-branch validation (conditional `required`, numeric bounds, URL, date/time checks) and automatic inactive-branch pruning on save.
- Three course display modes: `breadcrumb`, `badges`, and `list`, plus per-node `hideindisplay`.
- Moodle Report Builder column & text filter compatibility, Backup & Restore support, Privacy API provider, and Moodle Mobile App (`CoreCourseOptionsDelegate`) support.
- Full localization in 15 languages (`en`, `ar`, `es`, `fr`, `de`, `pt_br`, `it`, `nl`, `tr`, `zh_cn`, `pl`, `ja`, `ko`, `id`, `ru`) and RTL-safe CSS.
- PHPUnit and Behat test suites.
