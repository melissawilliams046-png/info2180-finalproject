<?php
session_start();
require_once '../db.php';

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    exit("Please log in.");
}

$sql = "SELECT * FROM contacts ORDER BY created_at DESC";
$stmt = $conn->query($sql);
$contacts = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="page-heading">
    <h1>Dashboard</h1>

    <button data-page="new-contact">
        + Add Contact
    </button>
</div>

<div class="panel">

    <div class="filters">

        <strong>Filter By:</strong>

        <button class="filter active" data-filter="all">
            All
        </button>

        <button class="filter" data-filter="Sales Lead">
            Sales Leads
        </button>

        <button class="filter" data-filter="Support">
            Support
        </button>

        <button class="filter" data-filter="assigned">
            Assigned to me
        </button>

    </div>

    <table>

        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Company</th>
                <th>Type</th>
                <th></th>
            </tr>
        </thead>

        <tbody id="contacts-table">

        <?php foreach ($contacts as $contact): ?>

            <tr
                data-type="<?= htmlspecialchars($contact['type']) ?>"
                data-assigned="<?= $contact['assigned_to'] == $_SESSION['user_id'] ? 'true' : 'false' ?>"
            >

                <td>
                    <strong>
                        <?= htmlspecialchars(
                            $contact['title'] . ' ' .
                            $contact['firstname'] . ' ' .
                            $contact['lastname']
                        ) ?>
                    </strong>
                </td>

                <td>
                    <?= htmlspecialchars($contact['email'] ?? '') ?>
                </td>

                <td>
                    <?= htmlspecialchars($contact['company'] ?? '') ?>
                </td>

                <td>
                    <span class="badge <?= $contact['type'] == 'Sales Lead' ? 'sales' : 'support' ?>">
                        <?= htmlspecialchars($contact['type']) ?>
                    </span>
                </td>

                <td>
                    <a href="#"
                       data-page="contact-details"
                       data-id="<?= (int)$contact['id'] ?>">
                        View
                    </a>
                </td>

            </tr>

        <?php endforeach; ?>

        </tbody>

    </table>

    <?php if (empty($contacts)): ?>
        <p>No contacts found.</p>
    <?php endif; ?>

</div>