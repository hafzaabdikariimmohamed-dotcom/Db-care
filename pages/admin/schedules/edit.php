<?php
// pages/admin/schedules/edit.php — PART B · TASK 1 (your task)
// UPDATE: change the hours of one working day (edit.php?id=...).
//
// What this page must do:
//   1. Find the schedule by the id in the link; if it does not exist, go back to the list.
//   2. Fill the form with the saved values.
//   3. Validate again, then UPDATE ... WHERE id = ?.
//
// Example to follow: pages/admin/departments/edit.php
require_once __DIR__ . '/../../../includes/db.php';
require_once __DIR__ . '/../../../includes/auth.php';
require_role('admin');

// Write your PHP logic here (read input, validate, query the database).


$pageTitle = 'Edit schedule';
require __DIR__ . '/../../../includes/header.php';
?>
<div class="page-head">
    <h1>Edit schedule</h1>
</div>
<div class="card todo-card">
    <span class="todo-tag">Part B · Task 1</span>
    <p>This page is waiting for you. Open <code>pages/admin/schedules/edit.php</code> in VS Code and build it.</p>
</div>
<?php require __DIR__ . '/../../../includes/footer.php'; ?>
