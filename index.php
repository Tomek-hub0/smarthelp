<!DOCTYPE html>
<!-- Dynamic language selection handling will be managed via the client script -->
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SmartHelp - Ticket System</title>
    
    <!-- Main application global styles -->
    <link rel="stylesheet" href="css/style.css">

    <!-- Isolated styles dedicated exclusively to the AI Robot component and drawer card layout -->
    <style>
        .zone-ai-interactive {
            grid-column: 2;
            grid-row: 2;
            align-self: start;
            display: flex;
            justify-content: center;
            width: 100%;
            height: 312px;
            overflow: visible;
            margin-top: -50px;
        }

        .robot-container {
            position: relative;
            width: 100%;
            max-width: 380px;
            height: 100%;
            display: flex;
            justify-content: center;
            align-items: flex-end;
        }

        .robot-img {
            width: 350px;
            height: auto;
            z-index: 1;
            transform: translateY(0px);
            transition: transform 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.1), opacity 0.4s;
        }

        .help-trigger {
            position: absolute;
            top: 1px;
            right: 30px;
            width: 46px;
            height: 46px;
            background-color: #0084FF;
            color: #ffffff;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            font-weight: bold;
            font-size: 22px;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(0, 132, 255, 0.3);
            z-index: 4;
            transition: transform 0.2s, opacity 0.2s;
        }

        .help-trigger:hover { 
            transform: scale(1.1); 
        }

        .info-card {
            position: absolute;
            bottom: -360px;
            width: 100%;
            background: var(--bg-card);
            border: 2px solid #0084FF;
            border-radius: 20px;
            overflow: hidden;
            opacity: 0;
            pointer-events: none;
            box-shadow: 0 10px 30px rgba(0, 132, 255, 0.15);
            transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
            z-index: 2;
        }

        .info-card-header {
            background-color: #0084FF;
            color: #ffffff;
            text-align: center;
            padding: 12px;
            font-size: 16px;
            font-weight: 600;
        }

        .info-card-body {
            padding: 14px 18px;
            display: flex;
            flex-direction: column;
            gap: 16px; 
        }

        .step { 
            display: flex; 
            gap: 12px; 
            align-items: flex-start; 
        }

        .step-num {
            background-color: rgba(0, 132, 255, 0.1);
            color: #0084FF;
            font-weight: bold;
            font-size: 14px;
            width: 26px; 
            height: 26px;
            border-radius: 50%;
            display: flex; 
            justify-content: center; 
            align-items: center;
            flex-shrink: 0;
        }

        .step-text { 
            flex: 1; 
        }

        .step-text strong { 
            font-size: 13px;
            color: #0084FF; 
            display: block; 
            margin-bottom: 2px; 
            letter-spacing: 0.5px; 
        }

        .step-text p { 
            font-size: 13px;
            color: var(--text-label); 
            line-height: 1.4; 
            margin: 0; 
        }

        .robot-container:hover .info-card {
            opacity: 1;
            pointer-events: auto;
            bottom: 0px; 
        }

        .robot-container:hover .robot-img {
            transform: translateY(-110px) scale(0.7);
            opacity: 1;
        }

        .robot-container:hover .help-trigger {
            opacity: 0;
            pointer-events: none;
        }
    </style>
</head>
<body>

    <!-- Main wrapper card containing the full application layout -->
    <div class="app-card">
        
        <!-- Header / Branding Section -->
        <header class="zone-brand-header">
            <div class="logo">SMARTHELP</div>
            <h1 data-cz="TICKETOVÝ SYSTÉM" data-en="TICKET SYSTEM">TICKET SYSTEM</h1>
            <p class="subtitle" 
               data-cz="Narazili jste na problém, se kterým si nevíte rady?<br>Vyplňte formulář níže, popište nám situaci a zbytek nechte na nás." 
               data-en="Encountered a problem you can't solve?<br>Fill out the form below, describe the situation, and leave the rest to us.">
                Encountered a problem you can't solve?<br>
                Fill out the form below, describe the situation, and leave the rest to us.
            </p>
        </header>

        <!-- Controls Section: Language switcher and Dark Mode toggle -->
        <div class="zone-controls">
            <div class="lang-switch">
                <span class="lang-option" id="lang-cz">CZ</span>
                <span class="lang-divider">|</span>
                <span class="lang-option active" id="lang-en">EN</span>
            </div>

            <button id="theme-switch" aria-label="Toggle dark mode">
                <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#e3e3e3"><path d="M480-120q-150 0-255-105T120-480q0-150 105-255t255-105q14 0 27.5 1t26.5 3q-41 29-65.5 75.5T444-660q0 90 63 153t153 63q55 0 101-24.5t75-65.5q2 13 3 26.5t1 27.5q0 150-105 255T480-120Z"/></svg>
                <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px"><path d="M338.5-338.5Q280-397 280-480t58.5-141.5Q397-680 480-680t141.5 58.5Q680-563 680-480t-58.5 141.5Q563-280 480-280t-141.5-58.5ZM200-440H40v-80h160v80Zm720 0H760v-80h160v80ZM440-760v-160h80v160h-80Zm0 720v-160h80v160h-80ZM256-650l-101-97 57-59 96 100-52 56Zm492 496-97-101 53-55 101 97-57 59Zm-98-550 97-101 59 57-100 96-56-52ZM154-212l101-97 55 53-97 101-59-57Z"/></svg>
            </button>
        </div>

        <!-- Form Input Section -->
        <section class="zone-form">
            <form action="process.php" method="POST">
                <div class="form-group">
                    <label for="user_name" data-cz="Jméno a příjmení" data-en="Full Name">Full Name</label>
                    <input type="text" id="user_name" name="user_name" placeholder="e.g. John Doe" data-placeholder-cz="např. David Novák" data-placeholder-en="e.g. John Doe" required>
                </div>

                <div class="form-group">
                    <label for="user_email" data-cz="E-mailová adresa" data-en="Email Address">Email Address</label>
                    <input type="email" id="user_email" name="user_email" placeholder="e.g. johndoe@email.com" data-placeholder-cz="např. davidnovak@email.cz" data-placeholder-en="e.g. johndoe@email.com" required>
                </div>

                <div class="form-group">
                    <label for="description" data-cz="Popis problému / požadavku" data-en="Description of the issue / request">Description of the issue / request</label>
                    <textarea id="description" name="description" rows="5" placeholder="Describe your issue in detail..." data-placeholder-cz="Podrobně popište váš problém..." data-placeholder-en="Describe your issue in detail..." required></textarea>
                </div>

                <button type="submit" class="btn-submit" data-cz="Odeslat ticket" data-en="Submit Ticket">Submit Ticket</button>
            </form>
        </section>

        <!-- Interactive AI Sidebar Section -->
        <section class="zone-ai-interactive">
            <div class="robot-container">
                <div class="help-trigger">?</div>
                <img src="assets/ai_bot.png" alt="AI Robot" class="robot-img">
                
                <div class="info-card">
                    <div class="info-card-header" data-cz="Jak funguje naše AI podpora" data-en="How our AI support works">How our AI support works</div>
                    <div class="info-card-body">
                        
                        <div class="step">
                            <span class="step-num">1.</span>
                            <div class="step-text">
                                <strong data-cz="ODESLÁNÍ" data-en="SUBMISSION">SUBMISSION</strong>
                                <p data-cz="Vyplníte formulář a odešlete ticket do systému." data-en="Fill out the form and submit the ticket to the system.">Fill out the form and submit the ticket to the system.</p>
                            </div>
                        </div>
                        
                        <div class="step">
                            <span class="step-num">2.</span>
                            <div class="step-text">
                                <strong data-cz="ANALÝZA" data-en="ANALYSIS">ANALYSIS</strong>
                                <p data-cz="Naše AI okamžitě vyhodnotí prioritu a typ problému." data-en="Our AI evaluates the priority and type of issue.">Our AI evaluates the priority and type of issue.</p>
                            </div>
                        </div>
                        
                        <div class="step">
                            <span class="step-num">3.</span>
                            <div class="step-text">
                                <strong data-cz="NÁVRH" data-en="PROPOSAL">PROPOSAL</strong>
                                <p data-cz="Systém vám rovnou nabídne okamžité řešení." data-en="The system will instantly offer you a solution.">The system will instantly offer you a solution.</p>
                            </div>
                        </div>
                        
                        <div class="step">
                            <span class="step-num">4.</span>
                            <div class="step-text">
                                <strong data-cz="PŘEDÁNÍ" data-en="HANDOVER">HANDOVER</strong>
                                <p data-cz="Pokud to nestačí, ticket přebírá náš IT technik." data-en="If that is not enough, our IT technician takes over the ticket.">If that is not enough, our IT technician takes over the ticket.</p>
                            </div>
                        </div>
                        
                    </div>
                </div>
            </div>
        </section>

    </div>

    <!-- Global application logic script linkage (Kept at the bottom so the DOM can load first) -->
    <script src="js/app.js"></script>
</body>
</html>