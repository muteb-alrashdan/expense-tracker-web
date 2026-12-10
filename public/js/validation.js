// Client-side validation
function value(id) {
    return document.getElementById(id).value.trim();
}

function showError(event, message) {
    event.preventDefault();
    document.getElementById("error").textContent = message;
}

var loginForm = document.getElementById("loginForm");
if (loginForm) {
    loginForm.addEventListener("submit", function (event) {
        if (value("username") === "" || value("password") === "") {
            showError(event, "Please enter your username and password.");
        }
    });
}

var expenseForm = document.getElementById("expenseForm");
if (expenseForm) {
    expenseForm.addEventListener("submit", function (event) {
        if (value("title") === "") {
            showError(event, "Please enter a title.");
        } else if (value("amount") === "" || Number(value("amount")) <= 0) {
            showError(event, "Amount must be greater than 0.");
        } else if (value("category") === "") {
            showError(event, "Please choose a category.");
        } else if (value("expense_date") === "") {
            showError(event, "Please choose a date.");
        }
    });
}

var deleteForms = document.querySelectorAll(".delete-form");
deleteForms.forEach(function (form) {
    form.addEventListener("submit", function (event) {
        if (!confirm("Delete this expense?")) {
            event.preventDefault();
        }
    });
});
