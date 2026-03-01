# Dictionary Project - UI Only Web Application

## 📋 Project Description

A clean, academic-style dictionary web application built with PHP (structure only), CSS (design), and JavaScript (UI interactions). This is a **UI-only prototype** with no backend logic or database connectivity yet.

## 🎨 Design Features

- **Clean White Background** with Dark Red (#8B0000) accents
- **Serif Fonts** (Georgia) for word titles - professional dictionary aesthetic
- **Responsive Layout** using Flexbox and CSS Grid
- **Smooth Hover Animations** and transitions
- **Merriam-Webster Style** inspired academic layout

## 🗂️ Project Structure

```
project/
├── index.php              # Main PHP file with HTML structure and sample data
├── css/
│   └── style.css          # Complete styling (responsive, animations)
├── js/
│   └── script.js          # All UI interactions and state management
├── audio/
│   └── house.mp3          # (Placeholder - add pronunciation audio files here)
└── README.md              # This file
```

## 🚀 Getting Started

1. **Place files in web server directory:**
   ```
   c:\xampp\htdocs\project\
   ```

2. **Access via browser:**
   ```
   http://localhost/project/
   ```

3. **No additional setup required** - this is a pure UI application

## 🎯 Features Implemented

### ✅ Header Section
- Project title ("Dictionary Project")
- Search bar with icons (UI only)
- Navigation buttons: Dictionary, Archive, Saved
- Active button highlighting

### ✅ Sidebar (Dynamic)
- **Dictionary View:** Shows all sample words
- **Archive View:** Tracks previously opened words (auto-populated with array)
- **Saved View:** Shows user-saved words (array simulation)
- Scrollable content
- Hover effects with colored left border
- Active word highlighting

### ✅ Main Content Area
- Word title (large serif font)
- Pronunciation with phonetic spelling
- Speaker button (triggers audio playback attempts)
- Part of Speech section
- Meanings list with bullet points
- Synonyms and Antonyms tags
- Example sentence
- Save/Unsave button

### ✅ JavaScript Functionality
- ✓ Navigate between Dictionary/Archive/Saved views
- ✓ Click words to load word details
- ✓ Archive auto-updates when words are opened
- ✓ Save button adds/removes from saved list
- ✓ Speaker button attempts audio playback
- ✓ Search functionality (filters dictionary, loads first match)
- ✓ Active state management
- ✓ All state stored in JavaScript array (no backend)

## 📝 Sample Data Structure

Currently includes 4 sample words with complete data:
- **House** - Noun (building for habitation)
- **Example** - Noun (thing characteristic of its kind)
- **Dictionary** - Noun (book of words with definitions)
- **Language** - Noun (system of communication)

Each word includes:
- Pronunciation (IPA format)
- Part of speech
- Multiple meanings
- Synonyms
- Antonyms
- Example sentence
- Audio file path (for future audio upload)

## 🔊 Audio Setup

The app references `audio/house.mp3`, `audio/example.mp3`, etc.

### To add pronunciation audio:
1. Download or record pronunciations as MP3 files
2. Place them in the `audio/` folder
3. Name them to match: `{word}.mp3` (e.g., `house.mp3`)
4. The speaker button will play them automatically

**Note:** In this browser demo, if audio files don't exist, you'll see a friendly UI message.

## 🗄️ Future Database Structure

Once backend is implemented, the application will use these tables:

### Database: `project`

```sql
-- Words Table
CREATE TABLE words (
    id INT PRIMARY KEY AUTO_INCREMENT,
    word VARCHAR(100) NOT NULL UNIQUE,
    part_of_speech VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Meanings Table
CREATE TABLE meanings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    word_id INT NOT NULL,
    meaning_text TEXT NOT NULL,
    FOREIGN KEY (word_id) REFERENCES words(id) ON DELETE CASCADE
);

-- Pronunciations Table
CREATE TABLE pronunciations (
    id INT PRIMARY KEY AUTO_INCREMENT,
    word_id INT NOT NULL UNIQUE,
    pronunciation_text VARCHAR(100),
    FOREIGN KEY (word_id) REFERENCES words(id) ON DELETE CASCADE
);

-- Synonyms Table
CREATE TABLE synonyms (
    id INT PRIMARY KEY AUTO_INCREMENT,
    word_id INT NOT NULL,
    synonym_word VARCHAR(100),
    FOREIGN KEY (word_id) REFERENCES words(id) ON DELETE CASCADE
);

-- Antonyms Table
CREATE TABLE antonyms (
    id INT PRIMARY KEY AUTO_INCREMENT,
    word_id INT NOT NULL,
    antonym_word VARCHAR(100),
    FOREIGN KEY (word_id) REFERENCES words(id) ON DELETE CASCADE
);

-- Audios Table
CREATE TABLE audios (
    id INT PRIMARY KEY AUTO_INCREMENT,
    word_id INT NOT NULL UNIQUE,
    audio_file_path VARCHAR(255),
    FOREIGN KEY (word_id) REFERENCES words(id) ON DELETE CASCADE
);

-- Saved Words Table
CREATE TABLE saved_words (
    id INT PRIMARY KEY AUTO_INCREMENT,
    word_id INT NOT NULL,
    saved_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (word_id) REFERENCES words(id) ON DELETE CASCADE
);
```

## 🎮 How to Use

### Dictionary View (Default)
1. Click **Dictionary** button in header
2. Browse words in sidebar
3. Click any word to see:
   - Definition
   - Pronunciation
   - Synonyms/Antonyms
   - Example sentence
4. Click speaker button 🔊 to hear pronunciation
5. Click **☆ Save Word** to save for later

### Archive View
1. Click **Archive** button
2. See all previously opened words
3. Click any word to open it again
4. Count shows how many words you've explored

### Saved Words View
1. Click **Saved** button
2. See all words you've saved
3. Saved words persist during your session
4. ★ indicator shows it's saved

### Search
1. Type word in search bar
2. Press Enter
3. First matching result displays
4. Automatically switches to Dictionary view

## 💾 Local Storage Notes

Currently, all data is stored in:
- JavaScript arrays in `appState`
- Would be lost on page refresh

### Future Enhancements:
- Use browser localStorage for persistence
- Connect to backend API
- Implement database queries
- Add word editing/admin panel
- Implement user accounts

## 🛠️ Technology Stack

| Layer | Technology | Purpose |
|-------|-----------|---------|
| **Structure** | PHP | Document structure, sample data |
| **Styling** | CSS3 | Responsive design, animations |
| **Interactivity** | Vanilla JavaScript | State management, UI updates |
| **No Backend** | - | UI simulation only |
| **No Database** | - | Array-based data storage |

## 📱 Responsive Breakpoints

- **Desktop:** Full 3-column layout (sidebar left, content right)
- **Tablet (1024px):** Sidebar moves below header, content full width
- **Mobile (768px):** Single column layout, stacked sections
- **Small Mobile (480px):** Optimized touch targets, reduced padding

## ⚙️ Browser Compatibility

- ✅ Chrome/Edge (latest)
- ✅ Firefox (latest)
- ✅ Safari (latest)
- ✅ Mobile browsers
- ✅ IE 11+ (some CSS Grid features may vary)

## 🔐 Security Notes

- ⚠️ This is a UI prototype with no sensitive data
- ⚠️ No backend validation or authentication
- ⚠️ All data visible in browser console (development stage)
- Future: Implement proper backend security

## 📚 Code Comments

- PHP: Database structure documented in header comments
- CSS: Organized sections with clear labels
- JavaScript: Functions clearly documented with descriptions

## 🎓 Learning Resources

If adapting this for learning purposes:
- CSS Flexbox/Grid: See style.css sections
- Vanilla JavaScript: See script.js for pattern examples
- Responsive Design: Media queries in style.css
- PHP Structure: See index.php comments

## 📞 Future Improvements

- [ ] Connect to MySQL database
- [ ] Implement backend API endpoints (PHP)
- [ ] Add admin panel for word management
- [ ] User authentication and accounts
- [ ] Browser localStorage for saving between sessions
- [ ] Advanced search and filters
- [ ] Word history
- [ ] Multiple language support
- [ ] Dark mode toggle
- [ ] Export saved words (PDF/CSV)

---

**Version:** 1.0 (UI Only - No Backend)  
**Last Updated:** February 28, 2026  
**Status:** Demo/Prototype Ready
