<?php
session_start();

if (($_SESSION['role'] ?? '') !== 'Admin') {
    http_response_code(403);
    exit("Access denied");
}
?>

<div class="page-heading">
    <h1>New User</h1>
</div>

<div class="panel">
    <form id="new-user-form">

        <div class="form-grid">

            <div class="form-group">
                <label>First Name</label>
                <input type="text" name="firstname"
                       placeholder="Jane" required>
            </div>

            <div class="form-group">
                <label>Last Name</label>
                <input type="text" name="lastname"
                       placeholder="Doe" required>
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email"
                       placeholder="something@example.com" required>
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password"
                       minlength="8"
                       pattern="(?=.*[A-Z])(?=.*[0-9]).{8,}"
                       title="At least 8 characters, one capital letter and one number"
                       required>
            </div>

            <div class="form-group">
                <label>Role</label>
                <select name="role" required>
                    <option value="Member">Member</option>
                    <option value="Admin">Admin</option>
                </select>
            </div>

        </div>

        <div class="form-footer">
            <p class="form-message"></p>
            <button type="submit">Save</button>
        </div>

    </form>
</div>