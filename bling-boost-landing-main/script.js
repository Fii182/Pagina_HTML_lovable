// Landing Page JavaScript - WordPress + WooCommerce + Bling
// Funcionalidades interativas para conversão de e-commerce

// ===== CONFIGURAÇÕES GERAIS =====
const CONFIG = {
    apiEndpoint: 'api/',
    trackingEnabled: true,
    debugMode: false
};

// ===== UTILITÁRIOS =====
const Utils = {
    log: (message, data = null) => {
        if (CONFIG.debugMode) {
            console.log(`[BlingBoost] ${message}`, data);
        }
    },
    
    showLoading: () => {
        document.getElementById('loadingOverlay').style.display = 'flex';
    },
    
    hideLoading: () => {
        document.getElementById('loadingOverlay').style.display = 'none';
    },
    
    showSuccess: (message = 'Sua mensagem foi enviada com sucesso!') => {
        document.getElementById('successText').textContent = message;
        document.getElementById('successMessage').style.display = 'flex';
    },
    
    hideSuccess: () => {
        document.getElementById('successMessage').style.display = 'none';
    },
    
    scrollToElement: (elementId) => {
        const element = document.getElementById(elementId);
        if (element) {
            element.scrollIntoView({ 
                behavior: 'smooth',
                block: 'start'
            });
        }
    },
    
    trackEvent: (eventName, properties = {}) => {
        if (CONFIG.trackingEnabled) {
            // Google Analytics 4
            if (typeof gtag !== 'undefined') {
                gtag('event', eventName, properties);
            }
            
            // Facebook Pixel
            if (typeof fbq !== 'undefined') {
                fbq('track', eventName, properties);
            }
            
            Utils.log(`Event tracked: ${eventName}`, properties);
        }
    },
    
    validateEmail: (email) => {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
    },
    
    validatePhone: (phone) => {
        const phoneRegex = /^[\d\s\(\)\-\+]{10,}$/;
        return phoneRegex.test(phone);
    },
    
    formatPhone: (phone) => {
        // Remove tudo exceto números
        const numbers = phone.replace(/\D/g, '');
        
        // Formata como (11) 99999-9999
        if (numbers.length === 11) {
            return `(${numbers.slice(0,2)}) ${numbers.slice(2,7)}-${numbers.slice(7)}`;
        } else if (numbers.length === 10) {
            return `(${numbers.slice(0,2)}) ${numbers.slice(2,6)}-${numbers.slice(6)}`;
        }
        
        return phone;
    }
};

// ===== NAVEGAÇÃO E SCROLL =====
const Navigation = {
    init: () => {
        // Smooth scroll para links internos
        document.querySelectorAll('a[href^="#"]').forEach(link => {
            link.addEventListener('click', (e) => {
                e.preventDefault();
                const targetId = link.getAttribute('href').substring(1);
                Utils.scrollToElement(targetId);
            });
        });
        
        // Scroll suave para seções
        window.scrollToSection = (sectionId) => {
            Utils.scrollToElement(sectionId);
            Utils.trackEvent('scroll_to_section', { section: sectionId });
        };
        
        // Parallax effect no hero
        Navigation.initParallax();
    },
    
    initParallax: () => {
        const heroSection = document.querySelector('.hero-section');
        const heroImage = document.querySelector('.hero-image');
        
        if (heroSection && heroImage) {
            window.addEventListener('scroll', () => {
                const scrolled = window.pageYOffset;
                const rate = scrolled * -0.5;
                
                if (scrolled < heroSection.offsetHeight) {
                    heroImage.style.transform = `translateY(${rate}px)`;
                }
            });
        }
    }
};

// ===== MODAIS =====
const Modals = {
    init: () => {
        // Fechar modal ao clicar fora
        document.querySelectorAll('.modal').forEach(modal => {
            modal.addEventListener('click', (e) => {
                if (e.target === modal) {
                    Modals.close(modal.id);
                }
            });
        });
        
        // Fechar modal com ESC
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                const openModal = document.querySelector('.modal[style*="block"]');
                if (openModal) {
                    Modals.close(openModal.id);
                }
            }
        });
    },
    
    open: (modalId) => {
        const modal = document.getElementById(modalId);
        if (modal) {
            modal.style.display = 'block';
            document.body.style.overflow = 'hidden';
            
            // Focus no primeiro input
            const firstInput = modal.querySelector('input, select, textarea');
            if (firstInput) {
                setTimeout(() => firstInput.focus(), 100);
            }
            
            Utils.trackEvent('modal_opened', { modal: modalId });
        }
    },
    
    close: (modalId) => {
        const modal = document.getElementById(modalId);
        if (modal) {
            modal.style.display = 'none';
            document.body.style.overflow = 'auto';
            
            Utils.trackEvent('modal_closed', { modal: modalId });
        }
    }
};

// ===== FAQ ACCORDION =====
const FAQ = {
    init: () => {
        window.toggleFAQ = (button) => {
            const faqItem = button.closest('.faq-item');
            const isActive = faqItem.classList.contains('active');
            
            // Fechar todos os outros FAQs
            document.querySelectorAll('.faq-item.active').forEach(item => {
                if (item !== faqItem) {
                    item.classList.remove('active');
                }
            });
            
            // Toggle do FAQ atual
            faqItem.classList.toggle('active');
            
            // Track event
            Utils.trackEvent('faq_toggled', { 
                question: button.querySelector('span').textContent,
                opened: !isActive 
            });
        };
    }
};

// ===== FORMULÁRIOS =====
const Forms = {
    init: () => {
        // Formatação automática de telefone
        document.querySelectorAll('input[type="tel"]').forEach(input => {
            input.addEventListener('input', (e) => {
                const formatted = Utils.formatPhone(e.target.value);
                e.target.value = formatted;
            });
        });
        
        // Validação em tempo real
        document.querySelectorAll('input[type="email"]').forEach(input => {
            input.addEventListener('blur', (e) => {
                Forms.validateField(e.target);
            });
        });
        
        document.querySelectorAll('input[type="tel"]').forEach(input => {
            input.addEventListener('blur', (e) => {
                Forms.validateField(e.target);
            });
        });
        
        // Submit handlers
        document.getElementById('demoForm')?.addEventListener('submit', Forms.handleDemoSubmit);
        document.getElementById('contactForm')?.addEventListener('submit', Forms.handleContactSubmit);
        document.getElementById('planForm')?.addEventListener('submit', Forms.handlePlanSubmit);
    },
    
    validateField: (field) => {
        const value = field.value.trim();
        let isValid = true;
        let message = '';
        
        if (field.type === 'email' && value) {
            isValid = Utils.validateEmail(value);
            message = isValid ? '' : 'Por favor, insira um email válido';
        } else if (field.type === 'tel' && value) {
            isValid = Utils.validatePhone(value);
            message = isValid ? '' : 'Por favor, insira um telefone válido';
        } else if (field.hasAttribute('required') && !value) {
            isValid = false;
            message = 'Este campo é obrigatório';
        }
        
        // Mostrar/ocultar mensagem de erro
        Forms.showFieldError(field, message);
        
        return isValid;
    },
    
    showFieldError: (field, message) => {
        let errorElement = field.parentNode.querySelector('.field-error');
        
        if (message) {
            if (!errorElement) {
                errorElement = document.createElement('div');
                errorElement.className = 'field-error';
                errorElement.style.color = 'hsl(var(--destructive))';
                errorElement.style.fontSize = '0.875rem';
                errorElement.style.marginTop = '0.25rem';
                field.parentNode.appendChild(errorElement);
            }
            errorElement.textContent = message;
            field.style.borderColor = 'hsl(var(--destructive))';
        } else {
            if (errorElement) {
                errorElement.remove();
            }
            field.style.borderColor = 'hsl(var(--border))';
        }
    },
    
    validateForm: (form) => {
        const fields = form.querySelectorAll('input[required], select[required], textarea[required]');
        let isValid = true;
        
        fields.forEach(field => {
            if (!Forms.validateField(field)) {
                isValid = false;
            }
        });
        
        return isValid;
    },
    
    handleDemoSubmit: async (e) => {
        e.preventDefault();
        
        const form = e.target;
        if (!Forms.validateForm(form)) {
            return;
        }
        
        Utils.showLoading();
        
        try {
            const formData = new FormData(form);
            const data = Object.fromEntries(formData.entries());
            
            // Simular envio (substitua pela sua API real)
            await Forms.submitToAPI('demo', data);
            
            Utils.trackEvent('demo_requested', {
                plan: data.plan,
                email: data.email
            });
            
            Modals.close('demoModal');
            Utils.showSuccess('Demonstração agendada! Entraremos em contato em breve.');
            form.reset();
            
        } catch (error) {
            Utils.log('Demo form error', error);
            alert('Erro ao enviar solicitação. Tente novamente.');
        } finally {
            Utils.hideLoading();
        }
    },
    
    handleContactSubmit: async (e) => {
        e.preventDefault();
        
        const form = e.target;
        if (!Forms.validateForm(form)) {
            return;
        }
        
        Utils.showLoading();
        
        try {
            const formData = new FormData(form);
            const data = Object.fromEntries(formData.entries());
            
            await Forms.submitToAPI('contact', data);
            
            Utils.trackEvent('contact_form_submitted', {
                urgency: data.urgency,
                email: data.email
            });
            
            Modals.close('contactModal');
            Utils.showSuccess('Mensagem enviada! Entraremos em contato em até 2 horas.');
            form.reset();
            
        } catch (error) {
            Utils.log('Contact form error', error);
            alert('Erro ao enviar mensagem. Tente novamente.');
        } finally {
            Utils.hideLoading();
        }
    },
    
    handlePlanSubmit: async (e) => {
        e.preventDefault();
        
        const form = e.target;
        if (!Forms.validateForm(form)) {
            return;
        }
        
        Utils.showLoading();
        
        try {
            const formData = new FormData(form);
            const data = Object.fromEntries(formData.entries());
            
            await Forms.submitToAPI('plan', data);
            
            Utils.trackEvent('plan_selected', {
                plan: data.plan,
                domain: data.domain,
                email: data.email
            });
            
            Modals.close('planModal');
            Utils.showSuccess('Assinatura processada! Você receberá um email com as próximas instruções.');
            form.reset();
            
        } catch (error) {
            Utils.log('Plan form error', error);
            alert('Erro ao processar assinatura. Tente novamente.');
        } finally {
            Utils.hideLoading();
        }
    },
    
    submitToAPI: async (endpoint, data) => {
        // Simular delay da API
        await new Promise(resolve => setTimeout(resolve, 2000));
        
        // Aqui você faria a chamada real para sua API
        Utils.log(`Submitting to ${endpoint}`, data);
        
        // Simular resposta de sucesso
        return { success: true };
    }
};

// ===== PLANOS =====
const Plans = {
    init: () => {
        window.selectPlan = (planType) => {
            Utils.trackEvent('plan_button_clicked', { plan: planType });
            
            // Preencher o campo hidden do plano selecionado
            const planInput = document.getElementById('selectedPlan');
            if (planInput) {
                planInput.value = planType;
            }
            
            // Abrir modal de assinatura
            Modals.open('planModal');
        };
    }
};

// ===== ANIMAÇÕES =====
const Animations = {
    init: () => {
        // Intersection Observer para animações ao scroll
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animate-in');
                }
            });
        }, observerOptions);
        
        // Observar elementos para animação
        document.querySelectorAll('.benefit-card, .testimonial-card, .plan-card').forEach(el => {
            observer.observe(el);
        });
        
        // Adicionar estilos de animação
        const style = document.createElement('style');
        style.textContent = `
            .benefit-card, .testimonial-card, .plan-card {
                opacity: 0;
                transform: translateY(30px);
                transition: all 0.6s ease;
            }
            
            .animate-in {
                opacity: 1 !important;
                transform: translateY(0) !important;
            }
            
            .btn:hover {
                transform: translateY(-2px);
            }
            
            .benefit-card:hover {
                transform: translateY(-8px) !important;
            }
        `;
        document.head.appendChild(style);
    }
};

// ===== CONTADOR DE TEMPO LIMITADO =====
const Countdown = {
    init: () => {
        // Data de expiração da promoção (31/12/2024)
        const expiryDate = new Date('2024-12-31 23:59:59').getTime();
        
        const updateCountdown = () => {
            const now = new Date().getTime();
            const timeLeft = expiryDate - now;
            
            if (timeLeft > 0) {
                const days = Math.floor(timeLeft / (1000 * 60 * 60 * 24));
                const hours = Math.floor((timeLeft % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                const minutes = Math.floor((timeLeft % (1000 * 60 * 60)) / (1000 * 60));
                const seconds = Math.floor((timeLeft % (1000 * 60)) / 1000);
                
                // Atualizar elementos se existirem
                const countdownElement = document.querySelector('.countdown-timer');
                if (countdownElement) {
                    countdownElement.innerHTML = `
                        <div class="countdown-item">
                            <span class="countdown-number">${days}</span>
                            <span class="countdown-label">dias</span>
                        </div>
                        <div class="countdown-item">
                            <span class="countdown-number">${hours}</span>
                            <span class="countdown-label">horas</span>
                        </div>
                        <div class="countdown-item">
                            <span class="countdown-number">${minutes}</span>
                            <span class="countdown-label">min</span>
                        </div>
                        <div class="countdown-item">
                            <span class="countdown-number">${seconds}</span>
                            <span class="countdown-label">seg</span>
                        </div>
                    `;
                }
            } else {
                // Promoção expirada
                const promoElements = document.querySelectorAll('.cta-badge');
                promoElements.forEach(el => {
                    el.textContent = '🚀 OFERTA ESPECIAL';
                });
            }
        };
        
        // Atualizar a cada segundo
        updateCountdown();
        setInterval(updateCountdown, 1000);
    }
};

// ===== FUNÇÕES GLOBAIS PARA HTML =====
window.openDemoModal = () => {
    Modals.open('demoModal');
    Utils.trackEvent('demo_modal_opened');
};

window.openContactModal = () => {
    Modals.open('contactModal');
    Utils.trackEvent('contact_modal_opened');
};

window.closeModal = (modalId) => {
    Modals.close(modalId);
};

window.closeSuccessMessage = () => {
    Utils.hideSuccess();
};

// ===== INICIALIZAÇÃO =====
document.addEventListener('DOMContentLoaded', () => {
    Utils.log('Initializing BlingBoost Landing Page...');
    
    // Inicializar todos os módulos
    Navigation.init();
    Modals.init();
    FAQ.init();
    Forms.init();
    Plans.init();
    Animations.init();
    Countdown.init();
    
    // Tracking de eventos de página
    Utils.trackEvent('page_loaded', {
        page: 'landing',
        timestamp: new Date().toISOString()
    });
    
    Utils.log('BlingBoost Landing Page initialized successfully!');
});

// ===== TRATAMENTO DE ERROS =====
window.addEventListener('error', (e) => {
    Utils.log('JavaScript Error', {
        message: e.message,
        filename: e.filename,
        lineno: e.lineno,
        colno: e.colno
    });
});

// ===== SERVICE WORKER PARA PWA (OPCIONAL) =====
if ('serviceWorker' in navigator) {
    window.addEventListener('load', () => {
        navigator.serviceWorker.register('/sw.js')
            .then(registration => {
                Utils.log('ServiceWorker registered', registration);
            })
            .catch(error => {
                Utils.log('ServiceWorker registration failed', error);
            });
    });
}

// ===== FUNÇÕES DE CONVERSÃO E ANALYTICS =====
const Conversion = {
    // Rastrear visualizações de seções
    trackSectionViews: () => {
        const sections = ['hero', 'stats', 'plans', 'why-choose', 'testimonials', 'faq', 'final-cta'];
        
        const sectionObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    Utils.trackEvent('section_viewed', { section: entry.target.id });
                }
            });
        }, { threshold: 0.5 });
        
        sections.forEach(sectionId => {
            const section = document.getElementById(sectionId);
            if (section) {
                sectionObserver.observe(section);
            }
        });
    },
    
    // Rastrear tempo na página
    trackTimeOnPage: () => {
        const startTime = Date.now();
        
        window.addEventListener('beforeunload', () => {
            const timeSpent = Math.round((Date.now() - startTime) / 1000);
            Utils.trackEvent('time_on_page', { seconds: timeSpent });
        });
    },
    
    // Rastrear scroll depth
    trackScrollDepth: () => {
        const milestones = [25, 50, 75, 100];
        const tracked = new Set();
        
        window.addEventListener('scroll', () => {
            const scrollTop = window.pageYOffset;
            const docHeight = document.documentElement.scrollHeight - window.innerHeight;
            const scrollPercent = Math.round((scrollTop / docHeight) * 100);
            
            milestones.forEach(milestone => {
                if (scrollPercent >= milestone && !tracked.has(milestone)) {
                    tracked.add(milestone);
                    Utils.trackEvent('scroll_depth', { percentage: milestone });
                }
            });
        });
    }
};

// Inicializar tracking de conversão
document.addEventListener('DOMContentLoaded', () => {
    Conversion.trackSectionViews();
    Conversion.trackTimeOnPage();
    Conversion.trackScrollDepth();
});
