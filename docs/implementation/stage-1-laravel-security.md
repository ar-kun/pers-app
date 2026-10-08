# Stage 1: Laravel 12 security patch (#72)

## Scope and base

- Branch: `fix/stage-1-laravel-security`.
- Base main: `dcce3c24384ffa32528cab8b2a73c18607989031`, after owner merge of PR #88.
- Related issues: #72 (Laravel) and #74 (CommonMark, updated as a required dependency).
- Owner review and manual merge remain required. No Vue migration, production deployment, or issue closure is performed in this batch.

## Version and solver changes

| Package | Before | After | Reason |
| --- | --- | --- | --- |
| laravel/framework | v12.41.1 | v12.69.3 | Security patch within Laravel major 12 |
| league/commonmark | 2.8.0 | 2.10.3 | New framework requires ^2.8.1 |
| symfony/polyfill-php84 | v1.33.0 | v1.43.0 | New framework requires ^1.34 |
| symfony/polyfill-php85 | v1.33.0 | v1.43.0 | New framework requires ^1.34 |

The root Laravel constraint becomes `^12.69.0`. Composer used `--with-all-dependencies --minimal-changes`; no package was added or removed, and all other locked versions remain unchanged, including Filament and Livewire. The package's PHP requirement remains `^8.2`; local validation uses PHP 8.3.6. The dependency update initially reported a Packagist metadata/cache timeout, but the locked audit completed without that warning. Versions and advisory counts here describe the retrieved catalog snapshot.

Relevant official Laravel advisories:

- [CRLF injection in default email rule](https://github.com/laravel/framework/security/advisories/GHSA-5vg9-5847-vvmq), patched in 12.60.0. Laravel's email validation now rejects CR and LF. Symfony Mailer/Mime still have separate unresolved advisories (#82); this patch does not resolve them.
- [Temporary signed URL path confusion](https://github.com/laravel/framework/security/advisories/GHSA-crmm-hgp2-wgrp), patched in 12.61.1. Relevant to the local driver with signed file-serving URLs.
- [Debug-page tooltip XSS](https://github.com/laravel/framework/security/advisories/GHSA-jh5r-qr3c-85q8), patched in 12.69.0. Requires debug-page behavior; the production debug setting and browser hover behavior were not exercised here.

An affected lockfile is not proof of a successful exploit against this deployment.

## Reachability and regression coverage

The application uses email validation in the management user/member/company forms and `email:rfc` in first-admin bootstrap. Its local filesystem disk has `serve: true`. A search of application/routes did not find explicit application calls to `temporarySignedRoute` or `temporaryUrl`; framework/Filament behavior may still use file URLs. The tests validate that framework boundary without asserting a current public exploit.

`LaravelSecurityCompatibilityTest` adds 12 cases:

- Default email and email:rfc rules reject quoted CRLF, CR, LF, and an appended header string; an ordinary plus-address remains valid.
- The real management CreateUser Livewire form rejects the four unsafe addresses and persists no extra account.
- Signed private downloads preserve both ordinary paths and filenames containing URL delimiters, reject modified signatures, and reject expired URLs.
- A signed upload URL cannot be used to download an existing private file.

All files use an isolated testing disk. The adapter is rebuilt in Storage::fake's directory because the standard fake installs unsigned temporary-URL callbacks; using those callbacks would not test the real signer. Database tests use disposable in-memory SQLite, and HTTP stray requests are blocked. No mail is sent and no exploit JavaScript is executed.

Existing tests continue to cover bootstrap, panel authentication, contributor drafting, featured-image upload, public search/pagination, and image attribute escaping.

## Observed validation

- Composer install with package discovery and Filament asset publication: passed.
- `composer validate --strict` and `composer check-platform-reqs`: passed.
- PHP syntax and Pint on the added test: passed. A corrupt cached Pint archive initially prevented execution; fetching the same locked v1.26.0 archive again restored it. No tool-version or lockfile workaround was introduced.
- Full suite: **80 tests passed, 283 assertions**.
- Production frontend build: passed, 55 modules; the existing Google Fonts CSS import-order warning remains.
- Locked Composer audit: **52 advisory entries / 17 packages before**, **34 entries / 15 packages after**. The four Laravel entries and fourteen CommonMark entries no longer match. Counts include duplicate metadata for some underlying vulnerabilities.
- Audit remains nonzero because residual findings are unresolved. No ignore/exception was added; remaining packages are tracked in #73 and #75–#86.

GitHub Actions evidence is recorded in the PR once the run finishes. Browser rendering, debug-tooltip JavaScript, production PHP/platform, and post-deployment versions remain acceptance work.

## Deployment and next gate

After owner review and merge, use the committed lockfile in the hosting's normal production install procedure, keeping Composer scripts enabled. Rebuild frontend assets and refresh application/route/view caches according to the deployment procedure. Generated assets, vendor, runtime downloads and credentials are excluded from the commit. Record installed versions and smoke-test management/contributor authentication, form validation, mail delivery, and temporary file access on disposable staging data.

Review #72 and #74 against deployment acceptance before closing them. The next coherent dependency batch is Guzzle/PSR-7 (#73), after this PR is reviewed and merged manually. Laravel/Filament remain in place for management; the public Vue/Inertia pilot follows the backend readiness gates.
