# Stage 1: Filament security patch (#71)

## Scope and base

- Branch: `fix/stage-1-filament-security`.
- Base: main `50003018b1f9f02999b34f1d39c98cf365ed6bda`, after the owner merged PR #87.
- Related issue: #71. The owner reviews and merges this PR manually.
- Laravel/Filament remain the management and contributor workspace. This batch does not start the public Vue migration.

## Dependency changes

The ten installed Filament packages move together from **v4.3.0 to v4.15.1**: actions, filament, forms, infolists, notifications, query-builder, schemas, support, tables, and widgets. The required transitive package `anourvalar/eloquent-serialize` moves from **1.3.5 to 1.3.12**. No packages are added or removed. All other locked versions, including Laravel and Livewire, remain unchanged.

The root constraint becomes `filament/filament: ^4.13.3`. This retains major 4 while excluding the older release line containing the reported issues. It uses the explicitly documented patched floor for the MFA management advisory, rather than relying on the advisory's slightly different affected-version boundary.

Relevant upstream advisories:

- [MFA management actions lack password reauthentication](https://github.com/filamentphp/filament/security/advisories/GHSA-7m6h-rg42-m449): the patched-version field specifies >=4.13.3.
- [ImageColumn/ImageEntry attribute injection](https://github.com/filamentphp/filament/security/advisories/GHSA-3fc8-8hp6-6jr4): the updated rendering escapes image source attributes.

These are dependency findings. Installing an affected dependency is not evidence that every advisory is exploitable through this application's existing configuration.

## Regression coverage

`FilamentImageSecurityTest` exercises ImageColumn and ImageEntry rendering with two harmless malicious strings and a normal HTTPS image URL. The components use a real management Livewire page and a Member record fixture. The image column is instantiated explicitly; this does not claim the current Members table exposes a photo column.

The generated HTML is parsed with DOMDocument. Assertions require no script element, no injected onerror attribute, exactly one image element, and preservation of the intended source value after HTML decoding. This covers the server-side attribute-escaping contract without requiring or executing JavaScript. The fixture does not fetch or upload a malicious image.

Existing tests continue to cover management login, contributor article creation, featured-image upload, public pagination/search, permissions and first-admin bootstrap.

## Validation observed

- PHP 8.3.6; Composer 2.8.12; Node 24.19.0 locally.
- `composer install --no-interaction --prefer-dist --no-progress`: passed, including package discovery and Filament asset publication.
- `composer validate --strict`: passed.
- `composer check-platform-reqs`: passed.
- Pint for the added test file: passed.
- Full suite: **68 tests passed, 239 assertions**.
- `npm run build`: passed, 55 modules. The existing Google Fonts CSS import-order warning remains.
- Composer advisory snapshot: **64 entries / 21 affected packages before**, **52 entries / 17 affected packages after**. The 12 Filament entries are absent from the post-update report. Entry counts can include multiple reports for the same underlying vulnerability.
- `composer audit` remains nonzero because the 52 residual entries are unresolved. The standalone audit also emitted a Packagist timeout/cache warning; these counts describe the retrieved snapshot, not a guarantee of a fully refreshed advisory catalog.

The remaining dependency work is tracked separately in #72–#86. Laravel (#72) is the next coherent security batch after owner review/merge. No audit exceptions or ignores were added.

## Deployment and acceptance

After owner review and merge, install dependencies from the committed lockfile using the deployment's normal production options. Keep Composer scripts enabled so package discovery and `filament:upgrade` publish the matching assets, and rebuild the frontend assets using the project's deployment pipeline. Generated assets and vendor files are not committed here. Apply the hosting cache-refresh procedure, then smoke-test both management and contributor panels.

Browser visual/JavaScript verification remains pending: the available remote browser previously could not reach the workspace's local server. The DOM regression tests and HTTP/Livewire tests do not establish browser behavior. MFA enable/disable and recovery actions need acceptance testing in a disposable staging account if the deployment enables MFA; this batch does not claim those actions were exercised or enable MFA itself.

Do not close #71 solely on this preparation report. Record CI and deployment acceptance evidence, then let the owner decide issue closure and merge. Never enable auto-merge.
