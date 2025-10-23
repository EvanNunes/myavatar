document.addEventListener('DOMContentLoaded', function () {

    function checkDataUtilisateur(fieldId, feedbackId, url, messageIfExists) {
        const field = document.getElementById(fieldId);
        const feedback = document.getElementById(feedbackId);
        field.addEventListener('input', function () {
            const xhr = new XMLHttpRequest();
            xhr.open("POST", url, true);
            xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
            console.log(field.value.length);
            xhr.addEventListener("load", function () {
                if (xhr.status >= 200 && xhr.status < 300) {
                    const data = JSON.parse(xhr.responseText);
                    if (data.exists) {
                        feedback.textContent = "ATTENTION " + messageIfExists;
                        field.classList.add("is-invalid");
                        field.classList.remove("is-valid");
                    } else {
                        feedback.textContent = "";
                        if (field.value.length > 3){
                            field.classList.add("is-valid");
                        }else {
                            field.classList.remove("is-valid")
                        }
                        field.classList.remove("is-invalid");
                    }
                }
            });

            xhr.send("value=" + encodeURIComponent(field.value));
        });
    }

    checkDataUtilisateur(
        "utilisateur_login",
        "login-feedback",
        Routing.generate('uti_check_login'),
        "Ce login est déjà pris."
    );

    checkDataUtilisateur(
        "utilisateur_adresseEmail",
        "email-feedback",
        Routing.generate('uti_check_email'),
        "Cet email est déjà utilisé."
    );
});
