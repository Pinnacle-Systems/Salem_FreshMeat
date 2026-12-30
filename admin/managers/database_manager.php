<?php

include_once('configuration/config.php');

// Failed queries return false (and are logged) instead of throwing.
mysqli_report(MYSQLI_REPORT_OFF);

function createConnection() {
    global $host, $uname, $pass, $data_base;
    static $conn = null;
    if ($conn === null) {
        $conn = new mysqli($host, $uname, $pass, $data_base);
        if ($conn->connect_error) {
            error_log("Database connection failed: " . $conn->connect_error);
            http_response_code(500);
            die("Sorry, the site is temporarily unavailable.");
        }
        $conn->set_charset("utf8mb4");
    }
    return $conn;
}

/**
 * Runs a query as a prepared statement. Put a ? in $sql for every value and
 * pass the values in $params. Never join user input into $sql.
 */
function runQuery($sql, $params) {
    $conn = createConnection();
    $stmt = $conn->prepare($sql);
    if ($stmt === false) {
        error_log("Query failed: " . $conn->error);
        return false;
    }
    if (sizeof($params) > 0) {
        $stmt->bind_param(str_repeat("s", sizeof($params)), ...$params);
    }
    if (!$stmt->execute()) {
        error_log("Query failed: " . $stmt->error);
        return false;
    }
    $result = $stmt->get_result();
    return $result === false ? true : $result;
}

function closeConnection() {
    mysql_close($conn);
}

function insert($sql, $params = array()) {
    return runQuery($sql, $params);
}

function update($sql, $params = array()) {
    return runQuery($sql, $params);
}

function select($sql, $params = array()) {
    return runQuery($sql, $params);
}

function delete($sql, $params = array()) {
    return runQuery($sql, $params);
}

function getData($sql, $cols) {
    $data = array();
    $result = select($sql);
    if ($row = $result->fetch_assoc()) {
        for ($i = 0; $i < sizeof($cols); $i++) {
            $data[$cols[$i][0]] = $row[$cols[$i][1]];
        }
    }
    return $data;
}

function getDataFromQuery($sql, $params = array()) {
    $fields = array();
    $data = array();
    $result = select($sql, $params);
    if ($result === false) {
        return array();
    }
    $i = 0;
    while ($i < mysqli_num_fields($result)) {
        $field = mysqli_fetch_field_direct($result, $i);
        $fields[$i] = $field->name;
        $i++;
    }
    if ($row = $result->fetch_assoc()) {
        for ($i = 0; $i < sizeof($fields); $i++) {
            $data[$fields[$i]] = $row[$fields[$i]];
        }
    }
    return $data;
}

function getDatas($sql, $cols) {
    $datas = array();
    $result = select($sql);
    $j = 0;
    while ($row = $result->fetch_assoc()) {
        $datas[$j] = array();
        for ($i = 0; $i < sizeof($cols); $i++) {
            $datas[$j][$cols[$i][0]] = $row[$cols[$i][1]];
        }
        $j++;
    }
    return $datas;
}

function getDatasFromQuery($sql, $params = array()) {
    $fields = array();
    $datas = array();
    $result = select($sql, $params);
    if ($result === false) {
        return array();
    }
    $i = 0;
    while ($i < mysqli_num_fields($result)) {
        $field = mysqli_fetch_field_direct($result, $i);
        $fields[$i] = $field->name;
        $i++;
    }
    $j = 0;
    while ($row = $result->fetch_assoc()) {
        $datas[$j] = array();
        for ($i = 0; $i < sizeof($fields); $i++) {
            $datas[$j][$fields[$i]] = $row[$fields[$i]];
        }
        $j++;
    }
    return $datas;
}

?>