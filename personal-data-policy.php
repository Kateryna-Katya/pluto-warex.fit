<?php

$fullDomain = strtolower($_SERVER['HTTP_HOST'] ?? '');
$fullDomain = explode(':', $fullDomain)[0];

$parts = explode('.', $fullDomain);
$domainSlug = count($parts) >= 2
        ? $parts[count($parts) - 2]
        : $fullDomain;

$domainTitle = ucwords(str_replace('-', ' ', $domainSlug));

?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $domainTitle ?> — Стратегии и Инновации</title>
    
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><path d='M50 5 L95 27.5 L95 72.5 L50 95 L5 72.5 L5 27.5 Z' fill='none' stroke='%23C0C0C0' stroke-width='2'/><circle cx='50' cy='50' r='15' fill='%236e8efb' opacity='0.6'/></svg>">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;1,400&family=Inter:wght@300;400;600&display=swap" rel="stylesheet">

    <script src="https://unpkg.com/lucide@latest"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">    
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header class="header">
        <div class="container header__container">
            <a href="./#hero" class="logo">
                <span class="logo__text"><?= $domainTitle ?></span>
            </a>
            
            <nav class="nav">
                <ul class="nav__list">
                    <li><a href="./#hero" class="nav__link">Главная</a></li>
                    <li><a href="./#vision" class="nav__link">Видение</a></li>
                    <li><a href="./#strategies" class="nav__link">Стратегии</a></li>
                    <li><a href="./#insights" class="nav__link">Инсайты</a></li>
                    <li><a href="./#about" class="nav__link">Экспертиза</a></li>
                </ul>
            </nav>

            <a href="./#contact" class="btn btn--outline header__btn">
                <span>Связаться</span>
            </a>

            <button class="burger" aria-label="Menu">
                <span></span>
            </button>
        </div>
    </header>
    <main class="legal-page">
    <section class="pages">
        <div class="container">
            <span class="sub-label" data-aos="fade-down">Privacy & Security</span>
            <h1 data-aos="fade-up">Политика обработки персональных данных</h1>

            <div class="legal-content">
                <div class="policy-intro" data-aos="fade-up">
                    <h2>1. Общие положения</h2>
                    <p>
                        Настоящая политика обработки персональных данных (далее —
                        «Политика») определяет порядок и условия обработки данных, 
                        предпринимаемые платформой <strong><?= $domainTitle ?></strong> (далее — «Оператор») 
                        в соответствии с европейскими стандартами (GDPR).
                    </p>
                    <p>
                        1.1. Обеспечение конфиденциальности и защиты прав Пользователей при 
                        обработке их данных является приоритетом для <strong><?= $domainTitle ?></strong>.
                    </p>
                    <p>
                        1.2. Политика распространяется на всю информацию, которую Оператор 
                        может получить о посетителях веб-сайта <strong><?= $fullDomain ?></strong>.
                    </p>
                </div>

                <div class="policy-section" data-aos="fade-up">
                    <h2>2. Основные понятия</h2>
                    <ul class="terminology-list">
                        <li>
                            <strong>Веб-сайт</strong> — совокупность графических и информационных 
                            материалов, доступных по адресу <strong><?= $fullDomain ?></strong>.
                        </li>
                        <li><strong>Пользователь</strong> — любой посетитель веб-сайта.</li>
                        <li>
                            <strong>Персональные данные</strong> — информация, предоставленная Пользователем 
                            в рамках запроса на консалтинговые услуги.
                        </li>
                    </ul>
                </div>

                <div class="policy-section" data-aos="fade-up">
                    <h2>3. Состав обрабатываемых данных</h2>
                    <div class="data-grid">
                        <div class="data-item">
                            <i data-lucide="user-check"></i>
                            <div>
                                <strong>Идентификационные данные:</strong>
                                <span>Имя, адрес электронной почты, контактный телефон.</span>
                            </div>
                        </div>
                        <div class="data-item">
                            <i data-lucide="database"></i>
                            <div>
                                <strong>Технические данные:</strong>
                                <span>Cookies, анонимизированный IP-адрес, тип браузера.</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="policy-section" data-aos="fade-up">
                    <h2>4. Цели обработки</h2>
                    <ul class="legal-list">
                        <li>Предоставление экспертной поддержки и ответов на запросы.</li>
                        <li>Персонализация контента блога и стратегий роста.</li>
                        <li>Информирование о новых инновационных технологиях и инсайтах.</li>
                        <li>Повышение удобства взаимодействия с платформой в странах ЕС.</li>
                    </ul>
                </div>

                <div class="policy-section" data-aos="fade-up">
                    <h2>5. Правовые основания</h2>
                    <p>Оператор обрабатывает данные на основании Вашего согласия, предоставленного через формы обратной связи, или на основании настроек безопасности Вашего браузера.</p>
                </div>

                <div class="policy-section contact-footer-policy" data-aos="fade-up">
                    <h2>6. Обратная связь</h2>
                    <p>По любым вопросам касательно защиты Ваших данных, пожалуйста, обращайтесь:</p>
                    <div class="policy-contact-box">
                        <a href="mailto:hello@<?= $fullDomain ?>" class="policy-mail">
                            <i data-lucide="mail"></i> hello@<?= $fullDomain ?>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>


    <footer class="footer">
        <div class="container">
            <div class="footer__grid">
                <div class="footer__col">
                    <div class="logo logo--footer"><?= $domainTitle ?></div>
                    <p class="footer__desc">Переосмыслите подход к развитию. Платформа года для тех, кто создает будущее сегодня.</p>
                </div>
                
                <div class="footer__col">
                    <h4 class="footer__title">Навигация</h4>
                    <ul class="footer__links">
                        <li><a href="./#hero">Главная</a></li>
                        <li><a href="./#vision">Видение</a></li>
                        <li><a href="./#strategies">Стратегии</a></li>
                        <li><a href="./#insights">Инсайты</a></li>
                    </ul>
                </div>

                <div class="footer__col">
                    <h4 class="footer__title">Документы</h4>
                    <ul class="footer__links">
                        <li><a href="./privacy.php">Privacy Policy</a></li>
                        <li><a href="./cookies.php">Cookie Policy</a></li>
                        <li><a href="./terms.php">Terms of Service</a></li>
                        <li><a href="./return.php">Return Policy</a></li>
                        <li><a href="./disclaimer.php">Disclaimer</a></li>
                        <li><a href="./contact.php">Contact Us</a></li>
                        <li><a href="./personal-data-policy.php">Data Policy</a></li>
                    </ul>
                </div>

                <div class="footer__col">
                    <h4 class="footer__title">Контакты</h4>
                    <ul class="footer__contact-info">
                        <li>
                            <i data-lucide="phone" class="icon-sm"></i>
                            <a href="tel:+390697637618">+39 06 9763 7618</a>
                        </li>
                        <li>
                            <i data-lucide="mail" class="icon-sm"></i>
                            <a href="mailto:hello@<?= $fullDomain ?>">hello@<?= $fullDomain ?></a>
                        </li>
                        <li>
                            <i data-lucide="map-pin" class="icon-sm"></i>
                            <span>Via dei Condotti, 61, 00187 Roma RM, Italy</span>
                        </li>
                    </ul>
                </div>
            </div>
            
            <div class="footer__bottom">
                <p>&copy; 2026 <?= $fullDomain ?>. Все права защищены.</p>
            </div>
        </div>
    </footer>
    <div class="mobile-menu">
        <div class="mobile-menu__inner">
            <ul class="mobile-menu__list">
                <li><a href="./#hero" class="mobile-menu__link">Главная</a></li>
                <li><a href="./#vision" class="mobile-menu__link">Видение</a></li>
                <li><a href="./#strategies" class="mobile-menu__link">Стратегии</a></li>
                <li><a href="./#insights" class="mobile-menu__link">Инсайты</a></li>
                <li><a href="./#about" class="mobile-menu__link">Экспертиза</a></li>
                <li><a href="./#contact" class="mobile-menu__link">Связаться</a></li>
            </ul>
        </div>
    </div>
    
    <div id="cookie-popup" class="cookie-popup">
        <div class="cookie-popup__content">
            <i data-lucide="shield-check" class="cookie-popup__icon"></i>
            <p class="cookie-popup__text">
                Этот сайт использует cookies для улучшения работы. Подробнее — в нашей <a href="./cookies.php">Cookie политике</a>.
            </p>
            <button id="cookie-accept" class="btn btn--primary btn--sm">Принять</button>
        </div>
    </div>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="https://unpkg.com/typeit@8.7.1/dist/index.umd.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/animejs/3.2.1/anime.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>
    <script src="script.js"></script>
</body>
</html>