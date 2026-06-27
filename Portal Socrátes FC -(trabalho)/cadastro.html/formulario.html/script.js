document.addEventListener("DOMContentLoaded", function () {
    const formulario = document.getElementById("formBYD");

    if (!formulario) {
        console.error("Formulário com id 'formBYD' não encontrado.");
        return;
    }

    formulario.addEventListener("submit", function (event) {
        event.preventDefault();

        // Aqui futuramente você pode salvar os dados

        // Redireciona para a home
        window.location.href = "pagina01.html";
    });
});