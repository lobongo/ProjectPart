STRAYCARE - MEMBER 2 VOLUNTEER MANAGEMENT (BEGINNER PHP)

FILES:
register.php - Registration form, basic validation and saving volunteers
registration-confirm.php - Confirmation page
volunteers.php - Volunteer list, name search and area/availability filter
admin-assign.php - Admin can assign a task to a volunteer
my-assignments.php - Volunteers can look up tasks using their Volunteer ID
reports.php - Five simple reports/summary items
v.css - Styling
 db.php - Database connection
 database.sql - Database and sample data

SETUP:
1. Install XAMPP and start Apache and MySQL.
2. Copy the straycare_member2 folder into C:\xampp\htdocs\ (rename it straycare if desired).
3. Open phpMyAdmin: http://localhost/phpmyadmin
4. Import database.sql using the Import tab.
5. Open http://localhost/straycare_member2/register.php

NOTE: This is a simple classroom demo. Admin assignment page has no login/authentication, so it is not secure for a real website. Sample IDs are V10001 etc. Random registration ID collisions are unlikely but not fully handled in this simple example.
