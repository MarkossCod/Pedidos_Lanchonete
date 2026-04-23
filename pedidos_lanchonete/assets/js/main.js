document.addEventListener("DOMContentLoaded", function () {

    // ===============================
    // 1. CONFIRMAÇÃO DE EXCLUSÃO
    // ===============================
    document.querySelectorAll(".btn-delete").forEach(btn => {
        btn.addEventListener("click", function (e) {
            if (!confirm("Tem certeza que deseja excluir este item?")) {
                e.preventDefault();
            }
        });
    });

    // ===============================
    // 2. VALIDAÇÃO SIMPLES DE FORMULÁRIOS
    // ===============================
    const forms = document.querySelectorAll("form");

    forms.forEach(form => {
        form.addEventListener("submit", function (e) {

            let inputs = form.querySelectorAll("input[required]");
            let valid = true;

            inputs.forEach(input => {
                if (input.value.trim() === "") {
                    input.style.border = "2px solid red";
                    valid = false;
                } else {
                    input.style.border = "none";
                }
            });

            if (!valid) {
                e.preventDefault();
                alert("Preencha todos os campos obrigatórios!");
            }
        });
    });

    // ===============================
    // 3. TOAST DE SUCESSO (se existir)
    // ===============================
    const toast = document.querySelector(".toast");
    if (toast) {
        setTimeout(() => {
            toast.classList.remove("show");
        }, 3000);
    }

    // ===============================
    // 4. EFEITO DE HOVER DINÂMICO EM CARDS
    // ===============================
    document.querySelectorAll(".card").forEach(card => {
        card.addEventListener("mouseenter", () => {
            card.style.transform = "scale(1.02)";
            card.style.transition = "0.3s";
        });

        card.addEventListener("mouseleave", () => {
            card.style.transform = "scale(1)";
        });
    });

});