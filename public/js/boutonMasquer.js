async function toggleMasquage(event) {
    const button = event.target;
    const URL = Routing.generate('uti_toggle_masque');

    const response = await fetch(URL, {
        method: "POST",
        headers: { 'X-Requested-With': 'XMLHttpRequest' },
    });

    if (response.ok) {
        const data = await response.json();
        const texteMasque = document.getElementById('etat-masque');

        if (data.masquer) {
            texteMasque.textContent = "Votre compte est masqué";
            button.textContent = "Afficher mon compte";
        } else {
            texteMasque.textContent = "Votre compte n'est pas masqué";
            button.textContent = "Masquer mon compte";
        }
    } else {
        console.error("Erreur côté serveur :", response.status);
    }
}

function initBoutonMasquer()
{
    const bouton = document.getElementById("bouton-masquer");
    bouton.addEventListener("click", toggleMasquage);
}
document.addEventListener("turbo:load", initBoutonMasquer);
document.addEventListener("DOMContentLoaded", initBoutonMasquer);

