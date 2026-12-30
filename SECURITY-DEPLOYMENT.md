# Security hardening deployment notes

This change replaces direct request-to-SQL interpolation on the principal board and authentication handlers with parameter binding or integer validation and checks logged-in ownership on destructive edits. It also moves local database connection credentials into environment variables and hashes new passwords using PHP's password API.

Before deployment:
1. Back up your database and inspect the userinfo.userpw column. Widen it to VARCHAR(255) without truncating existing records (for example, ALTER TABLE userinfo MODIFY userpw VARCHAR(255); preserve any existing nullability/default constraints).
2. Set DB_HOST, DB_USER, DB_PASSWORD, DB_NAME in the hosting environment, using a restricted database account. Never commit the values.
3. Require PHP 7+ with mysqli/mysqlnd, and transaction-capable tables. On successful login existing plaintext passwords are upgraded to hashes; force reset if this was an actual deployed system with exposed credentials.
4. Test registration, existing/new logins, posting, search, viewing, modifying, commenting, and deleting as both the owner and another account. Test POST-only deletion with CSRF protection. Check database migration and credentials in a disposable environment first.

This is a review branch, not a deployment. PHP/database execution was not available in the reviewing environment. Further review is needed for output encoding/XSS, CSRF on other forms, server configuration, and dependency updates. Do not merge until tests pass.
