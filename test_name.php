<?php
// File: test_name.php
require_once "Validator.php";

//Test Case 1: Nama Harus Huruf
try {
    $result = validateName("Sinta Walida");
    echo "PASS: Nama sudah benar\n";
} catch (Exception $e) {
    echo "FAIL: Nama harus huruf. Error: ". $e -> getMessage () . "\n";
}

//Test Case 2: Nama Denagn angka
try {
    $result = validateName(1212);
    echo "PASS: Nama sudah benar\n";
} catch (Exception $e) {
    echo "FAIL: Nama tidak boleh angka. Error: ". $e -> getMessage () . "\n";
}

//Test Case 1: Nama Harus Huruf
try {
    $result = validateName("");
    echo "PASS: Nama sudah benar\n";
} catch (Exception $e) {
    echo "FAIL: Nama tidak boleh kosong. Error: ". $e -> getMessage () . "\n";
}