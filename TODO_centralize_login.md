# Centralize Login Task

## Steps to Complete

- [x] Modify login_process.php to check users table first, then students table for credentials
- [x] Update separate login processes (admin, teacher, registrar) to use the centralized login_process.php
- [x] Test the centralized login for all user types

## Information Gathered

- Current login_process.php uses user_type to decide table, but main login doesn't provide it
- Separate processes exist for each user type
- Users table has user_type, status, etc.
- Students table has status, full_name, etc.

## Plan

- Edit login_process.php to remove user_type dependency and check both tables sequentially
- For users: check status == 'approved', redirect based on user_type
- For students: check status == 'approved', redirect to student dashboard
- Update admin_login_process.php, teacher_login_process.php, registrar_login_process.php to post to ../login_process.php instead of their own logic

## Summary

- Centralized login_process.php now checks both users and students tables sequentially.
- Admin login process updated to redirect to centralized process.
- Teacher and registrar login processes do not exist as separate files; their login pages redirect to main login.php.
- All logins now use the same process, checking credentials in users first, then students.
