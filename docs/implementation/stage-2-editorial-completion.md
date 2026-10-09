# Stage 2 completion — integrated 2B and 2C

The owner requested a new branch from `dev`, merging unmerged 2B into that work
branch and finishing the remaining stage 2 work in several commits. Branch:
`fix/stage-2-editorial-completion`, starting from
`dev@3d5f699f1f352aac6c61583902e8a7e92e77d633`. A merge commit includes unchanged
2B commit `ee88c03f35ad50294f3a75bf2360967f34cca30a` (PR #97). No PR was merged into
dev or main. This branch's PR to dev is the combined review target.

Scope: incorporated #44/#54 (2B), completed #46/#47 (2C), and functional stage 2
integration. The full original audit stays outside the repository. This document
records implementation contracts, checks and deployment acceptance.

## Decisions for review

- One Post per Written, including a soft-deleted Post. Existing `posts()` callers
  remain compatible; approval uses a locked Written row and the database has a
  nullable unique `posts.written_id` index. Multiple standalone posts with null
  written_id remain valid. A deleted publication is not silently recreated.
- Archived is terminal in this workflow. There is no implicit republish or
  unarchive; adding that capability requires a separate explicit workflow.
- Publication precision stays at a calendar day, matching the existing DATE
  schema and public visibility contract. No time-of-day scheduling is introduced.
- Management/contributor UI remains Filament. Vue/Inertia remains the planned
  public frontend and is not introduced by this branch.

These choices replace the undecided stage-0 proposals for this implementation;
they remain visible for owner review before merge. Existing ambiguous duplicate
publications must be reconciled explicitly, never automatically deleted.

## State transitions and authorization

| Operation | Allowed current state | Result / actor |
|---|---|---|
| Create standalone Post | New record | Pending, no date/link; verified Create:Post actor |
| Submit Written | Owned Draft / Revision Needed, no existing Post | Pending; eligible owner with update permission |
| Approve Written | Pending, no Post even in trash | Both Approved; verified review_writtens actor |
| Reject / request revision | Pending, no Post | Rejected / Revision Needed; reason required, reviewer capability |
| Publish standalone | Pending / Approved, Indonesian translation complete | Published with current application date; publish_posts |
| Publish linked Post | Both Post and Written Approved | Both Published with identical date; publish_posts |
| Archive | Published, linked Written also Published | Both Archived, dates retained; archive_posts |
| Repair missing legacy date | Published without date, linked Written Approved / Published | Both Published with verified supplied day and reason; publish_posts |

Publish/archive calls repeated in their already-completed, consistent state are
side-effect-free: no date reset, extra history or duplicate notification. A stale
approve/reject or an invalid/mismatched transition is denied after reloading the
current actor and records. Revoked, unverified and deleted actors cannot mutate
workflow state. Resource action authorization does not rely on button visibility.

`EditorialWorkflow` centralizes create/update, submit/review and publish/archive.
It uses transactions with deadlock retries, Written-before-Post lock ordering,
current-state preconditions, and the database publication uniqueness constraint.
Post creation ignores caller-supplied status, date, Written link and audit IDs;
Post editing accepts only ordinary content metadata. A Written already linked to a
publication is not editable/deletable/resubmittable as Draft/Revision, even if
legacy status data is inconsistent. Create/edit page transactions
also include translation relationships. Linked publications cannot be independently
soft-deleted, restored, force-deleted or replicated through policies/actions;
archive is the explicit synchronized operation. Bulk actions authorize each record.

New standalone posts always start Pending, including posts created by publishers.
Publish is a separate confirmed action, preventing the old Published-with-null-date
create path. Post's model saving guard also rejects Published without a date. Demo
factory data follows the same date invariant. Deliberately invalid legacy fixtures
use raw SQL to test public exclusion, rather than normal application writes.

## History, notifications and UI

`editorial_transitions` stores actor ID/name snapshot, Written/Post IDs, operation,
previous/resulting status, previous Written status, resulting publication date,
reason/note and time. IDs are historical snapshots and survive record retention.
History is append-only through the model and has no management mutation resource.
This is application-level protection, not an immutable external audit log; direct
SQL administrators remain outside that boundary.

Written/Post detail pages display the history. Review notes and history notes are
escaped text; arbitrary note HTML does not execute. Current Written note is cleared
when resubmitted, while previous decisions remain in history. Approval may include
an optional review note and an English translation; duplicate source-language
payloads are rejected server-side. Rejection/revision requires a reason.

Approval, rejection/revision and linked publication notify the active contributor
only after the outermost transaction commits. Failed/rolled-back transitions send
no notification. Notification delivery exceptions are reported after commit and do
not falsely report a successful database transition as rolled back. Durable outbox
retry/delivery guarantees are not introduced here. Immediate actor feedback occurs
after the transition returns.

Publish/archive and legacy repair actions are shared between the Post list and
detail. Repair asks for the actual non-future publication day and a reason; it
records the previous Written status if a partial legacy publication is synchronized.
After repair, the repair action is hidden. Existing inconsistencies outside that
specific repair contract are reported for explicit reconciliation, not guessed.

## Migration and existing-data preflight

Use a staging copy with backups before applying the new schema. No production
records or existing local database were migrated during implementation.

```sh
php artisan editorial:check --json
php artisan migrate --force
```

`editorial:check` is read-only and can run before the history migration. It reports
all duplicate written_id groups including trashed Posts, active Published records
without dates, and active linked status/date/deletion mismatches. Exit code is 1
when findings exist, 0 when clean. It prints IDs/counts, not private content.

Duplicate groups must be reconciled before migration. The migration checks them
before changing schema and throws without modifying records if duplicates exist;
it never picks a winner or deletes a publication. Keep publishing paused between
preflight/reconciliation and applying the unique index. Missing-date findings can
be repaired with the authorized action after deploying/migrating; a linked Archived
or rejected Written is not silently brought back to Published.

Rolling back this migration drops the new history table, so retain/export that
history before rollback. Up migration preserves all existing content. Down/up has
an explicit MySQL foreign-key index safeguard and an integration roundtrip test.

## Validation and CI

- Incorporated 2B baseline: **152 tests / 811 assertions**, passed.
- Final local full SQLite suite: **184 tests / 970 assertions**, passed.
- 2C adds 25 workflow cases and 7 integration cases. Coverage includes real
  registration→signed verification→owned Draft→submit→approve→publish→archive,
  reviewer-only denial, linked state/date synchronization, archive public 404,
  duplicate prevention including trash, invalid transition/revoked capability,
  single-record and mixed-bulk action guards, escaped review notes, missing-date
  repair, model date invariant, and read-only preflight/duplicate migration refusal.
- Failure injection exercises approval after Post/translation creation, publish
  between Post and Written saves, archive between paired saves, and an outer
  transaction rollback. All records/history roll back and no notification leaks.
- Four additional opt-in MySQL tests exercise two-process concurrent approvals
  using a held-row-lock barrier; concurrent publish/archive; direct duplicate
  insert rejection; and migration down/up with the foreign-key index intact.
  The tests require an explicit opt-in and a named disposable pers_editorial_ci
  database. They never target the .env development/production database.
- Local runtime is PHP 8.3.6 / Node 24. GitHub Actions uses PHP 8.3 / Node 22 and
  a disposable MySQL 8.4 service; the normal full suite still uses SQLite.

The CI commit carries forward the dev/main triggers and AGENTS rules proposed in
PR #96, then adds the MySQL step and JUnit artifact. The combined PR therefore does
not depend on separately merging #96 or #97. Those PRs are not closed/merged by the
assistant; their changes are incorporated into this review target. A standalone
MySQL run is skipped locally because this runtime lacks pdo_mysql/server. Exact-head
CI outcome and job links are recorded in the PR after the workflow completes.

Composer/npm/build/style check results are recorded in the PR. Dependency
manifests/lockfiles, generated assets and frontend source are unchanged. The existing
Google Fonts CSS import-order build warning is outside this stage.

## Acceptance boundary and next stage

Functional stage 2 implementation is complete in this branch; owner acceptance and
deployment checks remain required. Review the combined PR and exact-head CI, run the
read-only production/staging preflight, verify real mailbox delivery and the editor
on disposable staging accounts, then merge manually into dev. No auto-merge is set.
Real SMTP, production records, shared-hosting configuration and browser visual/JS
acceptance are not claimed by HTTP/Livewire/CI tests.

After acceptance, continue stage 3 data/translation/query readiness. Public Vue
frontend migration remains behind the planned backend and visual/hosting gates.
Issues #44/#54/#46/#47 remain open until owner acceptance is recorded.
