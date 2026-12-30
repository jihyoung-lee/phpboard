# Security hardening deployment notes

This change replaces direct request-to-SQL interpolation on the principal board and authentication handlers with parameter binding or integer validation and checks logged-in ownership on destructive edits. It also moves local database connection credentials into environment variables and hashes new passwords using PHP's password API.

Before deployment:
1. Back up your database and inspect the userinfo.userpw column. Widen it to VARCHAR(255) without truncating existing records (for example, ALTER TABLE userinfo MODIFY userpw VARCHAR(255); preserve any existing nullability/default constraints).
2. Set DB_HOST, DB_USER, DB_PASSWORD, DB_NAME in the hosting environment, using a restricted database account. Never commit the values.
3. Require PHP 7+ with mysqli/mysqlnd and mbstring, and transaction-capable tables. On successful login existing plaintext passwords are upgraded to hashes; force reset if this was an actual deployed system with exposed credentials.
4. Test registration, existing/new logins, posting, search, viewing, modifying, commenting, and deleting as both the owner and another account. Test POST-only deletion with CSRF protection. Check database migration and credentials in a disposable environment first.

Verification: PHP 8.4.27 syntax validation passed on all 20 PHP files. A local PHP server and MariaDB 11.8.9 were tested with an isolated synthetic schema inferred from the repository's table/column references and short_open_tag disabled. Thirty-two integration assertions passed: registration, duplicate account handling, password hashing, new/legacy login and migration, SQL-like request input handling, posting, index and detail rendering, search, edit and comment operations, ownership checks on modifications and deletion, POST-only deletion and invalid/cross-session CSRF rejection, and selected HTML escaping checks. The application uses real mysqli connections in these tests. No production records or actual deployed schema were used.

Before deployment, validate the migration and configuration on your actual test environment. Further security review is needed for CSRF on other forms, remaining output encoding paths, server configuration, and dependency updates. Existing Git history may still contain removed development credentials; change any reused credential.
