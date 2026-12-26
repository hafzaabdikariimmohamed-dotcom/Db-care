<?php
// pages/admin/schedules/create.php — PART B · TASK 1 (your task)
// CREATE: add a working day for a doctor.
//
// What this page must do:
//   1. A form: doctor (drop-down), day (Monday to Sunday), start time, end time, slot minutes.
//   2. Validate: the start time is before the end time.
//   3. Validate: this doctor has no schedule on this day yet.
//   4. INSERT INTO doctor_schedules, then flash() and redirect() to the list.
//
// Example to follow: pages/admin/departments/create.php
require_once __DIR__ . '/../../../includes/db.php';
require_once __DIR__ . '/../../../includes/auth.php';
require_role('admin');

// Write your PHP logic here (read input, validate, query the database).


$pageTitle = 'Add schedule';
require __DIR__ . '/../../../includes/header.php';
?>
<div class="page-head">
    <h1>Add schedule</h1>
</div>
<div class="card todo-card">
    <span class="todo-tag">Part B · Task 1</span>
    <p>This page is waiting for you. Open <code>pages/admin/schedules/create.php</code> in VS Code and build it.</p>
</div>
<?php require __DIR__ . '/../../../includes/footer.php'; ?>
