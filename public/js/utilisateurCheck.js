function checkDataUtilisateur(fieldId, feedbackId, url, messageIfExists) {
    const field = document.getElementById(fieldId);
    const feedback = document.getElementById(feedbackId);
    const valeurInitiale = field.dataset.initialValue || null;
    field.addEventListener('input', async function () {
        const response = await fetch(url, {
            method: "POST",
            headers: {"Content-Type": "application/x-www-form-urlencoded"},
            body: "value=" + encodeURIComponent(field.value)
        });

        if (valeurInitiale !== null && field.value === valeurInitiale) {
            feedback.textContent = "";
            field.classList.remove("is-invalid", "is-valid");
            return;
        }

        const data = await response.json();

        if (data.exists) {
            feedback.textContent = "ATTENTION " + messageIfExists;
            field.classList.add("is-invalid");
            field.classList.remove("is-valid");
        } else {
            feedback.textContent = "";
            if (field.value.length > 3) {
                field.classList.add("is-valid");
            } else {
                field.classList.remove("is-valid")
            }
            field.classList.remove("is-invalid");
        }
    });
}

function initCheckUtilisateur() {

    if (document.getElementById("utilisateur_adresseEmail")) {
        checkDataUtilisateur(
            "utilisateur_adresseEmail",
            "email-feedback",
            Routing.generate('uti_check_email'),
            "Cet email est déjà utilisé."
        );
    }

    if (document.getElementById("utilisateur_login")) {
        checkDataUtilisateur(
            "utilisateur_login",
            "login-feedback",
            Routing.generate('uti_check_login'),
            "Ce login est déjà pris."
        );
    }
}


document.addEventListener("turbo:load", initCheckUtilisateur);
document.addEventListener("DOMContentLoaded", initCheckUtilisateur);
