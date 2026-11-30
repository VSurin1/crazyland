---
name: check-backend
description: Check Laravel changes in Crazy Land against AGENTS.md, including code review, API route registration, Pint, and PHPUnit in Docker Compose.
---

# Laravel Checks

1. Consult the root `AGENTS.md`. If a domain or path is specified, start there. Otherwise, review modified and new files along with related calls. Where the changes affect them, check authorization, the validated data passed to the service, transactions for related writes, and response compatibility with consumers.
2. From the project root, run `make api-routes` to verify route registration and `make backend-lint` to check formatting. To check specific files, pass paths relative to `app/backend/`, for example `make backend-lint PINT_ARGS='routes/api.php'`.
3. Run PHPUnit from the project root with `make test`. This target uses in-memory SQLite and a separate configuration cache path. For a targeted run, use `make test TEST_ARGS='--filter=ExampleTest'`. If the container is unavailable, report which checks you were able to run.
4. If the changes affect Vue code that uses the API under review, check the placement of the changed files against the “Vue Frontend” section in the root `AGENTS.md` and verify the build with `make build` from the project root.
5. When asked for a review, list issues from most to least severe and include the file path, line number, and impact for each. Report the actual results of the checks. Make fixes if they are within scope.
