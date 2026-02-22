<?php
require_once __DIR__ . "/../config/database.php";

class Product
{
    public static function all(): array
    {
        $conn = getDbConnection();

        $sql = "SELECT ProductNo, Name, Type FROM products ORDER BY ProductNo";
        $result = $conn->query($sql);

        $rows = [];
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $rows[] = $row;
            }
        }

        $conn->close();
        return $rows;
    }
}
