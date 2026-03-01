<?php
/**
 * Dictionary Project - Connected to MySQL Database
 * Database: project
 */

require_once 'db.php';

// Get all words from database
$dictionaryWords = getAllWords($pdo);

// Convert to JSON for JavaScript
$wordsJson = json_encode($dictionaryWords);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dictionary Project</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <!-- HEADER -->
        <header class="header">
            <div class="header-content">
                <h1 class="header-title">Dictionary Project</h1>
                
                <div class="search-container">
                    <input 
                        type="text" 
                        id="searchInput" 
                        class="search-input" 
                        placeholder="Search words..."
                    >
                    <button class="search-btn">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="11" cy="11" r="8"></circle>
                            <path d="m21 21-4.35-4.35"></path>
                        </svg>
                    </button>
                </div>

                <nav class="nav-buttons">
                    <button class="nav-btn active" data-nav="dictionary">Dictionary</button>
                    <button class="nav-btn" data-nav="archive">Archive</button>
                    <button class="nav-btn" data-nav="saved">Saved</button>
                    <button class="theme-toggle" id="themeToggle" title="Toggle dark mode">
                        <span class="theme-icon">🌙</span>
                    </button>
                </nav>
            </div>
        </header>

        <div class="main-wrapper">
            <!-- SIDEBAR -->
            <aside class="sidebar">
                <div class="sidebar-header">
                    <h3 id="sidebarTitle">Words</h3>
                </div>
                <div class="sidebar-content" id="sidebarContent">
                    <!-- Dynamically populated by JavaScript -->
                </div>
            </aside>

            <!-- MAIN CONTENT AREA -->
            <main class="main-content">
                <div class="word-container" id="wordContainer">
                    <div class="welcome-message">
                        <h2>Welcome to Dictionary Project</h2>
                        <p>Select a word from the sidebar to view definitions, pronunciations, and examples.</p>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- Hidden data container for JavaScript -->
    <script>
        const data = <?php echo $wordsJson; ?>;
    </script>
    
    <script src="js/script.js"></script>
</body>
</html>
