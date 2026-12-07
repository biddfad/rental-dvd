"""
Test Suite Komprehensif Sistem Informasi Rental DVD
Level 1: Syntax Smoke Test (php -l pada seluruh berkas)
Level 2: Unit Test Logika RBAC, Kalkulasi Denda, dan Password Hashing
Level 3: Integration Test Skema Database dan Seed Data
Level 4: RBAC Invariant Security Test
"""

import os
import sys
import subprocess
import json

PHP_BIN = r"C:\xampp\php\php.exe"
BASE_DIR = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))

passed_count = 0
total_count = 0

def assert_test(name, condition, details=""):
    global passed_count, total_count
    total_count += 1
    if condition:
        passed_count += 1
        print(f"[PASS] {name}")
    else:
        print(f"[FAIL] {name} - Detail: {details}")

print("=== MEMULAI TEST SUITE UNIVERSAL RENTAL DVD ===\n")

# LEVEL 1: SYNTAX SMOKE TEST
print("--- LEVEL 1: SYNTAX SMOKE TESTING (php -l) ---")
php_files = []
for root, dirs, files in os.walk(BASE_DIR):
    if "tests" in root:
        continue
    for f in files:
        if f.endswith(".php"):
            php_files.append(os.path.join(root, f))

for pf in php_files:
    rel_path = os.path.relpath(pf, BASE_DIR)
    cmd = [PHP_BIN, "-l", pf]
    res = subprocess.run(cmd, stdout=subprocess.PIPE, stderr=subprocess.PIPE, text=True)
    is_valid = ("No syntax errors detected" in res.stdout)
    assert_test(f"Syntax Check: {rel_path}", is_valid, res.stderr or res.stdout)

# LEVEL 2, 3, & 4: EXECUTE run_tests.php
print("\n--- LEVEL 2, 3, & 4: UNIT, DB INTEGRATION & RBAC RULES ---")
runner_path = os.path.join(BASE_DIR, "tests", "run_tests.php")
res_runner = subprocess.run([PHP_BIN, runner_path], stdout=subprocess.PIPE, stderr=subprocess.PIPE, text=True)

try:
    data = json.loads(res_runner.stdout)
    for test_name, status in data.items():
        assert_test(f"Test Component: {test_name}", status is True, f"Status bernilai: {status}")
except Exception as e:
    assert_test("PHP Test Runner Output Parsing", False, f"Error: {e}, Output: {res_runner.stdout}")

print("\n" + "="*50)
percentage = (passed_count / total_count) * 100 if total_count > 0 else 0
print(f"HASIL AKHIR: {passed_count} / {total_count} PENGUJIAN LULUS ({percentage:.1f}%)")
print("="*50)

if passed_count == total_count and total_count > 0:
    sys.exit(0)
else:
    sys.exit(1)
