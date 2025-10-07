<?php
// File: test_age.php
require_once "Validator.php";

//Test Case 1: Umur valid
try {
    $result = validateAge(25);
    echo "PASS: Umur 25 diterima\n";
} catch (Exception $e) {
    echo "FAIL: Umur 25 tidak diterima. Error: ". $e -> getMessage () . "\n";
}

//Test Case 3: Umur negatif
try {
    $result = validateAge(-5);
    echo "PASS: Umur -5 seharusnya ditolak\n";
} catch (Exception $e) {
    echo "FAIL: Umur -5 tidak diterima. Error: ". $e -> getMessage () . "\n";
}