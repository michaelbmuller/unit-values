# Contributing

## Reporting incorrect conversions

Open a [bug report](https://github.com/michaelbmuller/unit-values/issues/new/choose) with the call
you made, the result, and the value you expected and where it comes from, such as NIST Special
Publication 811 or another conversion table. Include the package and PHP versions.

## Pull requests

1. Fork the repository and branch from `main`.
2. Add tests. Conversion factors should come from an authoritative source, such as NIST SP 811,
   cited in the test or the registry.
3. Run the checks:

   ```bash
   composer test
   composer analyse
   composer format
   ```

4. Add an entry under `[Unreleased]` in [CHANGELOG.md](CHANGELOG.md).

A new unit needs an entry in the registry in `Units` and a case in its type's enum in
`UnitValues\Enums`; a test checks that the two match.

Changes to the public API follow semantic versioning. Classes and methods marked `@internal` can
change freely.
