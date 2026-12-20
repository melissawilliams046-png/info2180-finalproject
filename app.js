document.addEventListener("DOMContentLoaded", function () {

    const loginForm = document.getElementById("login-form");

    if (loginForm) {
        loginForm.addEventListener("submit", function (event) {

            event.preventDefault();

            const formData = new FormData(loginForm);
            const message = document.getElementById("login-message");

            fetch("login.php", {
                method: "POST",
                body: formData
            })
            .then(response => response.text())
            .then(data => {
                if (data.trim() === "Login successful") {
                    window.location.href = "index.php";
                } else {
                    message.textContent = data;
                }
            })
            .catch(error => {
                message.textContent = "An error occurred. Please try again.";
                console.error(error);
            });
        });
    }

});

document.addEventListener("DOMContentLoaded", function () {

    const mainContent = document.getElementById("main-content");

    if (!mainContent) {
        return;
    }

  function loadPage(page, id = null) {

    let url = "views/" + page + ".php";

    if (id !== null) {
        url += "?id=" + encodeURIComponent(id);
    }

    fetch(url)
        .then(response => {
            if (!response.ok) {
                throw new Error("Unable to load page");
            }

            return response.text();
        })
        .then(data => {
            mainContent.innerHTML = data;
        })
        .catch(error => {
            mainContent.textContent = error.message;
        });
}

    document.addEventListener("click", function (event) {

        const link = event.target.closest("[data-page]");

        if (link) {
            event.preventDefault();
            loadPage(link.dataset.page, link.dataset.id || null );
        }

    });
    console.log("dashboard js is working")
    loadPage("dashboard");

});

document.addEventListener("click", function (event) {

    const filter = event.target.closest("[data-filter]");

    if (!filter) {
        return;
    }

    const selected = filter.dataset.filter;

    document.querySelectorAll(".filter").forEach(button => {
        button.classList.remove("active");
    });

    filter.classList.add("active");

    document.querySelectorAll("#contacts-table tr").forEach(row => {

        if (selected === "all") {
            row.style.display = "";
        } else if (selected === "assigned") {
            row.style.display =
                row.dataset.assigned === "true" ? "" : "none";
        } else {
            row.style.display =
                row.dataset.type === selected ? "" : "none";
        }

    });

});

document.addEventListener("submit", function (event) {

    const form = event.target;

    const endpoints = {
        "new-user-form": "users.php",
        "new-contact-form": "Contacts.php",
        "note-form": "notes.php"
    };

    const endpoint = endpoints[form.id];

    if (!endpoint) {
        return;
    }

    event.preventDefault();

    const formData = new FormData(form);
    const message = form.querySelector(".form-message");

    message.textContent = "Saving...";
    message.className = "form-message";

    fetch(endpoint, {
        method: "POST",
        body: formData
    })
    .then(response => {
        if (!response.ok) {
            throw new Error("Unable to save.");
        }

        return response.json();
    })
    .then(data => {

        message.textContent = data.message;

        if (data.success) {
    message.classList.add("success");
    form.reset();

    if (form.id === "note-form") {

        const contactId = formData.get("contact_id");

        fetch("views/contact-details.php?id=" +
              encodeURIComponent(contactId))
        .then(response => {
            if (!response.ok) {
                throw new Error("Unable to reload contact.");
            }
            return response.text();
        })
        .then(html => {
            document.getElementById("main-content")
                .innerHTML = html;
        })
        .catch(error => {
            message.textContent =
                "Note saved, but unable to refresh page.";
        });
    }
}

    })
    .catch(error => {
        message.textContent = error.message;
        message.classList.add("error");
    });

});