<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>IT223 - SQL Functions</title>
<style>
        body { font-family: sans-serif; padding: 20px; background-color: #fff; color: #333; }
        h1 { border-bottom: 2px solid #333; }
        h2 { margin-top: 30px; color: #555; border-left: 5px solid #ccc; padding-left: 10px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #999; padding: 10px; text-align: left; }
        th { background-color: #eee; width: 30%; }
        tr:nth-child(even) { background-color: #fcfcfc; }
        .btn { 
            text-decoration: none; 
            color: #000; 
            border: 1px solid #333; 
            padding: 2px 8px; 
            background: #f0f0f0; 
            font-size: 12px; 
        }
        .btn:hover { background: #ddd; }
    </style>
</head>
<body>

    <h2>IT223 – Task 3: Apply SQL Functions in Actual SQL Code</h2>
    <p>Click <strong>View Output</strong> to run the query in a separate PHP file.</p>

    <?php
    $stringRows = [
        ["name" => "ASCII", "desc" => "Returns the ASCII value for the specific character", "code" => "SELECT CustomerName, ASCII(CustomerName) AS res FROM Customers;", "Link" => "db.php?func=ASCII"],
        ["name" => "CHAR_LENGTH", "desc" => "Returns the length of a string (in characters)", "code" => "SELECT CustomerName, CHAR_LENGTH(CustomerName) AS res FROM Customers;", "Link" => "db.php?func=CHAR_LENGTH"],
        ["name" => "CHARACTER_LENGTH", "desc" => "Returns the length of a string (in characters)", "code" => "SELECT CustomerName, CHARACTER_LENGTH(CustomerName) AS res FROM Customers;", "Link" => "db.php?func=CHARACTER_LENGTH"],
        ["name" => "CONCAT", "desc" => "Adds two or more expressions together", "code" => "SELECT CustomerName, CONCAT(CustomerName, ' from ', City) AS res FROM Customers;", "Link" => "db.php?func=CONCAT"],
        ["name" => "CONCAT_WS", "desc" => "Adds two or more expressions together with a separator", "code" => "SELECT CustomerName, CONCAT_WS(' - ', CustomerName, City, Country) AS res FROM Customers;", "Link" => "db.php?func=CONCAT_WS"],
        ["name" => "FIELD", "desc" => "Returns the index position of a value in a list of values", "code" => "SELECT CustomerName, FIELD(CustomerName, 'Felix Victor', 'Gian Bayacag') AS res FROM Customers;", "Link" => "db.php?func=FIELD"],
        ["name" => "FIND_IN_SET", "desc" => "Returns the position of a string within a list of strings", "code" => "SELECT CustomerName, FIND_IN_SET('Felix', REPLACE(CustomerName, ' ', ',')) AS res FROM Customers;", "Link" => "db.php?func=FIND_IN_SET"],
        ["name" => "FORMAT", "desc" => "Formats a number to a format like \"#,###,###.##\", rounded to a specified number of decimal places", "code" => "SELECT CustomerName, FORMAT(CustomerID, 2) AS res FROM Customers;", "Link" => "db.php?func=FORMAT"],
        ["name" => "INSERT", "desc" => "Inserts a string within a string at the specified position and for a certain number of characters", "code" => "SELECT CustomerName, INSERT(CustomerName, 1, 5, 'User') AS res FROM Customers;", "Link" => "db.php?func=INSERT"],
        ["name" => "INSTR", "desc" => "Returns the position of the first occurrence of a string in another string", "code" => "SELECT CustomerName, INSTR(CustomerName, 'a') AS res FROM Customers;", "Link" => "db.php?func=INSTR"],
        ["name" => "LCASE", "desc" => "Converts a string to lower-case", "code" => "SELECT CustomerName, LCASE(CustomerName) AS res FROM Customers;", "Link" => "db.php?func=LCASE"],
        ["name" => "LEFT", "desc" => "Extracts a number of characters from a string (starting from left)", "code" => "SELECT CustomerName, LEFT(CustomerName, 5) AS res FROM Customers;", "Link" => "db.php?func=LEFT"],
        ["name" => "LENGTH", "desc" => "Returns the length of a string (in bytes)", "code" => "SELECT CustomerName, LENGTH(CustomerName) AS res FROM Customers;", "Link" => "db.php?func=LENGTH"],
        ["name" => "LOCATE", "desc" => "Returns the position of the first occurrence of a substring in a string", "code" => "SELECT CustomerName, LOCATE('a', CustomerName) AS res FROM Customers;", "Link" => "db.php?func=LOCATE"],
        ["name" => "LOWER", "desc" => "Converts a string to lower-case", "code" => "SELECT CustomerName, LOWER(CustomerName) AS res FROM Customers;", "Link" => "db.php?func=LOWER"],
        ["name" => "LPAD", "desc" => "Left-pads a string with another string, to a certain length", "code" => "SELECT CustomerName, LPAD(CustomerName, 25, '.') AS res FROM Customers;", "Link" => "db.php?func=LPAD"],
        ["name" => "LTRIM", "desc" => "Removes leading spaces from a string", "code" => "SELECT CustomerName, LTRIM(CustomerName) AS res FROM Customers;", "Link" => "db.php?func=LTRIM"],
        ["name" => "MID", "desc" => "Extracts a substring from a string (starting at any position)", "code" => "SELECT CustomerName, MID(CustomerName, 2, 5) AS res FROM Customers;", "Link" => "db.php?func=MID"],
        ["name" => "POSITION", "desc" => "Returns the position of the first occurrence of a substring in a string", "code" => "SELECT CustomerName, POSITION('a' IN CustomerName) AS res FROM Customers;", "Link" => "db.php?func=POSITION"],
        ["name" => "REPEAT", "desc" => "Repeats a string as many times as specified", "code" => "SELECT CustomerName, REPEAT(City, 2) AS res FROM Customers;", "Link" => "db.php?func=REPEAT"],
        ["name" => "REPLACE", "desc" => "Replaces all occurrences of a substring within a string, with a new substring", "code" => "SELECT CustomerName, REPLACE(CustomerName, 'i', '1') AS res FROM Customers;", "Link" => "db.php?func=REPLACE"],
        ["name" => "REVERSE", "desc" => "Reverses a string and returns the result", "code" => "SELECT CustomerName, REVERSE(CustomerName) AS res FROM Customers;", "Link" => "db.php?func=REVERSE"],
        ["name" => "RIGHT", "desc" => "Extracts a number of characters from a string (starting from right)", "code" => "SELECT CustomerName, RIGHT(CustomerName, 5) AS res FROM Customers;", "Link" => "db.php?func=RIGHT"],
        ["name" => "RPAD", "desc" => "Right-pads a string with another string, to a certain length", "code" => "SELECT CustomerName, RPAD(CustomerName, 25, '.') AS res FROM Customers;", "Link" => "db.php?func=RPAD"],
        ["name" => "RTRIM", "desc" => "Removes trailing spaces from a string", "code" => "SELECT CustomerName, RTRIM(CustomerName) AS res FROM Customers;", "Link" => "db.php?func=RTRIM"],
        ["name" => "SPACE", "desc" => "Returns a string of the specified number of space characters", "code" => "SELECT CustomerName, CONCAT(CustomerName, SPACE(10), City) AS res FROM Customers;", "Link" => "db.php?func=SPACE"],
        ["name" => "STRCMP", "desc" => "Compares two strings", "code" => "SELECT CustomerName, STRCMP(CustomerName, 'Felix Victor') AS res FROM Customers;", "Link" => "db.php?func=STRCMP"],
        ["name" => "SUBSTR", "desc" => "Extracts a substring from a string (starting at any position)", "code" => "SELECT CustomerName, SUBSTR(CustomerName, 1, 4) AS res FROM Customers;", "Link" => "db.php?func=SUBSTR"],
        ["name" => "SUBSTRING", "desc" => "Extracts a substring from a string (starting at any position)", "code" => "SELECT CustomerName, SUBSTRING(CustomerName, 1, 4) AS res FROM Customers;", "Link" => "db.php?func=SUBSTRING"],
        ["name" => "SUBSTRING_INDEX", "desc" => "Returns a substring of a string before a specified number of delimiters occurs", "code" => "SELECT CustomerName, SUBSTRING_INDEX(CustomerName, ' ', 1) AS res FROM Customers;", "Link" => "db.php?func=SUBSTRING_INDEX"],
        ["name" => "TRIM", "desc" => "Removes leading and trailing spaces from a string", "code" => "SELECT CustomerName, TRIM(CustomerName) AS res FROM Customers;", "Link" => "db.php?func=TRIM"],
        ["name" => "UCASE", "desc" => "Converts a string to upper-case", "code" => "SELECT CustomerName, UCASE(CustomerName) AS res FROM Customers;", "Link" => "db.php?func=UCASE"],
        ["name" => "UPPER", "desc" => "Converts a string to upper-case", "code" => "SELECT CustomerName, UPPER(CustomerName) AS res FROM Customers;", "Link" => "db.php?func=UPPER"]
    ];

    $numericRows = [
        ["name" => "ABS", "desc" => "Returns the absolute value of a number", "code" => "SELECT ABS(-243.5) AS res;", "Link" => "db.php?func=ABS"],
        ["name" => "ACOS", "desc" => "Returns the arc cosine of a number", "code" => "SELECT ACOS(0.25) AS res;", "Link" => "db.php?func=ACOS"],
        ["name" => "ASIN", "desc" => "Returns the arc sine of a number", "code" => "SELECT ASIN(0.25) AS res;", "Link" => "db.php?func=ASIN"],
        ["name" => "ATAN", "desc" => "Returns the arc tangent of one number", "code" => "SELECT ATAN(2.5) AS res;", "Link" => "db.php?func=ATAN"],
        ["name" => "ATAN2", "desc" => "Returns the arc tangent of two numbers", "code" => "SELECT ATAN2(0.50, 1) AS res;", "Link" => "db.php?func=ATAN2"],
        ["name" => "AVG", "desc" => "Returns the average value of an expression", "code" => "SELECT AVG(salary) AS res FROM employees;", "Link" => "db.php?func=AVG"],
        ["name" => "CEIL", "desc" => "Returns the smallest integer value greater than or equal to a number", "code" => "SELECT CEIL(25.75) AS res;", "Link" => "db.php?func=CEIL"],
        ["name" => "CEILING", "desc" => "Returns the smallest integer value greater than or equal to a number", "code" => "SELECT CEILING(25.75) AS res;", "Link" => "db.php?func=CEILING"],
        ["name" => "COS", "desc" => "Returns the cosine of a number", "code" => "SELECT COS(2) AS res;", "Link" => "db.php?func=COS"],
        ["name" => "COT", "desc" => "Returns the cotangent of a number", "code" => "SELECT COT(6) AS res;", "Link" => "db.php?func=COT"],
        ["name" => "COUNT", "desc" => "Returns the number of records returned by a select query", "code" => "SELECT COUNT(id) AS res FROM employees;", "Link" => "db.php?func=COUNT"],
        ["name" => "DEGREES", "desc" => "Converts a value in radians to degrees", "code" => "SELECT DEGREES(1.5) AS res;", "Link" => "db.php?func=DEGREES"],
        ["name" => "DIV", "desc" => "Used for integer division", "code" => "SELECT 10 DIV 5 AS res;", "Link" => "db.php?func=DIV"],
        ["name" => "EXP", "desc" => "Returns e raised to the power of a specified number", "code" => "SELECT EXP(1) AS res;", "Link" => "db.php?func=EXP"],
        ["name" => "FLOOR", "desc" => "Returns the largest integer value less than or equal to a number", "code" => "SELECT FLOOR(25.75) AS res;", "Link" => "db.php?func=FLOOR"],
        ["name" => "GREATEST", "desc" => "Returns the greatest value of the list of arguments", "code" => "SELECT GREATEST(3, 12, 34, 8, 25) AS res;", "Link" => "db.php?func=GREATEST"],
        ["name" => "LEAST", "desc" => "Returns the smallest value of the list of arguments", "code" => "SELECT LEAST(3, 12, 34, 8, 25) AS res;", "Link" => "db.php?func=LEAST"],
        ["name" => "LN", "desc" => "Returns the natural logarithm of a number", "code" => "SELECT LN(2) AS res;", "Link" => "db.php?func=LN"],
        ["name" => "LOG", "desc" => "Returns the natural logarithm of a number, or the logarithm to a specific base", "code" => "SELECT LOG(2, 10) AS res;", "Link" => "db.php?func=LOG"],
        ["name" => "LOG10", "desc" => "Returns the base-10 logarithm of a number", "code" => "SELECT LOG10(2) AS res;", "Link" => "db.php?func=LOG10"],
        ["name" => "LOG2", "desc" => "Returns the base-2 logarithm of a number", "code" => "SELECT LOG2(6) AS res;", "Link" => "db.php?func=LOG2"],
        ["name" => "MAX", "desc" => "Returns the maximum value in a set of values", "code" => "SELECT MAX(salary) AS res FROM employees;", "Link" => "db.php?func=MAX"],
        ["name" => "MIN", "desc" => "Returns the minimum value in a set of values", "code" => "SELECT MIN(salary) AS res FROM employees;", "Link" => "db.php?func=MIN"],
        ["name" => "MOD", "desc" => "Returns the remainder of a number divided by another number", "code" => "SELECT MOD(18, 4) AS res;", "Link" => "db.php?func=MOD"],
        ["name" => "PI", "desc" => "Returns the value of PI", "code" => "SELECT PI() AS res;", "Link" => "db.php?func=PI"],
        ["name" => "POW", "desc" => "Returns the value of a number raised to the power of another number", "code" => "SELECT POW(4, 2) AS res;", "Link" => "db.php?func=POW"],
        ["name" => "POWER", "desc" => "Returns the value of a number raised to the power of another number", "code" => "SELECT POWER(4, 2) AS res;", "Link" => "db.php?func=POWER"],
        ["name" => "RADIANS", "desc" => "Converts a degree value into radians", "code" => "SELECT RADIANS(180) AS res;", "Link" => "db.php?func=RADIANS"],
        ["name" => "RAND", "desc" => "Returns a random number", "code" => "SELECT RAND() AS res;", "Link" => "db.php?func=RAND"],
        ["name" => "ROUND", "desc" => "Rounds a number to a specified number of decimal places", "code" => "SELECT ROUND(135.375, 2) AS res;", "Link" => "db.php?func=ROUND"],
        ["name" => "SIGN", "desc" => "Returns the sign of a number", "code" => "SELECT SIGN(255) AS res;", "Link" => "db.php?func=SIGN"],
        ["name" => "SIN", "desc" => "Returns the sine of a number", "code" => "SELECT SIN(2) AS res;", "Link" => "db.php?func=SIN"],
        ["name" => "SQRT", "desc" => "Returns the square root of a number", "code" => "SELECT SQRT(64) AS res;", "Link" => "db.php?func=SQRT"],
        ["name" => "SUM", "desc" => "Calculates the sum of a set of values", "code" => "SELECT SUM(salary) AS res FROM employees;", "Link" => "db.php?func=SUM"],
        ["name" => "TAN", "desc" => "Returns the tangent of a number", "code" => "SELECT TAN(1.75) AS res;", "Link" => "db.php?func=TAN"],
        ["name" => "TRUNCATE", "desc" => "Truncates a number to the specified number of decimal places", "code" => "SELECT TRUNCATE(135.375, 2) AS res;", "Link" => "db.php?func=TRUNCATE"]
    ];

    $dateRows = [
        ["name" => "ADDDATE", "desc" => "Adds a time/date interval to a date", "code" => "SELECT hire_date, ADDDATE(hire_date, INTERVAL 10 DAY) AS res FROM employees;", "Link" => "db.php?func=ADDDATE"],
        ["name" => "ADDTIME", "desc" => "Adds a time interval to a time/datetime", "code" => "SELECT ADDTIME('2026-02-11 10:00:00', '5 10:10:10.000000') AS res;", "Link" => "db.php?func=ADDTIME"],
        ["name" => "CURDATE", "desc" => "Returns the current date", "code" => "SELECT CURDATE() AS res;", "Link" => "db.php?func=CURDATE"],
        ["name" => "CURRENT_DATE", "desc" => "Returns the current date", "code" => "SELECT CURRENT_DATE() AS res;", "Link" => "db.php?func=CURRENT_DATE"],
        ["name" => "CURRENT_TIME", "desc" => "Returns the current time", "code" => "SELECT CURRENT_TIME() AS res;", "Link" => "db.php?func=CURRENT_TIME"],
        ["name" => "CURRENT_TIMESTAMP", "desc" => "Returns the current date and time", "code" => "SELECT CURRENT_TIMESTAMP() AS res;", "Link" => "db.php?func=CURRENT_TIMESTAMP"],
        ["name" => "CURTIME", "desc" => "Returns the current time", "code" => "SELECT CURTIME() AS res;", "Link" => "db.php?func=CURTIME"],
        ["name" => "DATE", "desc" => "Extracts the date part from a datetime expression", "code" => "SELECT DATE('2026-02-11 12:49:00') AS res;", "Link" => "db.php?func=DATE"],
        ["name" => "DATEDIFF", "desc" => "Returns the number of days between two dates", "code" => "SELECT DATEDIFF('2026-02-20', '2026-02-11') AS res;", "Link" => "db.php?func=DATEDIFF"],
        ["name" => "DATE_ADD", "desc" => "Adds a time/date interval to a date", "code" => "SELECT DATE_ADD('2026-02-11', INTERVAL 1 MONTH) AS res;", "Link" => "db.php?func=DATE_ADD"],
        ["name" => "DATE_FORMAT", "desc" => "Formats a date as specified", "code" => "SELECT DATE_FORMAT(hire_date, '%W %M %Y') AS res FROM employees;", "Link" => "db.php?func=DATE_FORMAT"],
        ["name" => "DATE_SUB", "desc" => "Subtracts a time/date interval from a date", "code" => "SELECT DATE_SUB('2026-02-11', INTERVAL 1 YEAR) AS res;", "Link" => "db.php?func=DATE_SUB"],
        ["name" => "DAY", "desc" => "Returns the day of the month for a given date", "code" => "SELECT DAY(hire_date) AS res FROM employees;", "Link" => "db.php?func=DAY"],
        ["name" => "DAYNAME", "desc" => "Returns the name of the weekday for a given date", "code" => "SELECT DAYNAME(hire_date) AS res FROM employees;", "Link" => "db.php?func=DAYNAME"],
        ["name" => "DAYOFMONTH", "desc" => "Returns the day of the month for a given date", "code" => "SELECT DAYOFMONTH(hire_date) AS res FROM employees;", "Link" => "db.php?func=DAYOFMONTH"],
        ["name" => "DAYOFWEEK", "desc" => "Returns the weekday index for a given date", "code" => "SELECT DAYOFWEEK(hire_date) AS res FROM employees;", "Link" => "db.php?func=DAYOFWEEK"],
        ["name" => "DAYOFYEAR", "desc" => "Returns the day of the year for a given date", "code" => "SELECT DAYOFYEAR(hire_date) AS res FROM employees;", "Link" => "db.php?func=DAYOFYEAR"],
        ["name" => "EXTRACT", "desc" => "Extracts a part from a given date", "code" => "SELECT EXTRACT(MONTH FROM hire_date) AS res FROM employees;", "Link" => "db.php?func=EXTRACT"],
        ["name" => "FROM_DAYS", "desc" => "Returns a date from a numeric daycount", "code" => "SELECT FROM_DAYS(738927) AS res;", "Link" => "db.php?func=FROM_DAYS"],
        ["name" => "HOUR", "desc" => "Returns the hour part of a time", "code" => "SELECT HOUR('12:49:00') AS res;", "Link" => "db.php?func=HOUR"],
        ["name" => "LAST_DAY", "desc" => "Returns the last day of the month for a given date", "code" => "SELECT LAST_DAY(hire_date) AS res FROM employees;", "Link" => "db.php?func=LAST_DAY"],
        ["name" => "LOCALTIME", "desc" => "Returns the current date and time", "code" => "SELECT LOCALTIME() AS res;", "Link" => "db.php?func=LOCALTIME"],
        ["name" => "LOCALTIMESTAMP", "desc" => "Returns the current date and time", "code" => "SELECT LOCALTIMESTAMP() AS res;", "Link" => "db.php?func=LOCALTIMESTAMP"],
        ["name" => "MAKEDATE", "desc" => "Creates a date from a year and a number of days", "code" => "SELECT MAKEDATE(2026, 42) AS res;", "Link" => "db.php?func=MAKEDATE"],
        ["name" => "MAKETIME", "desc" => "Creates a time from a hour, minute, second", "code" => "SELECT MAKETIME(12, 49, 30) AS res;", "Link" => "db.php?func=MAKETIME"],
        ["name" => "MICROSECOND", "desc" => "Returns the microsecond part of a time/datetime", "code" => "SELECT MICROSECOND('12:49:00.000123') AS res;", "Link" => "db.php?func=MICROSECOND"],
        ["name" => "MINUTE", "desc" => "Returns the minute part of a time/datetime", "code" => "SELECT MINUTE('12:49:00') AS res;", "Link" => "db.php?func=MINUTE"],
        ["name" => "MONTH", "desc" => "Returns the month part of a date", "code" => "SELECT MONTH(hire_date) AS res FROM employees;", "Link" => "db.php?func=MONTH"],
        ["name" => "MONTHNAME", "desc" => "Returns the name of the month", "code" => "SELECT MONTHNAME(hire_date) AS res FROM employees;", "Link" => "db.php?func=MONTHNAME"],
        ["name" => "NOW", "desc" => "Returns the current date and time", "code" => "SELECT NOW() AS res;", "Link" => "db.php?func=NOW"],
        ["name" => "PERIOD_ADD", "desc" => "Adds a specified number of months to a period", "code" => "SELECT PERIOD_ADD(202602, 5) AS res;", "Link" => "db.php?func=PERIOD_ADD"],
        ["name" => "PERIOD_DIFF", "desc" => "Returns the number of months between two periods", "code" => "SELECT PERIOD_DIFF(202612, 202602) AS res;", "Link" => "db.php?func=PERIOD_DIFF"],
        ["name" => "QUARTER", "desc" => "Returns the quarter for a given date", "code" => "SELECT QUARTER(hire_date) AS res FROM employees;", "Link" => "db.php?func=QUARTER"],
        ["name" => "SECOND", "desc" => "Returns the second part of a time/datetime", "code" => "SELECT SECOND('12:49:30') AS res;", "Link" => "db.php?func=SECOND"],
        ["name" => "SEC_TO_TIME", "desc" => "Returns a time value based on specified seconds", "code" => "SELECT SEC_TO_TIME(3600) AS res;", "Link" => "db.php?func=SEC_TO_TIME"],
        ["name" => "STR_TO_DATE", "desc" => "Returns a date based on a string and a format", "code" => "SELECT STR_TO_DATE('February 11 2026', '%M %d %Y') AS res;", "Link" => "db.php?func=STR_TO_DATE"],
        ["name" => "SUBDATE", "desc" => "Subtracts a time/date interval from a date", "code" => "SELECT SUBDATE(hire_date, INTERVAL 5 DAY) AS res FROM employees;", "Link" => "db.php?func=SUBDATE"],
        ["name" => "SUBTIME", "desc" => "Subtracts a time interval from a datetime/time", "code" => "SELECT SUBTIME('12:49:00', '00:10:00') AS res;", "Link" => "db.php?func=SUBTIME"],
        ["name" => "SYSDATE", "desc" => "Returns the current date and time", "code" => "SELECT SYSDATE() AS res;", "Link" => "db.php?func=SYSDATE"],
        ["name" => "TIME", "desc" => "Extracts the time part from a datetime expression", "code" => "SELECT TIME(NOW()) AS res;", "Link" => "db.php?func=TIME"],
        ["name" => "TIME_FORMAT", "desc" => "Formats a time as specified", "code" => "SELECT TIME_FORMAT('12:49:00', '%H %i %p') AS res;", "Link" => "db.php?func=TIME_FORMAT"],
        ["name" => "TIME_TO_SEC", "desc" => "Returns a time value converted to seconds", "code" => "SELECT TIME_TO_SEC('01:00:00') AS res;", "Link" => "db.php?func=TIME_TO_SEC"],
        ["name" => "TIMEDIFF", "desc" => "Returns the difference between two time/datetime expressions", "code" => "SELECT TIMEDIFF('13:00:00', '12:00:00') AS res;", "Link" => "db.php?func=TIMEDIFF"],
        ["name" => "TIMESTAMP", "desc" => "Returns a datetime value based on arguments", "code" => "SELECT TIMESTAMP('2026-02-11') AS res;", "Link" => "db.php?func=TIMESTAMP"],
        ["name" => "TO_DAYS", "desc" => "Returns the number of days from year 0 to a date", "code" => "SELECT TO_DAYS(hire_date) AS res FROM employees;", "Link" => "db.php?func=TO_DAYS"],
        ["name" => "WEEK", "desc" => "Returns the week number for a given date", "code" => "SELECT WEEK(hire_date) AS res FROM employees;", "Link" => "db.php?func=WEEK"],
        ["name" => "WEEKDAY", "desc" => "Returns the weekday index for a given date", "code" => "SELECT WEEKDAY(hire_date) AS res FROM employees;", "Link" => "db.php?func=WEEKDAY"],
        ["name" => "WEEKOFYEAR", "desc" => "Returns the week number for a given date", "code" => "SELECT WEEKOFYEAR(hire_date) AS res FROM employees;", "Link" => "db.php?func=WEEKOFYEAR"],
        ["name" => "YEAR", "desc" => "Returns the year part for a given date", "code" => "SELECT YEAR(hire_date) AS res FROM employees;", "Link" => "db.php?func=YEAR"],
        ["name" => "YEARWEEK", "desc" => "Returns the year and week number for a given date", "code" => "SELECT YEARWEEK(hire_date) AS res FROM employees;", "Link" => "db.php?func=YEARWEEK"]
    ];

    $advancedRows = [
        ["name" => "BIN", "desc" => "Returns a binary representation of a number", "code" => "SELECT BIN(12) AS res;", "Link" => "db.php?func=BIN"],
        ["name" => "BINARY", "desc" => "Converts a value to a binary string", "code" => "SELECT BINARY 'Hello' AS res;", "Link" => "db.php?func=BINARY"],
        ["name" => "CASE", "desc" => "Goes through conditions and returns a value when the first condition is met", "code" => "SELECT first_name, CASE WHEN salary > 70000 THEN 'High' ELSE 'Low' END AS res FROM employees;", "Link" => "db.php?func=CASE"],
        ["name" => "CAST", "desc" => "Converts a value from one datatype to another", "code" => "SELECT CAST('2026-02-11' AS DATETIME) AS res;", "Link" => "db.php?func=CAST"],
        ["name" => "COALESCE", "desc" => "Returns the first non-null value in a list", "code" => "SELECT COALESCE(NULL, 'Found It', 1) AS res;", "Link" => "db.php?func=COALESCE"],
        ["name" => "CONNECTION_ID", "desc" => "Returns the unique connection ID for the current connection", "code" => "SELECT CONNECTION_ID() AS res;", "Link" => "db.php?func=CONNECTION_ID"],
        ["name" => "CONV", "desc" => "Converts a number from one numeric base system to another", "code" => "SELECT CONV(12, 10, 2) AS res;", "Link" => "db.php?func=CONV"],
        ["name" => "CONVERT", "desc" => "Converts a value into a specified datatype or character set", "code" => "SELECT CONVERT('2026-02-11', DATE) AS res;", "Link" => "db.php?func=CONVERT"],
        ["name" => "CURRENT_USER", "desc" => "Returns the user name and host name for the current account", "code" => "SELECT CURRENT_USER() AS res;", "Link" => "db.php?func=CURRENT_USER"],
        ["name" => "DATABASE", "desc" => "Returns the name of the current database", "code" => "SELECT DATABASE() AS res;", "Link" => "db.php?func=DATABASE"],
        ["name" => "IF", "desc" => "Returns a value if a condition is TRUE, or another value if a condition is FALSE", "code" => "SELECT first_name, IF(salary > 70000, 'Senior', 'Junior') AS res FROM employees;", "Link" => "db.php?func=IF"],
        ["name" => "IFNULL", "desc" => "Returns a specified value if the expression is NULL", "code" => "SELECT IFNULL(NULL, 'Value is Null') AS res;", "Link" => "db.php?func=IFNULL"],
        ["name" => "ISNULL", "desc" => "Returns 1 if the expression is NULL, otherwise 0", "code" => "SELECT ISNULL(NULL) AS res;", "Link" => "db.php?func=ISNULL"],
        ["name" => "LAST_INSERT_ID", "desc" => "Returns the AUTO_INCREMENT id of the last row that has been inserted or updated", "code" => "SELECT LAST_INSERT_ID() AS res;", "Link" => "db.php?func=LAST_INSERT_ID"],
        ["name" => "NULLIF", "desc" => "Compares two expressions and returns NULL if they are equal", "code" => "SELECT NULLIF(25, 25) AS res;", "Link" => "db.php?func=NULLIF"],
        ["name" => "SESSION_USER", "desc" => "Returns the current user name and host name", "code" => "SELECT SESSION_USER() AS res;", "Link" => "db.php?func=SESSION_USER"],
        ["name" => "SYSTEM_USER", "desc" => "Returns the current user name and host name", "code" => "SELECT SYSTEM_USER() AS res;", "Link" => "db.php?func=SYSTEM_USER"],
        ["name" => "USER", "desc" => "Returns the current user name and host name", "code" => "SELECT USER() AS res;", "Link" => "db.php?func=USER"],
        ["name" => "VERSION", "desc" => "Returns the version of the MySQL database", "code" => "SELECT VERSION() AS res;", "Link" => "db.php?func=VERSION"]
    ];
    
    function renderTable($title, $rows) {
        echo "<h3>" . htmlspecialchars($title) . "</h3>";
        echo "<table>
                <thead>
                    <tr>
                        <th class='col-name'>SQL Function</th>
                        <th class='col-desc'>Description</th>    
                        <th class='col-code'>Example Code</th>
                        <th class='col-link'>Action</th>
                    </tr>
                </thead>
                <tbody>";
        foreach ($rows as $r) {
            echo "<tr>
                    <td><strong>" . htmlspecialchars($r["name"]) . "()</strong></td>
                    <td>" . htmlspecialchars($r["desc"]) . "</td>
                    <td><pre>" . htmlspecialchars($r["code"]) . "</pre></td>
                    <td><a href='" . htmlspecialchars($r["Link"]) . "' target='_blank'>View Output</a></td>
                  </tr>";
        }
        echo "</tbody></table>";
    }

    renderTable("String Functions", $stringRows);
    renderTable("Numeric Functions", $numericRows);
    renderTable("Date Functions", $dateRows);
    renderTable("Advanced Functions", $advancedRows);
    ?>

</body>
</html>