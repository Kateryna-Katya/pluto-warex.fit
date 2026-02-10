document.addEventListener('DOMContentLoaded', () => {
    /**
     * 1. ГЕНЕРАЦИЯ ЦИФРОВЫХ ИЗОБРАЖЕНИЙ (Вместо пустых плейсхолдеров)
     */
    const generateAbstractImage = (imgElement) => {
        const canvas = document.createElement('canvas');
        const ctx = canvas.getContext('2d');
        canvas.width = 800;
        canvas.height = 1000;

        // Фон - глубокий градиент
        const grad = ctx.createLinearGradient(0, 0, canvas.width, canvas.height);
        grad.addColorStop(0, '#121212');
        grad.addColorStop(1, '#1a1a1a');
        ctx.fillStyle = grad;
        ctx.fillRect(0, 0, canvas.width, canvas.height);

        // Рисуем технологичные линии/сетку
        ctx.strokeStyle = 'rgba(110, 142, 251, 0.2)';
        ctx.lineWidth = 1;
        for (let i = 0; i < canvas.width; i += 40) {
            ctx.beginPath();
            ctx.moveTo(i, 0); ctx.lineTo(i, canvas.height);
            ctx.stroke();
        }

        // Рисуем абстрактные геометрические фигуры (голограммы)
        for (let i = 0; i < 5; i++) {
            ctx.beginPath();
            ctx.arc(Math.random() * canvas.width, Math.random() * canvas.height, Math.random() * 150, 0, Math.PI * 2);
            ctx.fillStyle = `rgba(110, 142, 251, ${Math.random() * 0.15})`;
            ctx.fill();
        }

        // Добавляем текстовый элемент в стиле газеты
        ctx.font = 'bold 40px serif';
        ctx.fillStyle = 'rgba(255,255,255,0.05)';
        ctx.fillText('PLUTO WAREX FIT', 50, canvas.height - 50);

        imgElement.src = canvas.toDataURL();
    };

    // Запускаем генерацию для всех плейсхолдеров
    document.querySelectorAll('img[src="img/placeholder.png"]').forEach(img => {
        generateAbstractImage(img);
    });

    /**
     * 2. ИНИЦИАЛИЗАЦИЯ БИБЛИОТЕК (Lucide & AOS)
     */
    if (window.lucide) lucide.createIcons();
    if (window.AOS) AOS.init({ duration: 1000, once: true, offset: 50 });

    /**
     * 3. МОБИЛЬНОЕ МЕНЮ (Бургер)
     */
    const burger = document.querySelector('.burger');
    const mobileMenu = document.querySelector('.mobile-menu');
    const menuLinks = document.querySelectorAll('.mobile-menu__link');

    if (burger) {
        burger.addEventListener('click', () => {
            burger.classList.toggle('burger--active');
            mobileMenu.classList.toggle('mobile-menu--active');
            document.body.style.overflow = mobileMenu.classList.contains('mobile-menu--active') ? 'hidden' : '';
        });
    }

    menuLinks.forEach(link => {
        link.addEventListener('click', () => {
            burger.classList.remove('burger--active');
            mobileMenu.classList.remove('mobile-menu--active');
            document.body.style.overflow = '';
        });
    });

    /**
     * 4. HERO: ЭФФЕКТ ПЕЧАТИ (TypeIt)
     */
    const heroTitle = document.querySelector("#hero-title");
    if (heroTitle && window.TypeIt) {
        new TypeIt("#hero-title", {
            speed: 60,
            startDelay: 800,
            waitUntilVisible: true,
        })
        .type("Инновационная технология")
        .break()
        .type("<span style='color: #6e8efb'>нового поколения.</span>")
        .go();
    }

    /**
     * 5. ANIME.JS: МОРФИНГ КОНТУРОВ (Hero & Vision)
     */
    if (window.anime) {
        anime({
            targets: '.blob-svg path, #morph-path path, #morphing-path',
            d: [
                { value: 'M44.7,-76.4C58.2,-69.2,70.1,-59,79.1,-46.1C88.1,-33.2,94.2,-17.6,93.4,-2.2C92.6,13.1,84.9,28.2,75.4,42.4C65.9,56.6,54.5,69.9,40.4,77.1C26.3,84.3,9.5,85.4,-7.1,83.8C-23.7,82.2,-40.1,77.9,-54.2,69.7C-68.3,61.5,-80.1,49.4,-86.3,34.9Z' },
                { value: 'M41.5,-72.2C53.4,-65.7,62.5,-53.4,69.5,-40.3C76.5,-27.2,81.4,-13.6,81.8,0.2C82.2,14.1,78.1,28.2,70.1,40.1C62,52,50.1,61.7,36.9,69.1C23.7,76.5,9.4,81.6,-5.6,81.2C-20.6,80.8,-36.2,74.9,-49.4,65.8C-62.6,56.7,-73.4,44.5,-79.3,30.3C-85.1,16.2,-85.9,0.1,-82.7,-14.8C-79.6,-29.6,-72.4,-43.3,-61.4,-53.2C-50.4,-63,-35.5,-69,-21.5,-73.4C-7.4,-77.8,5.7,-80.6,20.3,-78.7C34.8,-76.9,41.5,-72.2Z' }
            ],
            easing: 'easeInOutSine',
            duration: 5000,
            loop: true,
            direction: 'alternate'
        });
    }

    /**
     * 6. COOKIE POPUP
     */
    const cookiePopup = document.getElementById('cookie-popup');
    const cookieBtn = document.getElementById('cookie-accept');

    if (cookiePopup && !localStorage.getItem('pluto_cookies_accepted')) {
        setTimeout(() => {
            cookiePopup.classList.add('cookie-popup--show');
        }, 3000);
    }

    if (cookieBtn) {
        cookieBtn.addEventListener('click', () => {
            localStorage.setItem('pluto_cookies_accepted', 'true');
            cookiePopup.classList.remove('cookie-popup--show');
        });
    }

    /**
     * 7. ФОРМА ОБРАТНОЙ СВЯЗИ + МА Т. КАПЧА
     */
    const feedbackForm = document.getElementById('feedback-form');
    const captchaLabel = document.getElementById('captcha-question');
    const n1 = Math.floor(Math.random() * 10) + 1;
    const n2 = Math.floor(Math.random() * 10) + 1;
    const sum = n1 + n2;

    if (captchaLabel) captchaLabel.textContent = `${n1} + ${n2} =`;

    if (feedbackForm) {
        feedbackForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const userAns = parseInt(document.getElementById('captcha-answer').value);
            const status = document.getElementById('form-status');

            if (userAns !== sum) {
                status.textContent = "Неверная капча. Попробуйте снова.";
                status.className = "form__status error";
                status.style.display = "block";
                return;
            }

            status.style.display = "block";
            status.className = "form__status";
            status.textContent = "Идет отправка...";

            setTimeout(() => {
                status.textContent = "Grazie! Сообщение успешно отправлено.";
                status.className = "form__status success";
                feedbackForm.reset();
            }, 1500);
        });
    }
});