# Changelog

All notable changes to this package are documented here. The format follows
[Keep a Changelog](https://keepachangelog.com/en/1.1.0/), and versions follow
[Semantic Versioning](https://semver.org/).

## [Unreleased]

## [0.1.2] - 2026-12-17

### Changed

- The package description and documentation no longer tie the package to one steam-properties
  library; the units suit any engineering calculation. The units and their conversions are
  unchanged.

## [0.1.1] - 2026-12-16

### Changed

- CI uses `shivammathur/setup-php` 2.40.0. The library itself is unchanged.

## [0.1.0] - 2026-12-16

First release.

### Added

- `UnitValue`, a value with its unit and unit type, converted to and from the standard metric
  units of IAPWS-IF97 (MPa, K, m³/kg, kg/m³, kJ/kg, kJ/(kg·K), m/s, and fraction).
- Units of pressure, temperature, specific volume, density, specific energy, specific entropy,
  specific heat capacity, speed, and fraction, each with an enum in `UnitValues\Enums`.
- Unit symbols matched case-sensitively, as SI symbols are, ignoring spaces, parentheses, and
  separators.
- `UnitSystem`, with standard, metric, and US customary presets and custom systems.
- JSON serialization, and `UnitValue::fromArray()`, which validates untrusted input.
- `UnknownUnitException`, `AmbiguousUnitException`, `UnitTypeMismatchException`, and
  `InvalidValueException`, all extending `UnitException`.

[Unreleased]: https://github.com/michaelbmuller/unit-values/compare/v0.1.2...HEAD
[0.1.2]: https://github.com/michaelbmuller/unit-values/compare/v0.1.1...v0.1.2
[0.1.1]: https://github.com/michaelbmuller/unit-values/compare/v0.1.0...v0.1.1
[0.1.0]: https://github.com/michaelbmuller/unit-values/releases/tag/v0.1.0
