<?php
// pages/admin/schedules/index.php — PART B · TASK 1 (your task)
// READ: the list of all working days and hours.
//
// What this page must do:
//   1. Select every schedule with the doctor's name (JOIN doctor_schedules, doctors, users).
//   2. Show the day name (1 = Monday ... 7 = Sunday), start, end and slot length.
//   3. Add an Edit link and a Delete button (POST form with csrf_field()) on each row.
//
// Example to follow: pages/admin/doctors/index.php
require_once __DIR__ . '/../../../includes/db.php';
require_once __DIR__ . '/../../../includes/auth.php';
require_role('admin');

// Write your PHP logic here (read input, validate, query the database).


$pageTitle = 'Doctor schedules';
require __DIR__ . '/../../../includes/header.php';
?>
<div class="page-head">
    <h1>Doctor schedules</h1>
</div>
<div class="card todo-card">
    <span class="todo-tag">Part B · Task 1</span>
    <p>This page is waiting for you. Open <code>pages/admin/schedules/index.php</code> in VS Code and build it.</p>
</div>
<?php require __DIR__ . '/../../../includes/footer.php'; ?>
