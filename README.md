# Complaints & Feedback Portal

The Complaints & Feedback Portal gives students and staff a shared place to submit campus concerns and follow their progress. Staff can review incoming tickets, respond with updates, and manage their status.

## Platform features

- Student, staff, and administrator accounts
- Complaint submission with categories, priority, optional anonymity, and evidence attachments
- Ticket references for looking up request status
- Ticket replies and an activity history for status changes
- Staff and administrator dashboards for reviewing and managing tickets
- Summary reports for support activity

## Technology

- PHP and MySQL
- Bootstrap 5
- HTML, CSS, and JavaScript
- Apache (XAMPP supported)

## Local setup

1. Install XAMPP and start Apache and MySQL.
2. Place the project in `C:\xampp\htdocs\complaints_portal`.
3. Import `complaints_portal.sql` using phpMyAdmin. This script creates the `complaints_portal_recovery` database.
4. Review the local connection settings in `config/Database.php` and the base URL in `config/constants.php`.
5. Open `http://localhost/complaints_portal/`.

## Deployment and data

Set database credentials and the application base URL for the target environment before deployment. Use HTTPS, restrict access to uploaded evidence, and test role-specific workflows with fictional accounts and sample tickets. The portal is for routine request handling and is not an emergency service.
