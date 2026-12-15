# Web Programming

PHP labs for the Web Programming class. Runs on XAMPP/LAMPP: put this folder in `htdocs` as `lab` and open `http://localhost/lab/lab01/convert.php`.

- **Lab 1** - Unit converter (`lab01/convert.php`)
- **Lab 2** - Login with sessions and a product list (`lab02/login_form.php`)
- **Lab 3** - Unit converter with the last 5 conversions saved in the session (`lab03/convert_lab03.php`)
- **Lab 4** - Poll that saves votes to a text file and uses a cookie to stop double voting (`lab04/poll.php`)
- **Lab 5** - Pet register / list / edit / delete / search with MySQL (`lab05/list.php`)
- **Lab 8** - Laravel: routes, validation, master layout, accounts and money transfers with a DB transaction (`lab08/`, runs with `php artisan serve`, see `lab08/README.md`)
- **Бие даалт 1** - BuyOnline: online shop with Ajax, data kept in XML files, customer and manager pages (`project01/buyonline.html`)
- **Бие даалт 2** - Online library: plain PHP MVC with MySQL, members, workers and a manager, Gmail mail, Redis cache (`project02/`, see `project02/README.md`)
- **Bonus** - QPay payment (sandbox), plus a load test with virtual users in `bonus/bench/`: shop with a cart, checkout makes a QPay invoice with a QR code, the payment page checks QPay every 5 seconds, cancel gives the stock back, and a test-pay button stands in for a real payment (`bonus/shop.php`). Needs the tables from `bonus/shop.sql`; the first simple version is in `bonus/simple/`

Lab 5 needs a MySQL database `webprogramming` with a `pet` table:
`petid` int auto_increment primary key, `name` varchar(20), `owner` varchar(20), `type` varchar(20), `gender` char(1), `birth` date, `death` date.
