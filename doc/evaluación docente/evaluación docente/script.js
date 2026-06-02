// Variables del sistema Wizard
    let currentStep = 0;
    const sections = document.querySelectorAll('.step-section');
    const totalSteps = sections.length; // 8 pasos (0 al 7)

    // UI Elements
    const btnPrev = document.getElementById('btnPrev');
    const btnNext = document.getElementById('btnNext');
    const btnSubmit = document.getElementById('btnSubmit');
    const progressBar = document.getElementById('progressBar');
    const stepText = document.getElementById('stepText');

    // Función para actualizar la vista
    function updateView() {
        // Mostrar/Ocultar secciones
        sections.forEach((sec, index) => {
            sec.classList.remove('active');
            if (index === currentStep) {
                sec.classList.add('active');
            }
        });

        // Actualizar barra de progreso
        const progressPercentage = (currentStep / (totalSteps - 1)) * 100;
        progressBar.style.width = `${progressPercentage}%`;

        // Textos del paso
        if (currentStep === 0) {
            stepText.textContent = "Instrucciones de Evaluación";
        } else {
            stepText.textContent = `Sección ${currentStep} de ${totalSteps - 1}`;
        }

        // Mostrar/Ocultar botones
        if (currentStep === 0) {
            btnPrev.style.display = 'none';
            btnNext.innerHTML = 'Comenzar ▶';
            btnNext.style.display = 'flex';
            btnSubmit.style.display = 'none';
        } else if (currentStep === totalSteps - 1) {
            btnPrev.style.display = 'flex';
            btnNext.style.display = 'none';
            btnSubmit.style.display = 'flex';
        } else {
            btnPrev.style.display = 'flex';
            btnNext.innerHTML = 'Siguiente ▶';
            btnNext.style.display = 'flex';
            btnSubmit.style.display = 'none';
        }
    }

    // Modal Control
    const modal = document.getElementById('systemModal');
    const modalTitle = document.getElementById('modalTitle');
    const modalMessage = document.getElementById('modalMessage');
    const modalIcon = document.getElementById('modalIcon');

    function openModal(title, msg, type) {
        modalTitle.textContent = title;
        modalMessage.textContent = msg;
        
        if (type === 'error') {
            modalIcon.innerHTML = '⚠️';
            modalTitle.style.color = 'var(--error-color)';
        } else {
            modalIcon.innerHTML = '🎉';
            modalTitle.style.color = 'var(--success-color)';
        }
        
        modal.classList.add('active');
    }

    function closeModal() {
        modal.classList.remove('active');
    }

    // Quitar error al seleccionar una tarjeta
    const inputs = document.querySelectorAll('input[type="radio"]');
    inputs.forEach(input => {
        input.addEventListener('change', function() {
            const block = this.closest('.question-block');
            if (block) block.classList.remove('error');
        });
    });

    // Validar sección actual antes de avanzar
    function validateCurrentStep() {
        if (currentStep === 0) return true; // Instrucciones no tienen validación

        const currentSection = sections[currentStep];
        const questionBlocks = currentSection.querySelectorAll('.question-block');
        let isValid = true;
        let firstErrorBlock = null;

        questionBlocks.forEach(block => {
            // Buscar si hay algún radio chequeado dentro de este bloque
            const isAnswered = block.querySelector('input[type="radio"]:checked');
            if (!isAnswered) {
                block.classList.add('error');
                isValid = false;
                if (!firstErrorBlock) firstErrorBlock = block;
            }
        });

        if (!isValid) {
            firstErrorBlock.scrollIntoView({ behavior: 'smooth', block: 'center' });
            openModal('Faltan respuestas', 'Por favor, responde todas las preguntas de esta sección para continuar.', 'error');
        }

        return isValid;
    }

    // Eventos de Navegación
    btnNext.addEventListener('click', () => {
        if (validateCurrentStep()) {
            currentStep++;
            updateView();
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
    });

    btnPrev.addEventListener('click', () => {
        if (currentStep > 0) {
            currentStep--;
            updateView();
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
    });

    // Envío del Formulario
    document.getElementById('evaluationForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        if (validateCurrentStep()) {
            // Aquí iría la lógica AJAX/Fetch para enviar al backend
            openModal(
                '¡Evaluación Exitosa!', 
                'Tus respuestas han sido grabadas de manera anónima. ¡Gracias por contribuir a la mejora de nuestra carrera!', 
                'success'
            );
            
            // Reiniciar el formulario después de un tiempo o redirigir
            setTimeout(() => {
                this.reset();
                currentStep = 0;
                updateView();
                closeModal();
                window.scrollTo(0, 0);
            }, 5000);
        }
    });

    // Inicializar
    updateView();