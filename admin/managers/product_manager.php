<?php

include_once('database_manager.php');
include_once('utils/date_utils.php');

function getProductSummary() {
    $sql = "SELECT COUNT(*) AS TOTAL, COUNT(IF(PRODUCT_STATUS=1,1,null)) AS ACTIVE FROM product_master";
    return getDataFromQuery($sql);
}

/**
 * 
 * @param type $filter should be 1/0
 * @param type $limit null or number
 * @param type $count number
 * @return 2d  array
 */
function getProductsByFilterAndLimit($filter, $limit, $count) {
    $sql = "SELECT * FROM " . getProductTableName();
    $filter != "null" ? $sql .= " WHERE PRODUCT_STATUS = " . (int) $filter . " ORDER BY PRODUCT_MASTER_ID DESC" : $sql .= " ORDER BY PRODUCT_MASTER_ID DESC";
    $limit != "null" ? $sql .= " LIMIT " . (int) $limit . "," . (int) $count : "";
    return getDatasFromQuery($sql);
}

function getProductsByCategory($categoryId) {
    $sql = "SELECT * FROM " . getProductTableName() . " WHERE CATEGORY_MASTER_ID = ?";
    return getDatasFromQuery($sql, array((int) $categoryId));
}

function getProductById($productId) {
    $sql = "SELECT * FROM " . getProductTableName() . " WHERE PRODUCT_MASTER_ID = ?";
    return getDataFromQuery($sql, array((int) $productId));
}

function getProductsByMutipleId($productIdArray) {
    $sql = "SELECT * FROM " . getProductTableName() . " WHERE ";
    for ($i = 0; $i < sizeof($productIdArray); $i++) {
        $sql .= "PRODUCT_MASTER_ID = " . (int) $productIdArray[$i];
        if (($i + 1) != sizeof($productIdArray)) {
            $sql .= " OR ";
        }
    }
    return getDatasFromQuery($sql);
}

function doesProductNameExist($productName, $exceptionId) {
    $sql = "SELECT * FROM " . getProductTableName() . " WHERE PRODUCT_NAME = ?";
    $params = array($productName);
    if ($exceptionId != "null") {
        $sql .= " AND PRODUCT_MASTER_ID != ?";
        $params[] = (int) $exceptionId;
    }
    $product = getDataFromQuery($sql, $params);
    if (sizeof($product) > 0) {
        return true;
    }
    return false;
}

function addProduct($productName, $productImage, $perfectFor, $grossWeight,
        $netWeight, $totalAmount, $finalAmount, $deliveryTime, $productStatus, $createdBy, $categoryId) {
    global $timestamp_format;
    $date = getCurrentDate($timestamp_format);
    $sql = "INSERT INTO " . getProductTableName() . " (PRODUCT_NAME,PRODUCT_IMAGE,PERFECT_FOR,GROSS_WEIGHT,NET_WEIGHT,"
            . "TOTAL_AMOUNT,FINAL_AMOUNT,DELIVERY_TIME,PRODUCT_STATUS,PRODUCT_CREATED_DATE,PRODUCT_CREATED_BY,"
            . "CATEGORY_MASTER_ID) "
            . "VALUES(?,?,?,?,?,?,?,?,?,?,?,?)";
    return insert($sql, array($productName, $productImage, $perfectFor, $grossWeight, $netWeight, $totalAmount,
        $finalAmount, $deliveryTime, (int) $productStatus, $date, (int) $createdBy, (int) $categoryId));
}

function updateProduct($productName, $productImage, $categoryId, $perfectFor, $grossWeight, $netWeight, $totalAmount,
        $finalAmount, $deliveryTime, $productStatus, $productId) {
    $sql = "UPDATE " . getProductTableName() . " SET "
            . "PRODUCT_NAME = ?, "
            . "PRODUCT_IMAGE = ?, "
            . "CATEGORY_MASTER_ID = ?, "
            . "PERFECT_FOR = ?, "
            . "GROSS_WEIGHT = ?, "
            . "NET_WEIGHT = ?, "
            . "TOTAL_AMOUNT = ?, "
            . "FINAL_AMOUNT = ?, "
            . "DELIVERY_TIME = ?, "
            . "PRODUCT_STATUS = ? "
            . "WHERE PRODUCT_MASTER_ID = ?";
    return update($sql, array($productName, $productImage, (int) $categoryId, $perfectFor, $grossWeight, $netWeight,
        $totalAmount, $finalAmount, $deliveryTime, (int) $productStatus, (int) $productId));
}

function deleteProductByCategoryId($categoryId) {
    $sql = "DELETE FROM " . getProductTableName() . " WHERE CATEGORY_MASTER_ID = ?";
    return delete($sql, array((int) $categoryId));
}

function deleteProduct($productId) {
    $sql = "DELETE FROM " . getProductTableName() . " WHERE PRODUCT_MASTER_ID = ?";
    return delete($sql, array((int) $productId));
}

function getNewProductFileName($date, $extension, $num) {
    global $timestamp_format;
    global $time_name;
    if ($num == 0) {
        $newName = changeFormat($date, $timestamp_format, $time_name) . "." . $extension;
    } else {
        $newName = changeFormat($date, $timestamp_format, $time_name) . "_" . $num . "." . $extension;
    }
    if (doesProductFileNameExist($newName)) {
        return getNewProductFileName($date, $extension, $num + 1);
    } else {
        return $newName;
    }
}

function doesProductFileNameExist($newName) {
    $path = "../img/products/" . $newName;
    if (file_exists($path)) {
        return true;
    } else {
        return false;
    }
}

?>