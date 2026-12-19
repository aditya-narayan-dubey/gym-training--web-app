FITTRACK — GYM TRAINING WEB APP
IWT / College EOI Project
================================

TECHNOLOGIES
HTML5, CSS3, vanilla JavaScript, PHP, MySQL/MariaDB, XAMPP (Apache + phpMyAdmin).
No React, Node.js, Composer, external APIs or internet connection is required to run the app.

PROJECT OVERVIEW
FitTrack allows users to register, log in, calculate an approximate adult maintenance
energy estimate, save their fitness profile, view balanced daily meal examples and
browse Beginner, Intermediate and Advanced weekly training plans.
Every account has its own saved plan. Updating the calculator replaces that user's
previous plan, so it stays easy to understand and demonstrate.

INSTALLATION (WINDOWS + XAMPP)
1. Install XAMPP if it is not already installed.
2. Extract the ZIP. Copy the Gym_Training_App folder into C:\xampp\htdocs\
   The final folder should be C:\xampp\htdocs\Gym_Training_App\
   Make sure index.php is directly inside this folder (not a second nested folder).
3. Open XAMPP Control Panel. Start Apache and MySQL. Both should show as running.
4. In your browser, open http://localhost/phpmyadmin/
5. Click Import, choose database.sql from the Gym_Training_App folder,
   and click Import/Go. This creates the database gym_training and its two tables.
   If the Import tab is not available from the home page, create a database
   named gym_training, select it, and import the same SQL file.
6. Open http://localhost/Gym_Training_App/ in your browser.
7. Create a new account, sign in if needed, and fill out the calculator.

If XAMPP is installed elsewhere, use that installation's htdocs folder.
Do not open PHP files by double-clicking! Apache must execute PHP via localhost.
Recommended XAMPP PHP version: PHP 8.x with PDO MySQL enabled.

DATABASE CONNECTION
config.php contains:
    Host: localhost
    Database: gym_training
    Username: root
    Password: blank (XAMPP local default)
If your MySQL settings differ, edit dbHost, dbName, dbUser and dbPass in config.php.
These credentials are only for a LOCAL educational demo, not a public deployment.

DATABASE STRUCTURE
users
  id (primary key), name, email (unique), password_hash, created_at
fitness_plans
  id (primary key), user_id (foreign key and unique), age, sex, height_cm,
  weight_kg, body_type, activity, experience, food_preference, calories, updated_at

Relationship: one user has at most one fitness plan. The unique foreign key
ensures that the calculator updates the same account's plan instead of creating
unlimited records. The foreign key also deletes the plan if the user is deleted.
Passwords are hashed using password_hash(), not stored in plain text.

PROJECT FILES
index.php            Redirects to login or dashboard depending on session.
config.php           Connects PHP to MySQL; session and helper functions.
register.php         Creates user accounts after validation.
login.php            Checks credentials and creates login session.
dashboard.php        Calculator form, database save, meal suggestions and training.
plans.php            Formula, dropdown arrays, meal suggestions, weekly schedules.
logout.php           Ends the login session.
assets/style.css     Styling, layout, mobile responsiveness.
assets/script.js     DOM manipulation, calculator preview, validation, training tabs.
database.sql         Creates database and tables.
tests/               Optional JavaScript tests; not required by XAMPP.
README.txt           This guide.

COLLEGE DEMO — SHOW MAM THESE STEPS
A. Register a TEST account (do not use real personal information).
B. Show phpMyAdmin -> gym_training -> users -> Browse. The password is hashed.
C. On dashboard use this example data:
   Age: 22
   Sex used for formula: Male
   Height: 170 cm
   Weight: 65 kg
   Body build: Medium build
   Activity: Lightly active
   Experience: Beginner
   Food preference: Vegetarian
   Expected demo estimate: approximately 2,400 kcal/day.
D. Change a field: notice that JavaScript updates the preview without a page reload.
E. Click Calculate & save plan. See the result, four suggested meals and Beginner tab.
F. Switch between Beginner, Intermediate and Advanced workout tabs.
G. Change food preference and experience, calculate and save again; the meal
   collection changes and the selected experience opens matching training tab.
H. Log out and back in: the latest saved plan should remain.
I. In phpMyAdmin, show fitness_plans table and the linked user_id.

IWT TOPICS USED
HTML:
- DOCTYPE, semantic header/nav/main/section/footer, headings, forms, input,
  label, select, button, anchor, tables, validation attributes (required, min, max).
CSS:
- Element, class, ID and attribute selectors, box model, colors, fonts,
  Flexbox, Grid, hover/focus states, transitions, responsive media queries.
JavaScript:
- Variables (const), functions, objects, arrays, if/else, arithmetic and loops.
- DOM (Document Object Model): document.getElementById(), querySelectorAll().
- Events: DOMContentLoaded, click, input, change, submit, keydown.
- DOM manipulation: textContent, classList.toggle(), hidden, setAttribute().
- Form validation: preventDefault() when passwords do not match.
- Calculator preview is a DOM event-driven effect; no React useEffect hook needed.
PHP:
- Variables, functions, arrays, loops, if/else, require, GET/POST, sessions,
  echo shorthand, input validation, prepared statements, login/logout.
SQL:
- DDL: CREATE DATABASE, CREATE TABLE, PRIMARY KEY, FOREIGN KEY, UNIQUE.
- DML: INSERT, SELECT, UPDATE (via ON DUPLICATE KEY UPDATE).
- User registration inserts; login selects; saving calculator inserts/updates.

HOW THE CALCULATION WORKS
1. JavaScript reads input fields using getElementById().
2. Mifflin-St Jeor resting energy equation:
   RMR = 10 x weight(kg) + 6.25 x height(cm) - 5 x age(years) + C
   C = 5 for male, -161 for female, based on the equation's sex constant.
3. Multiply resting estimate by the selected activity factor (1.3, 1.5, 1.75, 2.0).
4. Round to nearest 50 kcal/day and display a rough maintenance-energy estimate.
5. On form submit, PHP validates inputs and independently calculates it again.
6. PHP saves the profile and displays meal examples according to food preference,
   and opens a training tab according to experience.

DESIGN / NUTRITION LIMITATIONS
- This is a college educational demo for adults 19–78, not a medical tool.
- Body build is self-reported profile data only. It is not a scientific way to
  assign calorie needs, meal restrictions or workout difficulty.
- Training level depends on self-reported experience, not height or weight.
- Meal plans are examples of balanced food combinations, not prescribed calorie
  quantities, weight-loss plans, medical diets or exact macros.
- Unusually low or high estimates (outside 1500–4500 kcal/day) are not displayed.
  This is an intentional software display limitation, not a recommended intake
  range or an assessment of what is healthy for a specific person.
- A user with a medical condition, pregnancy, eating disorder or special needs
  should seek individual professional guidance rather than rely on the app.
- The routine is illustrative, with recovery days and comfortable resistance.
- For real-world public hosting, review privacy, legal requirements, security,
  HTTPS, credentials, rate limiting, user account recovery and accessibility.

REFERENCES FOR THE EDUCATIONAL FORMULA AND EXAMPLES
Mifflin et al. (1990), A new predictive equation for resting energy expenditure
in healthy individuals, American Journal of Clinical Nutrition:
https://doi.org/10.1093/ajcn/51.2.241
Academy of Nutrition and Dietetics, Assess Energy Needs (activity factor ranges):
https://www.andeal.org/template.cfm?key=4341&template=guide_summary
WHO, Healthy diet:
https://www.who.int/news-room/fact-sheets/detail/healthy-diet
CDC, What Counts as Physical Activity for Adults:
https://www.cdc.gov/physical-activity-basics/adding-adults/what-counts.html

TROUBLESHOOTING
- "Database connection failed": Start MySQL, import database.sql and check config.php.
- "Not Found": Confirm the folder is in htdocs and correct URL is typed.
- PHP code appears as text: Use localhost URL over active Apache, not a file URL.
- Apache port conflict: Stop the conflicting web server or change Apache's port
  in XAMPP. If changed to 8080, use http://localhost:8080/Gym_Training_App/
- MySQL port conflict: Check MySQL port settings in XAMPP; if different, add
  ;port=YOUR_PORT to the PDO connection string in config.php.
- Duplicate account: Log in with the existing email or register another test email.

QUICK VIVA QUESTIONS
Q. What is DOM manipulation?
A. JavaScript reads and updates HTML elements without reloading the page.
Q. Why use getElementById()?
A. It returns an element by its unique HTML ID. We use it to read calculator
   values, update the result and show or hide the password.
Q. Difference between JavaScript and PHP?
A. JavaScript runs in the browser; PHP runs on Apache and talks to MySQL.
Q. What is a session?
A. Server-side storage of login state; the browser stores a session identifier.
Q. Why use a foreign key?
A. To link each fitness plan to a valid user and preserve database consistency.
Q. Why prepare SQL statements?
A. Parameterized queries separate untrusted input from SQL commands.
Q. Why hash passwords?
A. The actual password isn't stored directly; password_verify compares it securely.
Q. Is the calculate button JavaScript or PHP?
A. JS shows the live preview; PHP validates and recalculates on submission, then saves.
Q. Why does body type not change the calorie formula?
A. The body build is self-reported and does not establish energy needs. The
   documented formula uses weight, height, age, sex constant and activity factor.

TESTING
Optional JavaScript tests (requires Node.js only for testing; not for running the app):
    node tests/calculator.test.js
    node tests/dom.test.js
The functional tests for calculator, password toggle, mismatched passwords, live
preview and tab switching passed in the development environment.
PHP and MySQL are not installed in the development environment, so the complete
Apache/MySQL integration should be tested in XAMPP by following the demo above.
