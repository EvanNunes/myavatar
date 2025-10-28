function deleteLink(){
    const button = document.getElementById('supprLien');

    if (button) {
        button.addEventListener('click', function () {
            const URL = Routing.generate('delete_link', {"nom": button.dataset.nomLien});

            fetch(URL, {
                method: "DELETE"
            }).then(response => {
            if (response.redirected) {
                window.location.href = response.url;
            }});
        });
    }
}

document.addEventListener("turbo:load", deleteLink);
document.addEventListener("DOMContentLoaded", deleteLink);
