# Stage 2A: Written ownership and reviewer queue

## Scope and base

Branch `fix/stage-2a-written-access-review-queue` starts from main
`b847f3b98d6f7b4341c1f162fd7018bdec9ede51`, after the owner merged PR #94.
This batch implements #41 before opening the reviewer queue in #40. Existing
stage-1 sanitization, upload rules, user retention and public visibility are
preserved. Stage 2B (#44/#54) and 2C (#46/#47) remain separate batches.

Owner review and manual merge are required. Issues remain open for acceptance;
no production deployment or Vue migration is performed.

## Access contract

Written capabilities now require an active account and verified email. Review
is a capability (`review_writtens`), not a new hard-coded role. Holding that
capability grants queue/list/view access to live Pending records without
implicitly granting create, edit, delete or publish rights.

| Actor | Read | Edit/delete/submit | Review | Restore |
| --- | --- | --- | --- | --- |
| Contributor with Written permissions | Own live works, all states | Own Draft/Revision Needed, with the respective permission | Requires review capability and Pending state | Denied |
| Reviewer | Own works if permitted, and others' live Pending works | Ownership/state rules still apply | Live Pending only | Denied |
| Super admin | All live works; trashed works only through authorized restore access | Ownership/state rules still apply, including for root | Pending only | Requires restore permission |
| Unverified/deleted/guest | Denied | Denied | Denied | Denied |

Root's broader read access is explicit. Shield's existing after-policy Gate
intercept cannot override a false policy result: root also cannot edit/delete a
locked work or another author's work. Hard-delete/replicate/reorder actions are
disabled in the policy and hard-delete controls are removed from this resource.
This is an application authorization boundary; it does not restrict intentional
database/console operations outside the resource and service.

## Consistent query and mutation boundaries

`Written::accessibleTo()` scopes the resource's base query. Filament list,
global search and route binding therefore use the same record set. Contributors
cannot discover other authors' records through search, view URLs or edit URLs.
Non-root queries have an explicit deleted_at constraint, so removing the global
soft-delete scope through a forged filter cannot reveal trashed records.

The default reviewer tab is Pending submissions. My Writings is available by
permission, and All Writings is root-only. The previous tab restricted to
root-authored submissions is replaced by this explicit root listing, with
Indonesian/English labels. Tabs narrow the base query; forging a root-only tab
does not broaden a reviewer's record set. Ordinary admins now see the queue under
their existing review_writtens permission.

`WrittenActions` reloads the actor and locks/reloads Written inside a transaction
before authorizing every update, delete, restore, submit and review callback.
Cached models/previous page state are not trusted for mutation authorization.
The edit allowlist excludes owner, status, publication date, reviewer note and
audit fields. Single and bulk delete/restore use this same boundary; bulk actions
authorize each selected record and retain/report unauthorized records.

Approve/reject/submit action authorization uses the policy, replacing the
overwritten visibility callbacks. Review accepts only Pending; submit accepts
only an editable owner's work. Decisions redirect to the list because the
reviewer may no longer have access once a record leaves Pending. Rejection input
accepts only rejected/revision_needed. Existing approval HTML and image
sanitization remain unchanged.

The guard also rejects stale duplicate review decisions before executing their
callback. This does **not** declare all of #47 complete: full transition services,
replay semantics, publish/archive synchronization and review history are stage 2C.
No one-to-one Written→Post constraint or schema migration is introduced.

## Observed validation

- Merged-main baseline: **110 tests, 509 assertions** passed.
- New `WrittenAccessReviewQueueTest`: **23 cases, 172 assertions** passed.
- Final full suite: **133 tests, 681 assertions** passed on PHP 8.3.6 using
  disposable in-memory SQLite, with stray outbound HTTP blocked.
- Pint on all 11 changed PHP sources/tests/translations: passed.
- Production frontend build: passed, 60 modules. Existing Google Fonts CSS
  import-order warning remains. Dependency manifests and lockfiles are unchanged.

Tests exercise real HTTP edit/view URLs, Livewire forms/queue/actions, scoped
global search, owner status matrix, capability-only reviewers, forged tab/filter
and action calls, mixed bulk deletion, root restore, verified/deleted actors,
safe form mutation, stale ownership/state, and revoked review capability.
Both approval and revision of another contributor's Pending work are covered.

GitHub Actions evidence is recorded in the PR once complete. SQLite verifies
functional authorization/transactions, not MySQL lock concurrency. Browser
visual/JS and deployed mail/notification acceptance have not been performed in
this batch; existing loopback isolation still prevents a Browser Use check from
reaching the local server. No successful browser check is claimed.

## Acceptance and next gate

After review, merge manually and smoke-test the management workspace with
disposable staging accounts: contributor, reviewer-only, admin and root. Verify
the default Pending queue, owned drafts/revisions, blocked direct edit URLs and
stale forms, mixed bulk deletion, root restore, and approve/revision notifications.
Record MySQL simultaneous edit/submit/review evidence during the stage-2 workflow
acceptance. Do not reset an existing database.

Next is stage 2B: registration assigns contributor rights, panel access is
explicit, and UserForm handles optional password edits, email uniqueness and
authorized verification correctly. Then stage 2C completes create/publication
dates and atomic, traceable editorial transitions. Frontend migration remains
behind the stage 1–3 backend readiness gate.
