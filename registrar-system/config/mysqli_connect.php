<?php
$host = "localhost";
$username = "jmmc290";
$password = "StructureReleaseBungee";
$dbname = "jmmc290ict301";

$dbc = new mysqli($host, $username, $password, $dbname);

if ($dbc->connect_error) {
    die("Connection failed: " . $dbc->connect_error);
}

if (!$dbc->set_charset("utf8mb4")) {
    die("Error setting connection charset: " . $dbc->error);
}

if (!function_exists('resolve_existing_table_name')) {
    function resolve_existing_table_name(mysqli $dbc, array $candidates): ?string {
        foreach ($candidates as $candidate_table_name) {
            if (!is_string($candidate_table_name) || $candidate_table_name === '') {
                continue;
            }

            $safe_table_name = str_replace('`', '``', $candidate_table_name);

            try {
                $dbc->query("SELECT 1 FROM `{$safe_table_name}` LIMIT 1");
                return $candidate_table_name;
            } catch (mysqli_sql_exception $e) {
                continue;
            }
        }

        return null;
    }
}

if (!function_exists('get_enrollment_table_name')) {
    function get_enrollment_table_name(mysqli $dbc): string {
        return 'enrollment';
    }
}

if (!function_exists('get_grade_parent_enrollment_table_name')) {
    function get_grade_parent_enrollment_table_name(mysqli $dbc): string {
        try {
            $foreign_key_result = $dbc->query("SELECT referenced_table_name
                FROM information_schema.KEY_COLUMN_USAGE
                WHERE table_schema = DATABASE()
                  AND table_name = 'Grade'
                  AND column_name = 'enrollment_id'
                  AND referenced_table_name IS NOT NULL
                LIMIT 1");

            if ($foreign_key_result) {
                $foreign_key_row = $foreign_key_result->fetch_assoc();
                if ($foreign_key_row && !empty($foreign_key_row['referenced_table_name'])) {
                    return $foreign_key_row['referenced_table_name'];
                }
            }
        } catch (mysqli_sql_exception $e) {
        }

        return get_enrollment_table_name($dbc);
    }
}
?>