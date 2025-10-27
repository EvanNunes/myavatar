function initSupprimerConfirmation(){
    const boutonSuppression = document.getElementById('bouton-supprimer');
    boutonSuppression.addEventListener('click', function (event) {
        const confirmation = confirm(
            "Êtes-vous sûr de vouloir supprimer votre compte ? Cette action est irréversible !"
        );

        if (!confirmation) {
            event.preventDefault();
        }
    });
}

document.addEventListener("turbo:load", initSupprimerConfirmation);
document.addEventListener("DOMContentLoaded", initSupprimerConfirmation);
