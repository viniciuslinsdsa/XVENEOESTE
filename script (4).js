console.log("Arquivo script.js foi carregado."); // Teste 1: O arquivo está sendo lido?

document.addEventListener('DOMContentLoaded', function() {
    console.log("O HTML da página foi completamente carregado."); // Teste 2: O script esperou a página carregar?

    // Lógica para as abas da programação
    const tabLinks = document.querySelectorAll('.tab-link');
    const tabContents = document.querySelectorAll('.tab-content');
    tabLinks.forEach(link => {
        link.addEventListener('click', () => {
            const tabId = link.getAttribute('data-tab');
            tabLinks.forEach(item => item.classList.remove('active'));
            tabContents.forEach(item => item.classList.remove('active'));
            link.classList.add('active');
            document.getElementById(tabId).classList.add('active');
        });
    });

    // Lógica do modal de palestrantes
    const speakerCards = document.querySelectorAll('.speaker-card');
    const modal = document.getElementById('speakerModal');
    if (modal) {
        const modalCloseButton = modal.querySelector('.modal-close');
        const modalImage = document.getElementById('modalSpeakerImage');
        const modalName = document.getElementById('modalSpeakerName');
        const modalTitle = document.getElementById('modalSpeakerTitle');
        const modalBio = document.getElementById('modalSpeakerBio');
        speakerCards.forEach(card => {
            card.addEventListener('click', () => {
                modalImage.src = card.dataset.image;
                modalName.textContent = card.dataset.name;
                modalTitle.textContent = card.dataset.title;
                modalBio.textContent = card.dataset.bio;
                modal.classList.add('show');
            });
        });
        const closeModal = () => modal.classList.remove('show');
        modalCloseButton.addEventListener('click', closeModal);
        modal.addEventListener('click', (event) => { if (event.target === modal) closeModal(); });
        document.addEventListener('keydown', (event) => { if (event.key === 'Escape') closeModal(); });
    }

    // --- LÓGICA DO FORMULÁRIO ---
    const form = document.getElementById('registrationForm');
    if (form) {
        form.addEventListener('submit', function(event) {
            event.preventDefault();

            const submitButton = form.querySelector('button[type="submit"]');
            const successMessage = document.getElementById('successMessage');
            
            fetch('processa_inscricao.php', {
                method: 'POST',
                body: new FormData(form)
            })
            .then(response => {
                if (!response.ok) {
                    return response.json().then(err => { throw new Error(err.message) });
                }
                return response.json();
            })
            .then(data => {
                successMessage.textContent = data.message;
                successMessage.style.backgroundColor = 'var(--primary-green)';
                successMessage.classList.add('show');
                form.reset();
                setTimeout(() => successMessage.classList.remove('show'), 5000);
            })
            .catch(error => {
                successMessage.textContent = error.message || 'Ocorreu um erro.';
                successMessage.style.backgroundColor = '#dc3545';
                successMessage.classList.add('show');
                setTimeout(() => successMessage.classList.remove('show'), 5000);
            })
            .finally(() => {
                submitButton.disabled = false;
                submitButton.textContent = 'GARANTIR MINHA VAGA';
            });
        });
    } else {
        console.error("ERRO CRÍTICO: O formulário com o ID 'registrationForm' não foi encontrado na página.");
    }

    // --- NOVO: LÓGICA PARA O CARROSSEL DE APOIADORES ---
    const supportersGrid = document.querySelector(".supporters-grid");
    if (supportersGrid) {
        // Seleciona todos os logotipos originais
        const originalLogos = Array.from(supportersGrid.children);

        // Clona cada logotipo e adiciona ao final da grade para criar o loop
        originalLogos.forEach(logo => {
            const clone = logo.cloneNode(true);
            supportersGrid.appendChild(clone);
        });
        console.log("Logotipos dos apoiadores foram duplicados para o carrossel.");
    }
});