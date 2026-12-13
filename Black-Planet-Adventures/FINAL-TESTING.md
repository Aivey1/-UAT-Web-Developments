# Black Planet Adventures | Alverse Ivey | CSC256

This fictional Mars travel site combines the pilot application, launch countdown, jQuery FAQ, employee intranet and tour inventory. Start at index.php.

## Live InfinityFree checks • December 13, 2026

[Open the site](https://blackplanetadventures.wuaze.com/) • [Test Tours](https://blackplanetadventures.wuaze.com/tours.php)

The homepage and all six menu destinations opened. The countdown displayed numbers, the first FAQ answer expanded with jQuery, and an empty pilot application prompted for a name.

After configuring the hosted MySQL database, the PHP Tours page displayed all five imported records on two consecutive reloads. Filtering the JSON by minimum seats returned three tours for 10, no matches for 17, and all five for zero.

The hosted employee login page opened. Successful authentication and a completed pilot submission were tested locally only. The captioned demo uses local test screenshots.

## Local test report • December 13, 2026

PHP 8.4.27, PDO MySQL, MariaDB 10.11.18 and headless Chromium. These results cover the local project. See above for production results.

| Test | Observed result |
| --- | --- |
| Reliability | After two reloads, Tours returned five records each time. |
| Accuracy | The JSON contained five records. A minimum of 10 seats showed Mars Explorer, Red Planet Discovery and Phobos Flyby. At 17 there were no matches. Zero restored all five. |
| Interface | All six menu destinations opened and marked the current page. No horizontal overflow at 375 × 812. No uncaught JavaScript errors. |
| FAQ | Local jQuery 3.7.1 opened and closed the first answer. |
| Countdown | Advancing the browser clock by 60 seconds changed the minutes display. |
| Form | Empty submission stopped. Seven fictional answers reached results.php via POST and displayed a summary. |
| Login | Wrong password rejected. A temporary local account accessed Mission Control. After logout the intranet redirected to login. |

## Hosting and reproduction

1. Use a dedicated empty MySQL database. Select it in phpMyAdmin and import database.sql. It creates the tours and employee_login tables without creating or switching databases.
2. Place the PHP, CSS and JavaScript files directly in the site's web directory, including navigation.php, database.php and jquery-3.7.1.min.js. Preserve existing files in a backup. Keep SQL and documentation out of the web directory.
3. Copy db.example.php to db.local.php on the server. Fill in host, name, user and password from the hosting account. Keep credentials out of Git and submissions. Alternatively set DB_HOST, DB_NAME, DB_USER and DB_PASSWORD.
4. For local use run php -S 127.0.0.1:8181 in this folder with PDO MySQL enabled. Open http://127.0.0.1:8181/. To test employee access, add a test userid and a PHP password_hash value to employee_login privately. No default account ships with the site.
5. Repeat the checks above on the hosted site. Confirm the domain opens the actual homepage and the tour table shows live records before submitting the hosted URL.
