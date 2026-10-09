# Stage 2B — onboarding and account administration

Scope: #44 (registration role/panel access) and #54 (UserForm). Work starts
from merged stage 2A on `dev@3d5f699f1f352aac6c61583902e8a7e92e77d633`.
The work branch is `fix/stage-2b-onboarding-user-form`; the PR targets `dev`.
Owner review and manual merge remain required. This is an implementation report,
not the original full audit report.

## Registration and panel contract

Registration creates the account and assigns the existing `user` role for the
`web` guard in one transaction. Only name/email/password reach account creation;
roles and verification timestamps in registration input cannot grant privileges.
The role must have exactly the five seeded Written permissions: ViewAny, View,
Create, Update and Delete. Missing, incomplete or privileged role configurations
fail with a friendly field error and create no orphan account. Registration does
not create roles or rewrite administrator-managed permissions. Deployments must
provision the intended role before enabling public registration. Duplicate-email
retries retain one account and one role assignment; deleted emails remain reserved.
Existing accounts without roles are not silently promoted by a backfill.

`manage` is the shared contributor/editorial/administrator workspace. Active
`user`, `admin` and `super_admin` members can enter its auth flow. Explicit
`review_writtens` holders are also admitted, preserving stage 2A's capability-only
reviewer contract. Resource policies continue to control what each member can do.
Roleless accounts without that capability and unknown panel IDs are denied.
The `persUser` website keeps its existing guest-readable routes; active signed-in
accounts can access that panel without acquiring management permissions. Deleted
accounts cannot access either panel.

Unverified members can reach the email-verification prompt. Existing Filament
verification middleware still blocks the workspace, and WrittenPolicy blocks
writing until verification. The normal signed verification link is retained.
Administratively created accounts receive no implicit role: root must use the
existing authorized role manager before those accounts can use `manage`.

## User form and mutation boundary

Name/email have a 255-character limit. Email keeps the existing unique validation
that ignores the current account while reserving other active/deleted accounts.
Password is required only on create, never hydrated with its stored hash, and
excluded from update when blank. New passwords use Laravel's default password
rule and the existing model `hashed` cast; no second hashing step is added.

Verification time is displayed read-only and is not dehydrated. It remains outside
User's mass-assignment allowlist. `EditUser` updates through `UserAccountActions`,
which reloads the actor/target and authorizes inside the administrator lock and
transaction. Its allowlist excludes role, verification and audit fields. Changing
an email clears prior verification; unchanged emails preserve it.

A separate confirmed Verify email action verifies the saved address. Its dialog
instructs the administrator to save email changes first. The actor must be active,
verified, an admin/root, and allowed to update that target. An admin cannot verify
a root account, an unverified administrator cannot self-bypass verification, and
deleted/revoked actors or targets are denied. A stale target whose email changed
is rejected rather than verifying an unseen new address. Already-verified targets
are an idempotent no-op. Successful verification persists the timestamp and normal
Userstamps attribution, then emits a structured actor/user/time log and Laravel's
Verified event after transaction commit. No email/password is written to that log.
This is an authorized administrative assertion, distinct from the user's signed
mail link. Production log retention is an operational requirement, not a newly
implemented immutable audit-history store.

## Observed validation

- Restored merged-dev baseline: **133 tests, 681 assertions**, passed.
- New account/onboarding regression coverage: **19 tests**, adding **130 assertions**.
- Final full suite: **152 tests, 811 assertions**, passed on PHP 8.3.6 with
  disposable in-memory SQLite and stray outbound HTTP blocked.
- Pint on all nine changed PHP sources/tests/translations: passed.
- Composer strict validation, platform requirements and locked audit: passed;
  no security advisories found.
- `npm ci`, `npm audit` and production build: passed; zero npm vulnerabilities,
  60 transformed modules. The existing Google Fonts CSS import-order warning
  remains. Runtime Node is 24; the existing CI configuration uses Node 22.
- No dependency, migration, generated asset or frontend application change.

Tests exercise real Livewire registration, signed verification HTTP routes
(including a tampered link), creation of the first owned Draft after verification,
forged registration privileges, role configuration failures and duplicate retries;
panel HTTP access and capability-only reviewers; create/edit forms, duplicate and
deleted emails, length/password validation, blank password and single hash behavior;
root/admin verification actions, forbidden verification, email reset, stale roles,
promoted/deleted targets and stale verification addresses.

GitHub Actions evidence belongs in the PR once available. PR #96 introduces `dev`
CI triggers and is still awaiting the owner's merge when this report is prepared.
The current branch does not duplicate that workflow change. Local checks above
are not a claim that this head has passed GitHub Actions.

SQLite tests do not establish MySQL lock concurrency. Notification delivery is
faked: real SMTP delivery, deployment configuration and rendered browser/JS visual
acceptance remain unverified. No browser success is claimed.

## Owner acceptance and next stage

Merge the workflow setup (#96) into dev first, verify CI for the work PR, then
review and merge this implementation manually. With disposable staging accounts,
register a contributor, receive/verify the real email, create a Draft, confirm
roleless/deleted denial, edit a name with blank password, change an email and
confirm verification resets, then verify that saved email as an authorized admin.
Check the resulting persisted fields and production verification log. Do not reset
an existing database. Keep issues open until owner acceptance is recorded.

Next is stage 2C (#46/#47): create/publication dates and atomic, traceable editorial
transitions/publication synchronization. The public Vue/Inertia frontend remains
behind the planned backend readiness gates; this stage preserves Filament.
