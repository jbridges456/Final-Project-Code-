ABILITYCONNECT - FINAL WEB APPLICATION

WHAT IT DOES
AbilityConnect is a small accessible social community website. Visitors can explore the community, register, log in, publish posts, and view their own posts. The homepage and community feed retrieve posts from MySQL. The project also includes a jQuery-powered search, display accessibility settings, JSON and XML data pages, and the earlier Graphic Kudos jQuery portfolio page.

FILES
index.php          Homepage; retrieves the latest posts from MySQL.
community.php      Community feed and post search.
register.php       Creates a member account with a securely hashed password.
login.php          Checks member login details.
logout.php         Ends the member session.
profile.php        Displays the signed-in member's posts.
create_post.php    Saves a post to MySQL.
config.php         Database connection settings.
setup.sql          Creates the MySQL database and tables.
script.js          jQuery search, form checks, and accessibility controls.
style.css          Responsive site styles.
data.php           Shared PHP function for reading posts.
posts_json.php     PHP endpoint that returns database posts as JSON.
posts_xml.php      PHP endpoint that returns database posts as XML.
json.php           Page that fetches and displays the JSON data.
xml.php            Page that fetches and displays the XML data.
graphic_kudos.php  Previous Graphic Kudos jQuery project page, included as an extra page.
TESTING_PLAN.md    Reliability, accuracy, and UI test cases and evidence checklist.

LOCAL SETUP (XAMPP)
1. Install and open XAMPP.
2. Start Apache and MySQL.
3. Copy the AbilityConnect folder into C:\xampp\htdocs\
4. Open http://localhost/phpmyadmin/ in a browser.
5. Choose Import and import setup.sql from the AbilityConnect folder.
6. Open config.php and confirm the MySQL username/password. The default XAMPP setup commonly uses username root and a blank password.
7. Visit http://localhost/AbilityConnect/index.php.
8. Register an account, log in, and create a post. The post should be stored in MySQL and appear on the community feed.

PAGES TO DEMONSTRATE
Homepage: http://localhost/AbilityConnect/index.php
Community: http://localhost/AbilityConnect/community.php
JSON display: http://localhost/AbilityConnect/json.php
Raw JSON: http://localhost/AbilityConnect/posts_json.php
XML display: http://localhost/AbilityConnect/xml.php
Raw XML: http://localhost/AbilityConnect/posts_xml.php
Graphic Kudos jQuery page: http://localhost/AbilityConnect/graphic_kudos.php
Testing plan: open TESTING_PLAN.md in the project folder.

IMPORTANT
This is a student demonstration project, not a production social network. It does not include email verification, password reset, moderation, or production hosting security. The JSON/XML pages display posts that exist in the database; create a member account and sample post before recording your database demonstration. The JSON/XML pages are newly included equivalents because the earlier JSON/XML source files were not present in the available project files.

TESTING
Follow TESTING_PLAN.md. Run each test on your own XAMPP setup and record the actual result. Capture screenshots or a screen recording for Canvas. The code package does not claim that local MySQL tests have already passed.
