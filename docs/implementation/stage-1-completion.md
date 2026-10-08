# Stage 1 completion: security and public visibility

## Scope and review gate

Branch `fix/stage-1-complete-hardening` starts from main
`2091d9521c7882d5afd136f0d4627eb86c277b7b`, after the owner merged PR #89.
This single PR completes the remaining implementation of stage 1, with separate
commits for dependencies, account lifecycle, content/uploads, public visibility,
and this report. Earlier stage-1 bootstrap, Livewire, Filament and Laravel patches
are preserved. No Vue migration, production deployment, automatic merge, or issue
closure is performed. The owner reviews and merges manually.

| Issues | Implemented behavior |
| --- | --- |
| #36 | Sanitize rich HTML on Written/PostTranslation writes and public reads, including legacy rows |
| #37 | Server-side role assignment, protected privileged targets, impersonation restrictions, final-root guard |
| #39 | UUID filenames with server-detected MIME extensions for featured images and editor attachments |
| #43 | User soft deletion, blocked sessions/login, restoration and retained editorial attribution |
| #42 | Shared visibility scope for public detail, lists, related and random articles |
| #68 | Treat postTranslation as a single model, including Written archive rendering |
| #73, #75–#86 | Patch all remaining Composer advisory packages from the previous audit |
| #90–#93 | Patch newly observed npm HTTP, build, CSS/source-map and command-runner advisory groups |

## HTML and upload boundary

`ArticleHtml` uses Symfony's HTML sanitizer, permits semantic rich text, safe
tables/images/links and relative media links, and rejects scripts, event handlers,
unsafe URL schemes, SVG, iframes and arbitrary inline styles. Links receive
`rel="noopener noreferrer"`. Inline styling/colors/alignment may be removed;
verify representative existing articles during acceptance.

Written and PostTranslation content setters sanitize new writes. The public
article template renders `safe_content`, sanitizing old content too, even if a
record bypassed model setters. This change does not bulk-rewrite existing data.
The create Written → approve → public article path is covered by a real Livewire
form test.

All three featured-image forms and their RichEditors allow only JPEG, PNG, GIF
and WebP, with a 5 MiB limit. Filename generation uses a UUID and a MIME-derived
extension rather than the original client filename. Tests cover executable input
rejection, misleading original extensions, duplicate original names, editor
configuration, and actual form uploads. SVG is intentionally excluded.

This implements the application boundary. It does not prove that the hosting
blocks execution of files inside upload directories. Existing disk/URL consistency
work remains stage 3 (#45).

## Accounts, roles and retention

Only active super administrators can attach/detach user roles or mutate role
definitions. These operations are authorized inside the service transaction as
well as on the Filament actions; an ordinary admin with injected permissions
cannot promote themselves. Roles are restricted to the web guard. The reserved
super_admin role cannot be renamed, moved to another guard or deleted.

User update/delete policies consider both actor and target. Ordinary admins
cannot modify or impersonate a root account. Root impersonation is disabled;
self-impersonation and self-deletion are rejected. Bulk deletion evaluates
authorization for each record. Shield's super-admin Gate intercept runs after
policies, so an explicit policy denial remains binding for root accounts.

User deletion now uses the existing deleted_at column. Hard deletion is disabled
until a separate retention/anonymization contract is defined. Soft-deleted users
cannot authenticate, keep a cached session, or access panels. Active roots can
restore them; their email remains reserved. Written.user and Post.creator include
trashed users to preserve attribution. Bootstrap does not recreate a trashed
account with the same email. Restoration restores access under the retained roles;
review those roles before restoring an account.

Role removal and user deletion share a transaction and lock on the super_admin
role row. The remaining-root check uses a locking current read to avoid a stale
MySQL repeatable-read snapshot. Functional behavior is tested with SQLite;
concurrent MySQL execution has not been exercised. Changes outside these guarded
application paths (manual SQL/role manipulation) remain outside this guarantee.

## Public article contract

Public detail, news/Written archives, related and random selections use
`Post::publiclyVisible()`: Published status, a non-null publication DATE on or
before today in the application's timezone, no soft deletion, and a nonempty
active-locale translation. Future posts, drafts and missing/deleted translations
are excluded; direct access returns 404. Detail eligibility is rechecked during
Livewire hydration, with the public state locked against client replacement.

Search OR conditions remain inside the active-locale relation. News title sorting
uses a locale-scoped translation subquery instead of a join that could hydrate the
wrong translation. Written archive reads the hasOne translation directly.
There is no new cross-language fallback: that remains stage 3 (#61). The home page
does not yet have a CMS-backed latest-post query (#57); that feature remains stage 4.

## Dependency changes

Composer updates remain on existing major lines. No package was added/removed
from the installed dependency set. HtmlSanitizer is now explicitly required
because application code uses it directly; PHPUnit's root floor becomes ^11.5.57.

| Package | Before | Locked after |
| --- | --- | --- |
| guzzlehttp/guzzle | 7.10.0 | 7.15.5 |
| guzzlehttp/promises | 2.3.0 | 2.5.3 |
| guzzlehttp/psr7 | 2.8.0 | 2.13.1 |
| league/flysystem | 3.30.2 | 3.36.0 |
| nikic/php-parser | 5.6.2 | 5.9.0 |
| psy/psysh | 0.12.15 | 0.12.24 |
| symfony/html-sanitizer, http-foundation, http-kernel, routing, yaml | 7.4.0 | 7.4.20 |
| symfony/mailer, mime, process | 7.4.0 | 7.4.19 |
| symfony/polyfill-intl-idn | 1.33.0 | 1.43.0 |
| ueberdosis/tiptap-php | 2.0.0 | 2.2.0 |
| myclabs/deep-copy | 1.13.4 | 1.14.0 |
| phpunit/php-code-coverage | 11.0.11 | 11.0.12 |
| phpunit/php-file-iterator | 5.1.0 | 5.1.1 |
| phpunit/phpunit | 11.5.46 | 11.5.57 |
| sebastian/comparator | 6.3.2 | 6.3.3 |

The npm audit initially matched 11 packages (2 critical, 8 high, 1 moderate).
`npm audit fix` was used without --force; direct dependencies remain on their
existing major lines. Axios is locked at 1.20.0, Vite at 7.3.7, concurrently at
9.2.5, Rollup at 4.64.2, PostCSS at 8.5.29, nanoid at 3.3.20, source-map-js at
1.2.2, shell-quote at 1.12.0, form-data at 4.0.6 and follow-redirects at 1.16.1.
Picomatch is patched at both 4.0.7 and the nested 2.3.2 line. Required transitive
updates include esbuild 0.28.2. The committed lockfile is the version authority.

CI now validates Composer metadata/platform, runs locked Composer audit, and
runs npm audit including development dependencies after npm ci. No advisory
ignores or severity exceptions were added.

## Observed verification

- Composer install, strict validation and platform requirements: passed on PHP 8.3.6.
- Locked Composer audit: 34 entries / 15 packages before; 0 after, 0 abandoned.
  The local run warned about a Packagist metadata timeout/cache fallback. These
  counts describe the retrieved snapshot, not a guarantee of future advisories.
- npm ci, npm audit and production build: passed on Node 24.19; 0 npm advisories.
  CI uses Node 22. The pre-existing Google Fonts CSS import-order warning remains.
- Full PHPUnit suite: **110 tests passed, 509 assertions**, with disposable SQLite.
- Pint on changed PHP sources/tests: passed.
- Browser Use could not reach http://127.0.0.1:8080/home (ERR_CONNECTION_REFUSED).
  The execution surfaces use separate network namespaces; that result does not
  verify application rendering. Local Playwright's Chromium binary is unavailable.
  No successful visual/browser acceptance is claimed.

GitHub Actions results are linked in the PR after it runs. Generated assets,
vendor/node_modules, runtime downloads, credentials and disposable databases
are excluded from the commits.

## Deployment acceptance and next stage

After owner review and manual merge, follow the hosting's normal locked install
procedure with Composer scripts enabled (including Filament asset publication),
build frontend assets and refresh application caches. There is no schema migration
in this PR. Do not run destructive database reset commands on existing data.

On disposable staging data, verify:

1. Admin/root restrictions, role assignment, deleted sessions and user restore.
2. Competing MySQL attempts to delete/demote the final roots: at least one root remains.
3. Legacy rich articles and upload rendering; malicious content remains inert.
4. Public drafts/future/locale-missing/deleted articles never appear in lists/detail.
5. Nginx/Apache denies execution in every actual upload path, including attachments;
   verify the deployed aliases, symlinks, PHP handler and storage disk mapping.
6. Installed dependency versions, mail delivery and browser console/interaction smoke tests.

Close individual issues only after their acceptance evidence is recorded. The
remaining gate is owner review plus deployment/visual acceptance. Stage 2 begins
after this PR is merged: ownership/reviewer rules, registration/access contract,
date validation and transitions. Laravel/Filament stay in the management workspace;
the public Vue/Inertia pilot follows the later backend-readiness gates.
