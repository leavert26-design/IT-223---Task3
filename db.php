<?php
$conn = new mysqli("localhost", "root", "", "it223_db");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$func = $_GET['func'] ?? '';

$queries = [
    "ASCII"            => "SELECT CustomerName AS 'Customer Name', ASCII(CustomerName) AS 'Result' FROM customers LIMIT 10",
    "CHAR_LENGTH"      => "SELECT CustomerName AS 'Customer Name', CHAR_LENGTH(CustomerName) AS 'Result' FROM customers LIMIT 10",
    "CHARACTER_LENGTH" => "SELECT CustomerName AS 'Customer Name', CHARACTER_LENGTH(CustomerName) AS 'Result' FROM customers LIMIT 10",
    "CONCAT"           => "SELECT CustomerName AS 'Customer Name', CONCAT(CustomerName, ' from ', City) AS 'Result' FROM customers LIMIT 10",
    "CONCAT_WS"        => "SELECT CustomerName AS 'Customer Name', CONCAT_WS(' - ', CustomerName, City, Country) AS 'Result' FROM customers LIMIT 10",
    "FIELD"            => "SELECT CustomerName AS 'Customer Name', FIELD(CustomerName, 'Felix Victor', 'Gian Bayacag') AS 'Result' FROM customers LIMIT 10",
    "FIND_IN_SET"      => "SELECT CustomerName AS 'Customer Name', FIND_IN_SET('Felix', REPLACE(CustomerName, ' ', ',')) AS 'Result' FROM customers LIMIT 10",
    "FORMAT"           => "SELECT CustomerName AS 'Customer Name', FORMAT(CustomerID, 2) AS 'Result' FROM customers LIMIT 10",
    "INSERT"           => "SELECT CustomerName AS 'Customer Name', INSERT(CustomerName, 1, 5, 'User') AS 'Result' FROM customers LIMIT 10",
    "INSTR"            => "SELECT CustomerName AS 'Customer Name', INSTR(CustomerName, 'a') AS 'Result' FROM customers LIMIT 10",
    "LCASE"            => "SELECT CustomerName AS 'Customer Name', LCASE(CustomerName) AS 'Result' FROM customers LIMIT 10",
    "LEFT"             => "SELECT CustomerName AS 'Customer Name', LEFT(CustomerName, 5) AS 'Result' FROM customers LIMIT 10",
    "LENGTH"           => "SELECT CustomerName AS 'Customer Name', LENGTH(CustomerName) AS 'Result' FROM customers LIMIT 10",
    "LOCATE"           => "SELECT CustomerName AS 'Customer Name', LOCATE('a', CustomerName) AS 'Result' FROM customers LIMIT 10",
    "LOWER"            => "SELECT CustomerName AS 'Customer Name', LOWER(CustomerName) AS 'Result' FROM customers LIMIT 10",
    "LPAD"             => "SELECT CustomerName AS 'Customer Name', LPAD(CustomerName, 25, '.') AS 'Result' FROM customers LIMIT 10",
    "LTRIM"            => "SELECT CustomerName AS 'Customer Name', LTRIM(CustomerName) AS 'Result' FROM customers LIMIT 10",
    "MID"              => "SELECT CustomerName AS 'Customer Name', MID(CustomerName, 2, 5) AS 'Result' FROM customers LIMIT 10",
    "POSITION"         => "SELECT CustomerName AS 'Customer Name', POSITION('a' IN CustomerName) AS 'Result' FROM customers LIMIT 10",
    "REPEAT"           => "SELECT CustomerName AS 'Customer Name', REPEAT(City, 2) AS 'Result' FROM customers LIMIT 10",
    "REPLACE"          => "SELECT CustomerName AS 'Customer Name', REPLACE(CustomerName, 'i', '1') AS 'Result' FROM customers LIMIT 10",
    "REVERSE"          => "SELECT CustomerName AS 'Customer Name', REVERSE(CustomerName) AS 'Result' FROM customers LIMIT 10",
    "RIGHT"            => "SELECT CustomerName AS 'Customer Name', RIGHT(CustomerName, 5) AS 'Result' FROM customers LIMIT 10",
    "RPAD"             => "SELECT CustomerName AS 'Customer Name', RPAD(CustomerName, 25, '.') AS 'Result' FROM customers LIMIT 10",
    "RTRIM"            => "SELECT CustomerName AS 'Customer Name', RTRIM(CustomerName) AS 'Result' FROM customers LIMIT 10",
    "SPACE"            => "SELECT CustomerName AS 'Customer Name', CONCAT(CustomerName, SPACE(10), City) AS 'Result' FROM customers LIMIT 10",
    "STRCMP"           => "SELECT CustomerName AS 'Customer Name', STRCMP(CustomerName, 'Felix Victor') AS 'Result' FROM customers LIMIT 10",
    "SUBSTR"           => "SELECT CustomerName AS 'Customer Name', SUBSTR(CustomerName, 1, 4) AS 'Result' FROM customers LIMIT 10",
    "SUBSTRING"        => "SELECT CustomerName AS 'Customer Name', SUBSTRING(CustomerName, 1, 4) AS 'Result' FROM customers LIMIT 10",
    "SUBSTRING_INDEX"  => "SELECT CustomerName AS 'Customer Name', SUBSTRING_INDEX(CustomerName, ' ', 1) AS 'Result' FROM customers LIMIT 10",
    "TRIM"             => "SELECT CustomerName AS 'Customer Name', TRIM(CustomerName) AS 'Result' FROM customers LIMIT 10",
    "UCASE"            => "SELECT CustomerName AS 'Customer Name', UCASE(CustomerName) AS 'Result' FROM customers LIMIT 10",
    "UPPER"            => "SELECT CustomerName AS 'Customer Name', UPPER(CustomerName) AS 'Result' FROM customers LIMIT 10",

    "ABS"      => "SELECT 'Static Value' AS 'Customer Name', ABS(-243.5) AS 'Result'",
    "ACOS"     => "SELECT 'Static Value' AS 'Customer Name', ACOS(0.25) AS 'Result'",
    "ASIN"     => "SELECT 'Static Value' AS 'Customer Name', ASIN(0.25) AS 'Result'",
    "ATAN"     => "SELECT 'Static Value' AS 'Customer Name', ATAN(2.5) AS 'Result'",
    "ATAN2"    => "SELECT 'Static Value' AS 'Customer Name', ATAN2(0.50, 1) AS 'Result'",
    "AVG"      => "SELECT 'Average Salary' AS 'Customer Name', AVG(salary) AS 'Result' FROM employees",
    "CEIL"     => "SELECT 'Round Up' AS 'Customer Name', CEIL(25.75) AS 'Result'",
    "CEILING"  => "SELECT 'Round Up' AS 'Customer Name', CEILING(25.75) AS 'Result'",
    "COS"      => "SELECT 'Static Value' AS 'Customer Name', COS(2) AS 'Result'",
    "COT"      => "SELECT 'Static Value' AS 'Customer Name', COT(6) AS 'Result'",
    "COUNT"    => "SELECT 'Total Employees' AS 'Customer Name', COUNT(id) AS 'Result' FROM employees",
    "DEGREES"  => "SELECT 'Conversion' AS 'Customer Name', DEGREES(1.5) AS 'Result'",
    "DIV"      => "SELECT 'Division' AS 'Customer Name', 10 DIV 5 AS 'Result'",
    "EXP"      => "SELECT 'Exponential' AS 'Customer Name', EXP(1) AS 'Result'",
    "FLOOR"    => "SELECT 'Round Down' AS 'Customer Name', FLOOR(25.75) AS 'Result'",
    "GREATEST" => "SELECT 'Greatest List' AS 'Customer Name', GREATEST(3, 12, 34, 8, 25) AS 'Result'",
    "LEAST"    => "SELECT 'Least List' AS 'Customer Name', LEAST(3, 12, 34, 8, 25) AS 'Result'",
    "LN"       => "SELECT 'Natural Log' AS 'Customer Name', LN(2) AS 'Result'",
    "LOG"      => "SELECT 'Logarithm' AS 'Customer Name', LOG(2, 10) AS 'Result'",
    "LOG10"    => "SELECT 'Base 10 Log' AS 'Customer Name', LOG10(2) AS 'Result'",
    "LOG2"     => "SELECT 'Base 2 Log' AS 'Customer Name', LOG2(6) AS 'Result'",
    "MAX"      => "SELECT 'Max Salary' AS 'Customer Name', MAX(salary) AS 'Result' FROM employees",
    "MIN"      => "SELECT 'Min Salary' AS 'Customer Name', MIN(salary) AS 'Result' FROM employees",
    "MOD"      => "SELECT 'Remainder' AS 'Customer Name', MOD(18, 4) AS 'Result'",
    "PI"       => "SELECT 'Mathematical Constant' AS 'Customer Name', PI() AS 'Result'",
    "POW"      => "SELECT 'Power' AS 'Customer Name', POW(4, 2) AS 'Result'",
    "POWER"    => "SELECT 'Power' AS 'Customer Name', POWER(4, 2) AS 'Result'",
    "RADIANS"  => "SELECT 'Conversion' AS 'Customer Name', RADIANS(180) AS 'Result'",
    "RAND"     => "SELECT 'Random' AS 'Customer Name', RAND() AS 'Result'",
    "ROUND"    => "SELECT 'Rounding' AS 'Customer Name', ROUND(135.375, 2) AS 'Result'",
    "SIGN"     => "SELECT 'Value Sign' AS 'Customer Name', SIGN(255.5) AS 'Result'",
    "SIN"      => "SELECT 'Trigonometry' AS 'Customer Name', SIN(2) AS 'Result'",
    "SQRT"     => "SELECT 'Square Root' AS 'Customer Name', SQRT(64) AS 'Result'",
    "SUM"      => "SELECT 'Total Payroll' AS 'Customer Name', SUM(salary) AS 'Result' FROM employees",
    "TAN"      => "SELECT 'Trigonometry' AS 'Customer Name', TAN(1.75) AS 'Result'",
    "TRUNCATE" => "SELECT 'Truncate' AS 'Customer Name', TRUNCATE(135.375, 2) AS 'Result'",

    "ADDDATE"           => "SELECT first_name AS 'Customer Name', ADDDATE(hire_date, INTERVAL 10 DAY) AS 'Result' FROM employees LIMIT 10",
    "ADDTIME"           => "SELECT 'Time Add' AS 'Customer Name', ADDTIME('2026-02-11 10:00:00', '05:00:00') AS 'Result'",
    "CURDATE"           => "SELECT 'System Date' AS 'Customer Name', CURDATE() AS 'Result'",
    "CURRENT_DATE"      => "SELECT 'System Date' AS 'Customer Name', CURRENT_DATE() AS 'Result'",
    "CURRENT_TIME"      => "SELECT 'System Time' AS 'Customer Name', CURRENT_TIME() AS 'Result'",
    "CURRENT_TIMESTAMP" => "SELECT 'System TS' AS 'Customer Name', CURRENT_TIMESTAMP() AS 'Result'",
    "CURTIME"           => "SELECT 'System Time' AS 'Customer Name', CURTIME() AS 'Result'",
    "DATE"              => "SELECT 'Date Part' AS 'Customer Name', DATE(NOW()) AS 'Result'",
    "DATEDIFF"          => "SELECT 'Days Between' AS 'Customer Name', DATEDIFF('2026-02-20', '2026-02-11') AS 'Result'",
    "DATE_ADD"          => "SELECT 'Date Add' AS 'Customer Name', DATE_ADD(NOW(), INTERVAL 1 MONTH) AS 'Result'",
    "DATE_FORMAT"       => "SELECT first_name AS 'Customer Name', DATE_FORMAT(hire_date, '%W %M %Y') AS 'Result' FROM employees LIMIT 10",
    "DATE_SUB"          => "SELECT 'Date Sub' AS 'Customer Name', DATE_SUB(NOW(), INTERVAL 1 YEAR) AS 'Result'",
    "DAY"               => "SELECT first_name AS 'Customer Name', DAY(hire_date) AS 'Result' FROM employees LIMIT 10",
    "DAYNAME"           => "SELECT first_name AS 'Customer Name', DAYNAME(hire_date) AS 'Result' FROM employees LIMIT 10",
    "DAYOFMONTH"        => "SELECT first_name AS 'Customer Name', DAYOFMONTH(hire_date) AS 'Result' FROM employees LIMIT 10",
    "DAYOFWEEK"         => "SELECT first_name AS 'Customer Name', DAYOFWEEK(hire_date) AS 'Result' FROM employees LIMIT 10",
    "DAYOFYEAR"         => "SELECT first_name AS 'Customer Name', DAYOFYEAR(hire_date) AS 'Result' FROM employees LIMIT 10",
    "EXTRACT"           => "SELECT first_name AS 'Customer Name', EXTRACT(YEAR FROM hire_date) AS 'Result' FROM employees LIMIT 10",
    "FROM_DAYS"         => "SELECT 'Days to Date' AS 'Customer Name', FROM_DAYS(738927) AS 'Result'",
    "HOUR"              => "SELECT 'Hour Part' AS 'Customer Name', HOUR(NOW()) AS 'Result'",
    "LAST_DAY"          => "SELECT first_name AS 'Customer Name', LAST_DAY(hire_date) AS 'Result' FROM employees LIMIT 10",
    "LOCALTIME"         => "SELECT 'Local' AS 'Customer Name', LOCALTIME() AS 'Result'",
    "LOCALTIMESTAMP"    => "SELECT 'Local TS' AS 'Customer Name', LOCALTIMESTAMP() AS 'Result'",
    "MAKEDATE"          => "SELECT 'Make Date' AS 'Customer Name', MAKEDATE(2026, 42) AS 'Result'",
    "MAKETIME"          => "SELECT 'Make Time' AS 'Customer Name', MAKETIME(12, 49, 30) AS 'Result'",
    "MICROSECOND"       => "SELECT 'Micro' AS 'Customer Name', MICROSECOND('12:00:00.123456') AS 'Result'",
    "MINUTE"            => "SELECT 'Min' AS 'Customer Name', MINUTE(NOW()) AS 'Result'",
    "MONTH"             => "SELECT first_name AS 'Customer Name', MONTH(hire_date) AS 'Result' FROM employees LIMIT 10",
    "MONTHNAME"         => "SELECT first_name AS 'Customer Name', MONTHNAME(hire_date) AS 'Result' FROM employees LIMIT 10",
    "NOW"               => "SELECT 'Now' AS 'Customer Name', NOW() AS 'Result'",
    "PERIOD_ADD"        => "SELECT 'Add Month' AS 'Customer Name', PERIOD_ADD(202602, 5) AS 'Result'",
    "PERIOD_DIFF"       => "SELECT 'Diff Month' AS 'Customer Name', PERIOD_DIFF(202612, 202602) AS 'Result'",
    "QUARTER"           => "SELECT first_name AS 'Customer Name', QUARTER(hire_date) AS 'Result' FROM employees LIMIT 10",
    "SECOND"            => "SELECT 'Sec' AS 'Customer Name', SECOND(NOW()) AS 'Result'",
    "SEC_TO_TIME"       => "SELECT 'To Time' AS 'Customer Name', SEC_TO_TIME(3600) AS 'Result'",
    "STR_TO_DATE"       => "SELECT 'From String' AS 'Customer Name', STR_TO_DATE('11,02,2026', '%d,%m,%Y') AS 'Result'",
    "SUBDATE"           => "SELECT first_name AS 'Customer Name', SUBDATE(hire_date, INTERVAL 1 MONTH) AS 'Result' FROM employees LIMIT 10",
    "SUBTIME"           => "SELECT 'Sub' AS 'Customer Name', SUBTIME('12:00:00', '01:00:00') AS 'Result'",
    "SYSDATE"           => "SELECT 'System' AS 'Customer Name', SYSDATE() AS 'Result'",
    "TIME"              => "SELECT 'Time Part' AS 'Customer Name', TIME(NOW()) AS 'Result'",
    "TIME_FORMAT"       => "SELECT 'Format' AS 'Customer Name', TIME_FORMAT(CURTIME(), '%h:%i %p') AS 'Result'",
    "TIME_TO_SEC"       => "SELECT 'To Sec' AS 'Customer Name', TIME_TO_SEC(CURTIME()) AS 'Result'",
    "TIMEDIFF"          => "SELECT 'Diff' AS 'Customer Name', TIMEDIFF('15:00:00', '12:30:00') AS 'Result'",
    "TIMESTAMP"         => "SELECT 'TS' AS 'Customer Name', TIMESTAMP(CURDATE()) AS 'Result'",
    "TO_DAYS"           => "SELECT first_name AS 'Customer Name', TO_DAYS(hire_date) AS 'Result' FROM employees LIMIT 10",
    "WEEK"              => "SELECT first_name AS 'Customer Name', WEEK(hire_date) AS 'Result' FROM employees LIMIT 10",
    "WEEKDAY"           => "SELECT first_name AS 'Customer Name', WEEKDAY(hire_date) AS 'Result' FROM employees LIMIT 10",
    "WEEKOFYEAR"        => "SELECT first_name AS 'Customer Name', WEEKOFYEAR(hire_date) AS 'Result' FROM employees LIMIT 10",
    "YEAR"              => "SELECT first_name AS 'Customer Name', YEAR(hire_date) AS 'Result' FROM employees LIMIT 10",
    "YEARWEEK"          => "SELECT first_name AS 'Customer Name', YEARWEEK(hire_date) AS 'Result' FROM employees LIMIT 10",

    "BIN"            => "SELECT 'Decimal 12' AS 'Customer Name', BIN(12) AS 'Result'",
    "BINARY"         => "SELECT 'String' AS 'Customer Name', BINARY 'Hello' AS 'Result'",
    "CASE"           => "SELECT first_name AS 'Customer Name', CASE WHEN salary > 70000 THEN 'High Paid' ELSE 'Regular' END AS 'Result' FROM employees LIMIT 10",
    "CAST"           => "SELECT 'To Date' AS 'Customer Name', CAST('2026-02-11' AS DATETIME) AS 'Result'",
    "COALESCE"       => "SELECT 'First Valid' AS 'Customer Name', COALESCE(NULL, NULL, 'Found Me', '1') AS 'Result'",
    "CONNECTION_ID"  => "SELECT 'Active Thread' AS 'Customer Name', CONNECTION_ID() AS 'Result'",
    "CONV"           => "SELECT 'Base 10 to 2' AS 'Customer Name', CONV(12, 10, 2) AS 'Result'",
    "CONVERT"        => "SELECT 'To Date' AS 'Customer Name', CONVERT('2026-02-11', DATE) AS 'Result'",
    "CURRENT_USER"   => "SELECT 'Auth User' AS 'Customer Name', CURRENT_USER() AS 'Result'",
    "DATABASE"       => "SELECT 'Active DB' AS 'Customer Name', DATABASE() AS 'Result'",
    "IF"             => "SELECT first_name AS 'Customer Name', IF(salary > 70000, 'Senior', 'Junior') AS 'Result' FROM employees LIMIT 10",
    "IFNULL"         => "SELECT 'Null Test' AS 'Customer Name', IFNULL(NULL, 'Alternative') AS 'Result'",
    "ISNULL"         => "SELECT 'Null Check' AS 'Customer Name', ISNULL(NULL) AS 'Result'",
    "LAST_INSERT_ID" => "SELECT 'Last ID' AS 'Customer Name', LAST_INSERT_ID() AS 'Result'",
    "NULLIF"         => "SELECT 'Equal Check' AS 'Customer Name', NULLIF(10, 10) AS 'Result'",
    "SESSION_USER"   => "SELECT 'Session' AS 'Customer Name', SESSION_USER() AS 'Result'",
    "SYSTEM_USER"    => "SELECT 'System' AS 'Customer Name', SYSTEM_USER() AS 'Result'",
    "USER"           => "SELECT 'User' AS 'Customer Name', USER() AS 'Result'",
    "VERSION"        => "SELECT 'Engine' AS 'Customer Name', VERSION() AS 'Result'"
];

echo "<html><head><title>SQL Output - IT223</title>
<style>
    body { font-family: sans-serif; background-color: #fff; color: #333; padding: 20px; }
    h1 { border-bottom: 2px solid #333; padding-bottom: 10px; }
    .sql-box { background: #f9f9f9; border: 1px solid #ccc; padding: 10px; font-family: monospace; margin-bottom: 20px; }
    table { width: 100%; border-collapse: collapse; margin-top: 10px; }
    th, td { border: 1px solid #999; padding: 8px; text-align: left; }
    th { background-color: #eee; }
    .result-text { font-weight: bold; }
    .nav-link { display: inline-block; margin-top: 20px; color: #000; }
</style>
</head><body>";

echo "<div class='container'>";

if (array_key_exists($func, $queries)) {
    $sql = $queries[$func];
    $result = $conn->query($sql);

    echo "<h1>Output for: $func()</h1>";
    echo "<div class='sql-container'><span class='sql-label'>SQL Query</span>" . htmlspecialchars($sql) . "</div>";

    if ($result) {
        echo "<table>";
        echo "<thead><tr><th>Context/Identifier</th><th>Function Result</th></tr></thead>";
        echo "<tbody>";

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $keys = array_keys($row);
                $name = $row[$keys[0]] ?? 'N/A';
                $val = $row[$keys[1]] ?? 'NULL';

                echo "<tr>";
                echo "<td>" . htmlspecialchars($name) . "</td>";
                echo "<td class='res-bold'>" . htmlspecialchars($val) . "</td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='2' style='text-align:center;'>No records found in the database.</td></tr>";
        }

        echo "</tbody></table>";
    } else {
        echo "<p style='color:red;'>SQL Error: " . $conn->error . "</p>";
    }
} else {
    echo "<h1>Function Error</h1><p>The requested function <b>" . htmlspecialchars($func) . "</b> is not available in the mapping.</p>";
}

echo "<a href='index.php' class='back-btn'>&larr; Back to Task List</a>";
echo "</div></body></html>";

$conn->close();
?>