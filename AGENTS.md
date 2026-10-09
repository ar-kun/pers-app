# pers-app implementation workflow

These rules apply to all stages of the audit remediation and public frontend
migration, until the final release is accepted.

- Work on a new, stage-specific branch. After the preceding PR is merged by the
  owner into `dev`, refresh `dev` and create the next branch from that updated base.
- Target all stage/batch pull requests at `dev`. Never target `main` unless the
  owner explicitly requests a release or changes this workflow.
- Open a separate pull request for each completed stage or coherent batch.
- Request review from the repository owner, GitHub login `ar-kun`.
- Never merge a PR, enable auto-merge, or push implementation changes directly to `dev` or `main`.
  The owner reviews and performs every merge manually.
- GitHub forbids requesting the PR author's own review. If the authenticated
  connection creates a PR as `ar-kun`, report that restriction accurately; do
  not substitute another reviewer or claim an assignee is a requested reviewer.
- Do not close a remediation issue merely because the preparation stage is
  finished. Record the acceptance evidence when its fix is actually verified.
- Keep changes limited to the current stage. Stage 0 establishes a baseline and
  proposed contracts; it does not implement Vue or claim existing audit bugs
  have been fixed.
- Preserve Laravel/Filament for the management and contributor workspace. The
  planned Vue/Inertia migration concerns the public website.
- Run relevant tests and builds with disposable data. Never run `migrate:fresh`
  against an existing development, staging, or production database.
- Keep credentials, production records, generated assets, runtime downloads,
  `.env`, and `vendor`/`node_modules` out of commits.
- Distinguish observed behavior, the desired contract, and unverified hosting
  or integration requirements in every stage report and PR.

Start with `docs/implementation/stage-0.md` for the baseline, route inventory,
target contracts, and gates for the next stage.
