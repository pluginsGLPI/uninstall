# Change Log

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](http://keepachangelog.com/)
and this project adheres to [Semantic Versioning](http://semver.org/).

## [Unreleased]

### Fixed

- Fix the double-escaped "Keep previous location" label in the location dropdown

### Added

- Add options to the uninstall models to delete the processes and the database instances of the item

## [2.11.1] - 2026-12-08

### Fixed

- Speed up the Lifecycle tab of the user preferences and the location lookup when applying a model, and remove the SQL queries the plugin ran on every page to check its own activation

### Added

- Add links to apply the uninstall models from the item form footer (when the status dropdown is not replaced)
- Add Transifex translations link to README

### Changed

- Make the plugin compatible with the Content Security Policy

## [2.11.0] - 2026-10-06

### Added

- GLPI 12 compatibility

### Fixed

- CI: fix Psalm cache directory, drop the stray `glpi-project/tools` composer dependency, declare a unique composer autoloader suffix

## [2.10.6] - 2026-09-18

### Fixed

- Display asset names correctly in the replacement form

## [2.10.5] - 2026-08-31

### Fixed

- Fix uninstall/replace actions processing items without checking item type or user rights on the item
- Fix group assignment when applying uninstall templates on assignable items

## [2.10.4] - 2026-08-04

### Fixed

- Fix SQL errors when uninstalling or replacing peripheral assets
- Fix locales encoding
- Fixed the display of “Item's Lifecycle” in the breadcrumb trail

## [2.10.3] - 2025-11-25

### Fixed

- Fix config redirection link
- Fix plugin name display in marketplace
- Fix impossible to update Location preferences because table glpi_plugin_uninstall_profiles is dropped.

## [2.10.2] - 2025-11-05

### Fixed

- Fix "Apply uninstall profile" was not saved when updating configuration

## [2.10.1] - 2025-10-24

### Fixed

- Fix get associated items (move `glpi_computers_items` to `glpi_assets_assets_peripheralassets`)

## [2.10.0] - 2025-09-30

### Added

- GLPI 11 compatibility

### Improvement

- Redesign of the configuration page

### Fixed

- Fix SQL error when copying documents already linked to the target asset.

## [2.9.4] - 2025-07-10

### Fixed

- Improved access control checks when updating user preferences
- Fix SQL error during replace tickets

## [2.9.3] - 2025-04-01

### Fixed

- The uninstallation model does not remove the group

## [2.9.2] - 2024-06-10

### Fixed

- Fix check group entity
- Fix error with infocom during replacement
