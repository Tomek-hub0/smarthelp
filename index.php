<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SmartHelp - Ticket System</title>
    <!-- Main stylesheet linkage -->
    <link rel="stylesheet" href="style.css">
</head>
<body>

   <!-- Main wrapper card containing the full application layout -->
    <div class="app-card">
        
        <!-- Header / Branding Section -->
            <header class="zone-brand-header">
                <div class="logo">SMARTHELP</div>
                <h1 data-cz="TICKETOVÝ SYSTÉM" data-en="TICKET SYSTEM">TICKETOVÝ SYSTÉM</h1>
                <p class="subtitle" 
                data-cz="Narazili jste na problém, se kterým si nevíte rady?<br>Vyplňte formulář níže, popište nám situaci a zbytek nechte na nás." 
                data-en="Encountered a problem you can't solve?<br>Fill out the form below, describe the situation, and leave the rest to us.">
                    Narazili jste na problém, se kterým si nevíte rady?<br>
                    Vyplňte formulář níže, popište nám situaci a zbytek nechte na nás.
                </p>
            </header>

        <!-- Controls Section: Language switcher and Dark Mode toggle -->
        <div class="zone-controls">
            <div class="lang-switch">
                <span class="lang-option active" id="lang-cz">CZ</span>
                <span class="lang-divider">|</span>
                <span class="lang-option" id="lang-en">EN</span>
            </div>

            <button id="theme-switch" aria-label="Toggle dark mode">
                <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px"><path d="M480-120q-150 0-255-105T120-480q0-150 105-255t255-105q14 0 27.5 1t26.5 3q-41 29-65.5 75.5T444-660q0 90 63 153t153 63q55 0 101-24.5t75-65.5q2 13 3 26.5t1 27.5q0 150-105 255T480-120Z"/></svg>
                <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px"><path d="M338.5-338.5Q280-397 280-480t58.5-141.5Q397-680 480-680t141.5 58.5Q680-563 680-480t-58.5 141.5Q563-280 480-280t-141.5-58.5ZM200-440H40v-80h160v80Zm720 0H760v-80h160v80ZM440-760v-160h80v160h-80Zm0 720v-160h80v160h-80ZM256-650l-101-97 57-59 96 100-52 56Zm492 496-97-101 53-55 101 97-57 59Zm-98-550 97-101 59 57-100 96-56-52ZM154-212l101-97 55 53-97 101-59-57Z"/></svg>
            </button>
        </div>


        <!-- Form Input Section -->
        <section class="zone-form">
            <form action="process.php" method="POST">
                <div class="form-group">
                    <label for="user_name" data-cz="Jméno a příjmení" data-en="Full Name">Jméno a příjmení</label>
                    <input type="text" id="user_name" name="user_name" placeholder="např. David Novák" data-placeholder-cz="např. David Novák" data-placeholder-en="e.g. John Doe" required>
                </div>

                <div class="form-group">
                    <label for="user_email" data-cz="E-mailová adresa" data-en="Email Address">E-mailová adresa</label>
                    <input type="email" id="user_email" name="user_email" placeholder="např. davidnovak@email.cz" data-placeholder-cz="např. davidnovak@email.cz" data-placeholder-en="e.g. johndoe@email.com" required>
                </div>

                <div class="form-group">
                    <label for="description" data-cz="Popis problému / požadavku" data-en="Description of the issue / request">Popis problému / požadavku</label>
                    <textarea id="description" name="description" rows="5" placeholder="Podrobně popište váš problém..." data-placeholder-cz="Podrobně popište váš problém..." data-placeholder-en="Describe your issue in detail..." required></textarea>
                </div>

                <button type="submit" class="btn-submit" data-cz="Odeslat tiket" data-en="Submit Ticket">Odeslat tiket</button>
            </form>
        </section>

        <!-- Interactive AI Sidebar Section -->
        <section class="zone-ai-interactive">
                <div class="robot-container">
                    <div class="help-trigger">?</div>
                    <img src="ai_bot.png" alt="AI Robot" class="robot-img">
                    
                    <div class="info-card">
                        <div class="info-card-header" data-cz="Jak funguje naše AI podpora" data-en="How our AI support works">Jak funguje naše AI podpora</div>
                        <div class="info-card-body">
                            
                            <div class="step">
                                <span class="step-num">1.</span>
                                <div class="step-text">
                                    <strong data-cz="ODESLÁNÍ" data-en="SUBMISSION">ODESLÁNÍ</strong>
                                    <p data-cz="Vyplníte formulář a odešlete tiket do systému." data-en="Fill out the form and submit the ticket to the system.">Vyplníte formulář a odešlete tiket do systému.</p>
                                </div>
                            </div>
                            
                            <div class="step">
                                <span class="step-num">2.</span>
                                <div class="step-text">
                                    <strong data-cz="ANALÝZA" data-en="ANALYSIS">ANALÝZA</strong>
                                    <p data-cz="Naše AI okamžitě vyhodnotí prioritu a typ problému." data-en="Our AI evaluates the priority and type of issue.">Naše AI okamžitě vyhodnotí prioritu a typ problému.</p>
                                </div>
                            </div>
                            
                            <div class="step">
                                <span class="step-num">3.</span>
                                <div class="step-text">
                                    <strong data-cz="NÁVRH" data-en="PROPOSAL">NÁVRH</strong>
                                    <p data-cz="Systém vám rovnou nabídne okamžité řešení." data-en="The system will instantly offer you a solution.">Systém vám rovnou nabídne okamžité řešení.</p>
                                </div>
                            </div>
                            
                            <div class="step">
                                <span class="step-num">4.</span>
                                <div class="step-text">
                                    <strong data-cz="PŘEDÁNÍ" data-en="HANDOVER">PŘEDÁNÍ</strong>
                                    <p data-cz="Pokud to nestačí, tiket přebírá náš IT technik." data-en="If that is not enough, our IT technician takes over the ticket.">Pokud to nestačí, tiket přebírá náš IT technik.</p>
                                </div>
                            </div>
                            
                        </div>
                    </div>
                </div>
        </section>

    </div>

</body>
</html>

<script>
    // --- 1. Dark Mode Logic ---
    const themeButton = document.getElementById('theme-switch');

    // Apply saved theme preference on page load
    if (localStorage.getItem('theme') === 'dark') {
        document.body.classList.add('dark-mode');
    }

    // Toggle theme and update localStorage preference
    themeButton.addEventListener('click', () => {
        document.body.classList.toggle('dark-mode');
        if (document.body.classList.contains('dark-mode')) {
            localStorage.setItem('theme', 'dark');
        } else {
            localStorage.setItem('theme', 'light');
        }
    });

    // --- 2. Multi-language Logic ---
    const btnCz = document.getElementById('lang-cz');
    const btnEn = document.getElementById('lang-en');

    function setLanguage(lang) {
        // Persist language choice in localStorage
        localStorage.setItem('lang', lang);

        // Highlight the currently selected language button toggle
        if (lang === 'en') {
            btnEn.classList.add('active');
            btnCz.classList.remove('active');
        } else {
            btnCz.classList.add('active');
            btnEn.classList.remove('active');
        }

        // Cycle through elements containing translations and swap text contents
        document.querySelectorAll('[data-cz]').forEach(el => {
            el.innerHTML = el.getAttribute(`data-${lang}`);
        });

        // Cycle through fields and update placeholder texts
        document.querySelectorAll('[data-placeholder-cz]').forEach(el => {
            el.placeholder = el.getAttribute(`data-placeholder-${lang}`);
        });
    }

    // Set interactive event click listeners for language switches
    btnCz.addEventListener('click', () => setLanguage('cz'));
    btnEn.addEventListener('click', () => setLanguage('en'));

    // Initialization check on load to detect pre-existing user choice
    const savedLang = localStorage.getItem('lang') || 'cz';
    setLanguage(savedLang);
</script>