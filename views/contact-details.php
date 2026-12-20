<?php
session_start();
require_once '../db.php';

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    exit("Please log in.");
}

$contactId = (int)($_GET['id'] ?? 0);

$sql = "SELECT contacts.*,
        CONCAT(creator.firstname, ' ', creator.lastname)
        AS creator_name,
        CONCAT(assigned.firstname, ' ', assigned.lastname)
        AS assigned_name
        FROM contacts
        LEFT JOIN users AS creator
        ON contacts.created_by = creator.id
        LEFT JOIN users AS assigned
        ON contacts.assigned_to = assigned.id
        WHERE contacts.id = ?";

$stmt = $conn->prepare($sql);
$stmt->execute([$contactId]);

$contact = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$contact) {
    exit("Contact not found.");
}

$sql = "SELECT notes.*,
        CONCAT(users.firstname, ' ', users.lastname)
        AS author_name
        FROM notes
        JOIN users ON notes.created_by = users.id
        WHERE notes.contact_id = ?
        ORDER BY notes.created_at DESC";

$stmt = $conn->prepare($sql);
$stmt->execute([$contactId]);

$notes = $stmt->fetchAll(PDO::FETCH_ASSOC);

$nextType = $contact['type'] == 'Sales Lead'
    ? 'Support' : 'Sales Lead';
?>

<div class="contact-heading">

    <div class="contact-profile">

        <div class="avatar">👤</div>

        <div>
            <h1>
                <?= htmlspecialchars(
                    $contact['title'] . ' ' .
                    $contact['firstname'] . ' ' .
                    $contact['lastname']
                ) ?>
            </h1>

            <p>
                Created on
                <?= date('F j, Y',
                    strtotime($contact['created_at'])) ?>
                by
                <?= htmlspecialchars($contact['creator_name'] ?? '') ?>
            </p>

            <p>
                Updated on
                <?= date('F j, Y, g:i A',
                    strtotime($contact['updated_at'])) ?>
            </p>
        </div>

    </div>

    <div class="contact-actions">

        <button id="assign-contact"
                class="assign-btn"
                data-id="<?= $contactId ?>">
            Assign to me
        </button>

        <button id="switch-type"
                class="switch-btn"
                data-id="<?= $contactId ?>">
            Switch to <?= htmlspecialchars($nextType) ?>
        </button>

    </div>

</div>

<div class="panel contact-info">

    <div>
        <label>Email</label>
        <p><?= htmlspecialchars($contact['email'] ?? '') ?></p>
    </div>

    <div>
        <label>Telephone</label>
        <p><?= htmlspecialchars($contact['telephone'] ?? '') ?></p>
    </div>

    <div>
        <label>Company</label>
        <p><?= htmlspecialchars($contact['company'] ?? '') ?></p>
    </div>

    <div>
        <label>Assigned To</label>
        <p>
            <?= htmlspecialchars(
                $contact['assigned_name'] ?? 'Unassigned'
            ) ?>
        </p>
    </div>

</div>

<div class="panel notes-panel">

    <h2>📝 Notes</h2>

    <div id="notes-list">

        <?php if (empty($notes)): ?>
            <p>No notes yet.</p>
        <?php endif; ?>

        <?php foreach ($notes as $note): ?>

            <div class="note">

                <strong>
                    <?= htmlspecialchars($note['author_name']) ?>
                </strong>

                <p>
                    <?= nl2br(htmlspecialchars($note['comment'])) ?>
                </p>

                <small>
                    <?= date('F j, Y \a\t g:i A',
                        strtotime($note['created_at'])) ?>
                </small>

            </div>

        <?php endforeach; ?>

    </div>

    <form id="note-form">

        <input type="hidden"
               name="contact_id"
               value="<?= $contactId ?>">

        <label>
            Add a note about
            <?= htmlspecialchars($contact['firstname']) ?>
        </label>

        <textarea name="comment"
                  rows="5"
                  placeholder="Enter details here"
                  required></textarea>

        <div class="form-footer">
            <p class="form-message"></p>
            <button type="submit">Add Note</button>
        </div>

    </form>

</div>