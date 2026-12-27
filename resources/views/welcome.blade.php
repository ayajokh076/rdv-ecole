<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>RDV École | Plateforme de gestion des rendez-vous</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
            scroll-padding-top: 85px;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: #F7F9F7;
            color: #304A40;
            overflow-x: hidden;
        }

        a {
            text-decoration: none;
        }

        button {
            font-family: inherit;
        }

        /* NAVBAR */

        .navbar {
            width: 100%;
            padding: 18px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: white;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 2px 15px rgba(0,0,0,0.03);
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 11px;
        }

        .logo-icon {
            width: 43px;
            height: 43px;
            background: #477C69;
            color: white;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 23px;
        }

        .logo-name {
            font-size: 21px;
            font-weight: 800;
            color: #304A40;
        }

        .logo-name span {
            color: #477C69;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 30px;
        }

        .nav-links a {
            color: #687C72;
            font-size: 13px;
            font-weight: 600;
            transition: 0.3s;
        }

        .nav-links a:hover {
            color: #477C69;
        }

        .nav-buttons {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .btn {
            display: inline-block;
            padding: 12px 21px;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 700;
            transition: 0.3s;
        }

        .btn-login {
            color: #477C69;
            border: 1px solid #477C69;
        }

        .btn-login:hover {
            background: #EDF5F0;
        }

        .btn-register {
            background: #477C69;
            color: white;
        }

        .btn-register:hover {
            background: #345E4F;
            transform: translateY(-2px);
        }

        .menu-toggle {
            display: none;
            background: #EAF3ED;
            color: #477C69;
            border: none;
            border-radius: 9px;
            width: 42px;
            height: 42px;
            font-size: 23px;
            cursor: pointer;
        }

        /* HERO */

        .hero {
            padding: 90px 7% 100px;
            display: grid;
            grid-template-columns: 1.1fr 0.9fr;
            align-items: center;
            gap: 60px;
            background: linear-gradient(135deg, #F4F8F4, #EAF2EC);
        }

        .hero-badge {
            display: inline-block;
            background: white;
            color: #477C69;
            padding: 9px 15px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 25px;
        }

        .hero h1 {
            font-size: clamp(35px, 4.5vw, 57px);
            line-height: 1.18;
            font-weight: 800;
            color: #304A40;
            margin-bottom: 23px;
        }

        .hero h1 span {
            color: #477C69;
        }

        .hero-description {
            max-width: 520px;
            color: #71847A;
            font-size: 15px;
            line-height: 1.9;
            margin-bottom: 30px;
        }

        .hero-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 13px;
        }

        .btn-hero {
            background: #477C69;
            color: white;
            padding: 15px 24px;
        }

        .btn-hero:hover {
            background: #345E4F;
            transform: translateY(-2px);
        }

        .btn-more {
            background: white;
            color: #477C69;
            padding: 15px 24px;
        }

        .hero-image {
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .illustration {
            width: 100%;
            max-width: 440px;
            min-height: 350px;
            background: white;
            border-radius: 28px;
            padding: 28px;
            box-shadow: 0 20px 55px rgba(49, 84, 66, 0.10);
        }

        .illustration-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 28px;
        }

        .illustration-header strong {
            font-size: 17px;
        }

        .calendar-icon {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: #EAF3ED;
            color: #477C69;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 21px;
        }

        .calendar-grid {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 9px;
            text-align: center;
            margin-bottom: 25px;
        }

        .calendar-grid span {
            padding: 11px 0;
            border-radius: 9px;
            font-size: 12px;
            color: #82918A;
        }

        .calendar-grid .day {
            color: #304A40;
            font-weight: 700;
        }

        .calendar-grid .active {
            background: #477C69;
            color: white;
            font-weight: 700;
        }

        .appointment-card {
            background: #F2F7F3;
            padding: 16px;
            border-radius: 13px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
        }

        .appointment-card strong {
            display: block;
            font-size: 12px;
            margin-bottom: 5px;
        }

        .appointment-card small {
            color: #82918A;
            font-size: 10px;
        }

        .confirmed {
            background: #DDF1E4;
            color: #327653;
            padding: 7px 9px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
            white-space: nowrap;
        }

        /* GENERAL SECTIONS */

        .section {
            padding: 85px 7%;
        }

        .section-heading {
            text-align: center;
            max-width: 620px;
            margin: 0 auto 48px;
        }

        .section-heading small {
            color: #477C69;
            font-weight: 800;
            font-size: 12px;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .section-heading h2 {
            font-size: 34px;
            color: #304A40;
            margin: 13px 0;
        }

        .section-heading p {
            color: #82918A;
            font-size: 14px;
            line-height: 1.8;
        }

        /* FEATURES */

        .features {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 22px;
        }

        .feature-card {
            background: white;
            padding: 30px;
            border-radius: 17px;
            border: 1px solid #EDF1ED;
            transition: 0.3s;
        }

        .feature-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 15px 35px rgba(48,74,64,0.07);
        }

        .feature-icon {
            width: 52px;
            height: 52px;
            border-radius: 14px;
            background: #EAF3ED;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            margin-bottom: 22px;
        }

        .feature-card h3 {
            font-size: 17px;
            margin-bottom: 12px;
        }

        .feature-card p {
            color: #82918A;
            font-size: 13px;
            line-height: 1.8;
        }

        /* ABOUT */

        .about-section {
            background: white;
        }

        .about-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 65px;
            align-items: center;
        }

        .about-image {
            position: relative;
        }

        .about-image img {
            width: 100%;
            height: 390px;
            object-fit: cover;
            border-radius: 22px;
            box-shadow: 0 15px 40px rgba(48,74,64,0.10);
        }

        .about-label {
            position: absolute;
            bottom: 20px;
            left: 20px;
            background: white;
            color: #477C69;
            padding: 13px 18px;
            border-radius: 12px;
            font-size: 13px;
            font-weight: 800;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        }

        .about-text small {
            color: #477C69;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .about-text h2 {
            font-size: 34px;
            line-height: 1.3;
            margin: 15px 0 20px;
            color: #304A40;
        }

        .about-text p {
            color: #82918A;
            font-size: 14px;
            line-height: 1.9;
            margin-bottom: 16px;
        }

        .about-points {
            list-style: none;
            margin-top: 22px;
        }

        .about-points li {
            margin-bottom: 14px;
            font-size: 14px;
            font-weight: 600;
            color: #50695D;
        }

        .about-points li span {
            color: #477C69;
            margin-right: 9px;
            font-weight: 800;
        }

        /* HOW IT WORKS */

        .how-section {
            background: #EDF4EF;
        }

        .steps {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
        }

        .step {
            text-align: center;
            padding: 25px;
        }

        .step-number {
            width: 55px;
            height: 55px;
            margin: 0 auto 20px;
            border-radius: 50%;
            background: #477C69;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            font-weight: 800;
        }

        .step h3 {
            margin-bottom: 10px;
            font-size: 17px;
        }

        .step p {
            color: #82918A;
            font-size: 13px;
            line-height: 1.8;
        }

        /* CTA */

        .cta {
            padding: 75px 7%;
        }

        .cta-box {
            background: #477C69;
            border-radius: 22px;
            padding: 55px 25px;
            color: white;
            text-align: center;
        }

        .cta-box h2 {
            font-size: 31px;
            margin-bottom: 15px;
        }

        .cta-box p {
            color: #E2EEE6;
            font-size: 14px;
            margin-bottom: 25px;
        }

        .cta-box .btn {
            background: white;
            color: #477C69;
            padding: 14px 24px;
        }

        .cta-box .btn:hover {
            transform: translateY(-3px);
        }

        /* FOOTER */

        footer {
            background: #263D34;
            color: white;
            padding: 35px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
        }

        footer p {
            color: #B7C8BD;
            font-size: 12px;
        }

        footer a {
            color: #DDE9E0;
            font-size: 12px;
        }

        footer a:hover {
            color: white;
        }

        /* ANIMATIONS */

        .reveal {
            opacity: 0;
            transform: translateY(30px);
            transition: opacity 0.7s ease, transform 0.7s ease;
        }

        .reveal.visible {
            opacity: 1;
            transform: translateY(0);
        }

        /* RESPONSIVE */

        @media(max-width: 900px) {

            .hero {
                grid-template-columns: 1fr;
                text-align: center;
            }

            .hero-description {
                margin-left: auto;
                margin-right: auto;
            }

            .hero-buttons {
                justify-content: center;
            }

            .hero-image {
                margin-top: 15px;
            }

            .features {
                grid-template-columns: repeat(2, 1fr);
            }

            .about-content {
                grid-template-columns: 1fr;
                gap: 35px;
            }

            .about-image img {
                height: 350px;
            }

            .nav-links {
                display: none;
                position: absolute;
                top: 78px;
                left: 0;
                width: 100%;
                background: white;
                padding: 22px 7%;
                flex-direction: column;
                align-items: flex-start;
                gap: 20px;
                box-shadow: 0 10px 20px rgba(0,0,0,0.06);
            }

            .nav-links.open {
                display: flex;
            }

            .menu-toggle {
                display: block;
            }
        }

        @media(max-width: 600px) {

            .navbar {
                padding: 15px 5%;
                flex-wrap: wrap;
            }

            .logo-name {
                font-size: 17px;
            }

            .nav-buttons {
                gap: 7px;
            }

            .nav-buttons .btn {
                padding: 10px 12px;
                font-size: 11px;
            }

            .hero {
                padding: 65px 6%;
            }

            .hero h1 {
                font-size: 36px;
            }

            .illustration {
                padding: 18px;
                min-height: auto;
            }

            .section {
                padding: 65px 6%;
            }

            .section-heading h2 {
                font-size: 27px;
            }

            .features,
            .steps {
                grid-template-columns: 1fr;
            }

            .about-text h2 {
                font-size: 27px;
            }

            .about-image img {
                height: 270px;
            }

            .cta {
                padding: 55px 6%;
            }

            .cta-box h2 {
                font-size: 25px;
            }

            footer {
                text-align: center;
                justify-content: center;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            html {
                scroll-behavior: auto;
            }

            .reveal {
                opacity: 1;
                transform: none;
                transition: none;
            }
        }

    </style>
</head>

<body>

<!-- NAVBAR -->

<header class="navbar">

    <a href="{{ route('welcome') }}" class="logo">
        <div class="logo-icon">✚</div>

        <div class="logo-name">
            RDV <span>École</span>
        </div>
    </a>

    <nav class="nav-links" id="navLinks">
        <a href="#accueil">Accueil</a>
        <a href="#fonctionnalites">Fonctionnalités</a>
        <a href="#apropos">À propos</a>
        <a href="#contact">Contact</a>
    </nav>

    <div class="nav-buttons">

        <a href="{{ route('login') }}" class="btn btn-login">
            Connexion
        </a>

        <a href="{{ route('register') }}" class="btn btn-register">
            Créer un compte
        </a>

        <button class="menu-toggle" id="menuToggle" aria-label="Ouvrir le menu" aria-expanded="false">
            ☰
        </button>

    </div>

</header>


<!-- HERO -->

<section class="hero" id="accueil">

    <div class="hero-content reveal">

        <div class="hero-badge">
            ✦ Plateforme de gestion scolaire
        </div>

        <h1>
            Simplifiez la gestion de vos
            <span>rendez-vous scolaires.</span>
        </h1>

        <p class="hero-description">
            RDV École est une plateforme qui facilite la prise de rendez-vous
            entre les étudiants, les professeurs et l'administration.
            Organisez vos demandes et gérez vos disponibilités dans un seul espace.
        </p>

        <div class="hero-buttons">

            <a href="{{ route('register') }}" class="btn btn-hero">
                Commencer maintenant →
            </a>

            <a href="#fonctionnalites" class="btn btn-more">
                Découvrir la plateforme
            </a>

        </div>

    </div>


    <div class="hero-image reveal">

        <div class="illustration">

            <div class="illustration-header">

                <div>
                    <strong>Mon calendrier</strong>
                    <p style="font-size:11px;color:#82918A;margin-top:5px;">
                        Gestion des rendez-vous
                    </p>
                </div>

                <div class="calendar-icon">▦</div>

            </div>

            <div class="calendar-grid">

                <span class="day">Lun</span>
                <span class="day">Mar</span>
                <span class="day">Mer</span>
                <span class="day">Jeu</span>
                <span class="day">Ven</span>
                <span class="day">Sam</span>
                <span class="day">Dim</span>

                <span>1</span>
                <span>2</span>
                <span>3</span>
                <span class="active">4</span>
                <span>5</span>
                <span>6</span>
                <span>7</span>

                <span>8</span>
                <span>9</span>
                <span>10</span>
                <span>11</span>
                <span>12</span>
                <span>13</span>
                <span>14</span>

            </div>

            <div class="appointment-card">

                <div>
                    <strong>Rendez-vous avec un professeur</strong>
                    <small>10:00 - 10:30 · Bureau 02</small>
                </div>

                <span class="confirmed">Confirmé</span>

            </div>

        </div>

    </div>

</section>


<!-- FEATURES -->

<section class="section" id="fonctionnalites">

    <div class="section-heading reveal">

        <small>Nos fonctionnalités</small>

        <h2>Tout ce dont vous avez besoin</h2>

        <p>
            Une solution simple pour organiser les rendez-vous et faciliter
            la communication au sein de votre établissement.
        </p>

    </div>


    <div class="features">

        <div class="feature-card reveal">
            <div class="feature-icon">📅</div>
            <h3>Prise de rendez-vous</h3>
            <p>
                Les étudiants peuvent envoyer leurs demandes de rendez-vous
                avec les professeurs ou les services administratifs.
            </p>
        </div>

        <div class="feature-card reveal">
            <div class="feature-icon">🕒</div>
            <h3>Gestion des disponibilités</h3>
            <p>
                Les professeurs peuvent organiser leurs horaires et définir
                leurs périodes de disponibilité.
            </p>
        </div>

        <div class="feature-card reveal">
            <div class="feature-icon">🔔</div>
            <h3>Notifications</h3>
            <p>
                Recevez des notifications concernant les demandes,
                les acceptations et les refus de rendez-vous.
            </p>
        </div>

        <div class="feature-card reveal">
            <div class="feature-icon">📊</div>
            <h3>Tableau de bord</h3>
            <p>
                Consultez les informations importantes et suivez
                les activités depuis un espace personnalisé.
            </p>
        </div>

        <div class="feature-card reveal">
            <div class="feature-icon">📆</div>
            <h3>Calendrier</h3>
            <p>
                Visualisez les rendez-vous et organisez les activités
                selon les dates et les statuts.
            </p>
        </div>

        <div class="feature-card reveal">
            <div class="feature-icon">📄</div>
            <h3>Rapports et statistiques</h3>
            <p>
                Consultez les statistiques et exportez les informations
                importantes au format PDF.
            </p>
        </div>

    </div>

</section>


<!-- ABOUT -->

<section class="section about-section" id="apropos">

    <div class="about-content">

        <div class="about-image reveal">

            <img
                src="https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1000&q=85"
                alt="Étudiants dans un établissement universitaire"
                loading="lazy"
            >

            <div class="about-label">
                RDV École · Une organisation simplifiée
            </div>

        </div>


        <div class="about-text reveal">

            <small>À propos de nous</small>

            <h2>Une meilleure organisation pour votre établissement.</h2>

            <p>
                RDV École est une plateforme web conçue pour faciliter
                la gestion des rendez-vous au sein d'un établissement scolaire.
            </p>

            <p>
                Elle permet aux étudiants de prendre rendez-vous avec les
                professeurs ou les services administratifs, tout en offrant
                aux responsables un espace pour gérer les demandes,
                les disponibilités et les activités.
            </p>

            <p>
                Notre objectif est de simplifier les échanges, de gagner du temps
                et d'améliorer l'organisation de la vie scolaire grâce à une
                solution numérique simple et accessible.
            </p>

            <ul class="about-points">
                <li><span>✓</span> Une gestion centralisée des rendez-vous</li>
                <li><span>✓</span> Un espace adapté à chaque utilisateur</li>
                <li><span>✓</span> Un suivi simple et organisé des demandes</li>
            </ul>

        </div>

    </div>

</section>


<!-- HOW IT WORKS -->

<section class="section how-section">

    <div class="section-heading reveal">

        <small>Comment ça marche ?</small>

        <h2>Simple en trois étapes</h2>

        <p>
            Accédez facilement aux fonctionnalités de la plateforme
            grâce à un parcours simple et organisé.
        </p>

    </div>


    <div class="steps">

        <div class="step reveal">

            <div class="step-number">1</div>

            <h3>Créez votre compte</h3>

            <p>
                Inscrivez-vous sur la plateforme pour accéder
                à votre espace personnel.
            </p>

        </div>


        <div class="step reveal">

            <div class="step-number">2</div>

            <h3>Envoyez une demande</h3>

            <p>
                Choisissez un professeur ou un service administratif
                et envoyez votre demande de rendez-vous.
            </p>

        </div>


        <div class="step reveal">

            <div class="step-number">3</div>

            <h3>Suivez votre rendez-vous</h3>

            <p>
                Consultez le statut de votre demande et recevez
                les notifications de confirmation.
            </p>

        </div>

    </div>

</section>


<!-- CTA -->

<section class="cta" id="contact">

    <div class="cta-box reveal">

        <h2>Prêt à simplifier vos rendez-vous ?</h2>

        <p>
            Rejoignez RDV École et profitez d'une gestion plus simple et organisée.
        </p>

        <a href="{{ route('register') }}" class="btn">
            Créer mon compte →
        </a>

    </div>

</section>


<!-- FOOTER -->

<footer>

    <a href="{{ route('welcome') }}" class="logo">

        <div class="logo-icon">✚</div>

        <div class="logo-name" style="color:white;">
            RDV <span>École</span>
        </div>

    </a>

    <p>
        © {{ date('Y') }} RDV École. Tous droits réservés.
    </p>

    <a href="{{ route('login') }}">
        Espace utilisateur
    </a>

</footer>


<!-- JAVASCRIPT -->

<script>

    // Menu mobile

    const menuToggle = document.getElementById('menuToggle');
    const navLinks = document.getElementById('navLinks');

    menuToggle.addEventListener('click', function () {

        navLinks.classList.toggle('open');

        const isOpen = navLinks.classList.contains('open');

        menuToggle.textContent = isOpen ? '✕' : '☰';
        menuToggle.setAttribute('aria-expanded', isOpen);

    });


    // Fermer le menu après le clic sur un lien

    document.querySelectorAll('.nav-links a').forEach(function (link) {

        link.addEventListener('click', function () {

            navLinks.classList.remove('open');

            menuToggle.textContent = '☰';
            menuToggle.setAttribute('aria-expanded', 'false');

        });

    });


    // Animations au défilement

    const observer = new IntersectionObserver(function (entries) {

        entries.forEach(function (entry) {

            if (entry.isIntersecting) {

                entry.target.classList.add('visible');

                observer.unobserve(entry.target);

            }

        });

    }, {
        threshold: 0.12
    });


    document.querySelectorAll('.reveal').forEach(function (element) {

        observer.observe(element);

    });

</script>

</body>
</html>
