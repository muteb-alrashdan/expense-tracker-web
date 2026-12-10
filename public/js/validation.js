// Client-side validation: show the first missing field's message
function validate(formId, rules) {
    document.getElementById(formId)?.addEventListener("submit", function (event) {
        for (const [name, message] of Object.entries(rules)) {
            const value = this.elements[name].value.trim();
            if (value === "" || (name === "amount" && value <= 0)) {
                event.preventDefault();
                document.getElementById("error").textContent = message;
                return;
            }
        }
    });
}
const loginMessage = "Please enter your username and password.";
validate("loginForm", { username: loginMessage, password: loginMessage });
validate("expenseForm", {
    title: "Please enter a title.",
    amount: "Amount must be greater than 0.",
    category: "Please choose a category.",
    expense_date: "Please choose a date."
});
document.querySelectorAll(".delete-form").forEach(f => f.onsubmit = () => confirm("Delete this expense?"));
