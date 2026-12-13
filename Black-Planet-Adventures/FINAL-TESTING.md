# Final project setup and testing
Import database.sql into MySQL using phpMyAdmin. Place this folder in XAMPP htdocs and start Apache and MySQL. Open http://localhost/Black-Planet-Adventures/index.php. For hosted use set DB_HOST, DB_NAME, DB_USER and DB_PASSWORD privately. Never commit credentials.
## Manual tests (not yet executed)
- Reliability: reload Tours twice; expect five records with the supplied seed database. Stop MySQL locally; expect a database unavailable message. Restart MySQL.
- Accuracy: set minimum seats to 10; expect three tours (Explorer, Discovery, Phobos). Set 17; expect zero.
- UI: navigate Home, Application, Countdown, FAQ and Tours on a phone; open and close a FAQ answer; check readable layout and no horizontal overflow.
- Application: submit empty form and check validation; use fictional details for valid submission.
- Countdown: observe the minute update.
Capture actual screenshots or a screen recording of these tests. Submit source link and video under five minutes. GitHub alone does not execute PHP/MySQL.