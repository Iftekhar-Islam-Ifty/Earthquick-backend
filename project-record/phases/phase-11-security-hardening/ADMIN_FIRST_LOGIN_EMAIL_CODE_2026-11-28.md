# Admin first-login email code — 2026-11-28

Owner direction: pause authenticator-app challenges. After an admin password login,
require a six-digit email code once per admin account. Once verified, later admin
logins use the password and existing short browser-session boundary; sensitive
admin actions still require recent password confirmation.

The code is sent directly to the verified admin email, is hashed in the active
session, expires after ten minutes, and has bounded verification and resend
attempts. It is not put in the retry outbox or logs. Dormant TOTP data is retained
so the previous security method can be restored later without deleting secrets.

## Migration plan and deployment gate

The new migration only adds a nullable timestamp to `users`. It does not rewrite
existing rows, change technical database names, or touch customer records. Its
rollback drops only that column, but rolling back after an admin has completed the
email challenge would require another code when the feature is reintroduced.

Before running it on either local business data or production, make and inspect a
database backup. Then run the migration before switching the application to the
new code, clear application caches, and verify a first admin login can receive and
submit the code. Do not seed the database. The current admin's new timestamp starts
null, so the first login after deployment requires the email code even though
their old authenticator setup remains stored. Subsequent logins skip the code.

This reduces protection after the first login: possession of the password alone
is sufficient on later logins. A future option is to require a code again only
for a new device or other unusual login.
