# NovaPanel artifact lab

This is a disposable DB-free Laravel fixture. The existing HTML site is not part of the artifact and must not be deployed or changed.
The workflow runs only on pushes to `novapanel-artifact-lab`. This preparation branch does not run it.
Publish marker A, then marker B in a separate push. Record each exact commit, first-attempt successful workflow run ID, artifact ID, and archive SHA-256.
Use a single-repository read-only GitHub App on the lab VM, never a PAT or an uploaded credential.
On the disposable lab site, deploy A, seed the session using GET /lab/session, then retain the same cookie jar for GET / across A → B → A.
Expect A:session-ok, B:session-ok, then A:session-ok and the original A release ID. Do not publish the fixture route on a production host.
