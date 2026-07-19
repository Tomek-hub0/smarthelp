# SmartHelp - Smart Ticket System with AI Analysis

SmartHelp is a modern, responsive web application built to streamline IT support requests. It captures user issues through a clean interface, automatically analyzes and classifies the tickets using the Gemini AI API, and logs everything securely into a PostgreSQL database for administrators to manage.

---

##  Key Features

* **AI-Powered Analysis:** Instantly determines the category and priority of incoming tickets and proposes an immediate solution using `gemini-flash`.
* **Admin Dashboard:** Features real-time visual analytics and tracking components built with Chart.js.
* **Global Configuration Management:** Shared `js/app.js` module architecture handling theme switching (Dark Mode) across all interfaces.
* **Automated Notifications:** Native mail routing pipelines that dispatch final technical updates directly to users upon resolution.
* **Clean Code Architecture:** Completely refactored codebase with a modular layout and fully secure database parameterized statements.

---

## Interface Preview

### AI Assistant Component
The user interface features an interactive, smooth CSS-animated AI guide that reveals system processes on hover.

![SmartHelp AI Bot](assets/ai_bot.png)

---

##  Technology Stack

* **Backend:** PHP (PDO PostgreSQL)
* **Database:** PostgreSQL
* **Frontend:** Standard HTML5, CSS3 Grid/Flexbox, Native JavaScript (ES6)
* **API Integration:** Google Gemini API (`gemini-flash-latest`)
* **Visualization:** Chart.js

---

##  Installation & Setup

1. **Clone the repository:**

    git clone https://github.com/your-username/smarthelp.git

2. **Database Setup:**
Import the structural layout variables and tables into your PostgreSQL instance.

3. **Configuration:**
Create a secure `config.php` file in the root directory (this file is automatically ignored by Git to keep your credentials safe):

    <?php
    define('DB_HOST', 'localhost');
    define('DB_PORT', '5432');
    define('DB_NAME', 'your_db_name');
    define('DB_USER', 'your_db_user');
    define('DB_PASSWORD', 'your_db_password');
    define('GEMINI_API_KEY', 'your_gemini_api_key');

4. **Run Local Server:**
Deploy the directory workspace using Apache/XAMPP or your preferred local system environment.
