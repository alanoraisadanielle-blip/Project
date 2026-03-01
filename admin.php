<?php
/**
 * Admin Dashboard - Dictionary Management
 * CRUD Operations for Words, Meanings, Synonyms, Antonyms
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'db.php';

// Handle form submissions
$message = '';
$messageType = '';

// ADD new word
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add') {
    try {
        $word = trim($_POST['word']);
        $pronunciation = trim($_POST['pronunciation']);
        $partOfSpeech = trim($_POST['part_of_speech']);
        $example = trim($_POST['example']);
        
        // Handle audio file upload
        $audioPath = null;
        if (isset($_FILES['audio_file']) && $_FILES['audio_file']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = 'audio/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            $audioFileName = strtolower(preg_replace('/[^a-zA-Z0-9]/', '_', $word)) . '.mp3';
            $audioPath = $uploadDir . $audioFileName;
            move_uploaded_file($_FILES['audio_file']['tmp_name'], $audioPath);
        }
        
        $stmt = $pdo->prepare("INSERT INTO words (word, pronunciation, part_of_speech, example, audio_path) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$word, $pronunciation, $partOfSpeech, $example, $audioPath]);
        $wordId = $pdo->lastInsertId();
        
        // Insert into audios table if file uploaded
        if ($audioPath) {
            $stmt = $pdo->prepare("INSERT INTO audios (word_id, audio_file_path) VALUES (?, ?)");
            $stmt->execute([$wordId, $audioPath]);
        }
        
        if (!empty($_POST['meanings'])) {
            $meanings = array_filter(array_map('trim', explode("\n", $_POST['meanings'])));
            $stmt = $pdo->prepare("INSERT INTO meanings (word_id, meaning_text) VALUES (?, ?)");
            foreach ($meanings as $meaning) {
                $stmt->execute([$wordId, $meaning]);
            }
        }
        
        if (!empty($_POST['synonyms'])) {
            $synonyms = array_filter(array_map('trim', explode(',', $_POST['synonyms'])));
            $stmt = $pdo->prepare("INSERT INTO synonyms (word_id, synonym_word) VALUES (?, ?)");
            foreach ($synonyms as $synonym) {
                $stmt->execute([$wordId, $synonym]);
            }
        }
        
        if (!empty($_POST['antonyms'])) {
            $antonyms = array_filter(array_map('trim', explode(',', $_POST['antonyms'])));
            $stmt = $pdo->prepare("INSERT INTO antonyms (word_id, antonym_word) VALUES (?, ?)");
            foreach ($antonyms as $antonym) {
                $stmt->execute([$wordId, $antonym]);
            }
        }
        
        $message = "Word added successfully!";
        $messageType = "success";
    } catch (Exception $e) {
        $message = "Error adding word: " . $e->getMessage();
        $messageType = "error";
    }
}

// UPDATE word
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'edit') {
    try {
        $wordId = intval($_POST['word_id']);
        $word = trim($_POST['word']);
        $pronunciation = trim($_POST['pronunciation']);
        $partOfSpeech = trim($_POST['part_of_speech']);
        $example = trim($_POST['example']);
        
        // Handle audio file upload
        $audioPath = null;
        if (isset($_FILES['audio_file']) && $_FILES['audio_file']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = 'audio/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            $audioFileName = strtolower(preg_replace('/[^a-zA-Z0-9]/', '_', $word)) . '.mp3';
            $audioPath = $uploadDir . $audioFileName;
            move_uploaded_file($_FILES['audio_file']['tmp_name'], $audioPath);
            
            // Update audios table
            $pdo->prepare("DELETE FROM audios WHERE word_id = ?")->execute([$wordId]);
            $stmt = $pdo->prepare("INSERT INTO audios (word_id, audio_file_path) VALUES (?, ?)");
            $stmt->execute([$wordId, $audioPath]);
        }
        
        $stmt = $pdo->prepare("UPDATE words SET word = ?, pronunciation = ?, part_of_speech = ?, example = ? WHERE id = ?");
        $stmt->execute([$word, $pronunciation, $partOfSpeech, $example, $wordId]);
        
        $pdo->prepare("DELETE FROM meanings WHERE word_id = ?")->execute([$wordId]);
        if (!empty($_POST['meanings'])) {
            $meanings = array_filter(array_map('trim', explode("\n", $_POST['meanings'])));
            $stmt = $pdo->prepare("INSERT INTO meanings (word_id, meaning_text) VALUES (?, ?)");
            foreach ($meanings as $meaning) {
                $stmt->execute([$wordId, $meaning]);
            }
        }
        
        $pdo->prepare("DELETE FROM synonyms WHERE word_id = ?")->execute([$wordId]);
        if (!empty($_POST['synonyms'])) {
            $synonyms = array_filter(array_map('trim', explode(',', $_POST['synonyms'])));
            $stmt = $pdo->prepare("INSERT INTO synonyms (word_id, synonym_word) VALUES (?, ?)");
            foreach ($synonyms as $synonym) {
                $stmt->execute([$wordId, $synonym]);
            }
        }
        
        $pdo->prepare("DELETE FROM antonyms WHERE word_id = ?")->execute([$wordId]);
        if (!empty($_POST['antonyms'])) {
            $antonyms = array_filter(array_map('trim', explode(',', $_POST['antonyms'])));
            $stmt = $pdo->prepare("INSERT INTO antonyms (word_id, antonym_word) VALUES (?, ?)");
            foreach ($antonyms as $antonym) {
                $stmt->execute([$wordId, $antonym]);
            }
        }
        
        $message = "Word updated successfully!";
        $messageType = "success";
    } catch (Exception $e) {
        $message = "Error updating word: " . $e->getMessage();
        $messageType = "error";
    }
}

// DELETE word
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    try {
        $wordId = intval($_GET['id']);
        $pdo->prepare("DELETE FROM words WHERE id = ?")->execute([$wordId]);
        $message = "Word deleted successfully!";
        $messageType = "success";
    } catch (Exception $e) {
        $message = "Error deleting word: " . $e->getMessage();
        $messageType = "error";
    }
}

// Get all words
$words = getAllWords($pdo);

// Get word for editing (separate page)
$editWord = null;
if (isset($_GET['action']) && $_GET['action'] === 'edit' && isset($_GET['id'])) {
    $editWord = getWordById($pdo, intval($_GET['id']));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Dictionary Management</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        :root {
            --primary-color: #6366f1;
            --primary-dark: #4f46e5;
            --primary-light: #818cf8;
            --secondary-color: #ec4899;
            --accent-color: #10b981;
            --background: #ffffff;
            --surface: #f8fafc;
            --surface-hover: #f1f5f9;
            --border-color: #e2e8f0;
            --text-primary: #1e293b;
            --text-secondary: #64748b;
            --text-muted: #94a3b8;
            --radius-lg: 0.75rem;
        }
        body {
            background: linear-gradient(135deg, var(--background) 0%, var(--surface) 100%);
            color: var(--text-primary);
            font-family: 'Inter', sans-serif;
            line-height: 1.5;
            padding: 1rem;
        }
        .container { max-width: 1200px; margin: 0 auto; }
        h1 {
            font-size: 1.75rem;
            font-weight: 800;
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 1rem;
        }
        .nav-links { margin-bottom: 1.5rem; }
        .nav-links a {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 600;
            padding: 0.5rem 1rem;
            background: var(--surface);
            border-radius: var(--radius-lg);
            border: 2px solid var(--border-color);
        }
        .nav-links a:hover {
            background: var(--primary-color);
            color: white;
            border-color: var(--primary-color);
        }
        .message {
            padding: 0.75rem 1rem;
            border-radius: var(--radius-lg);
            margin-bottom: 1rem;
            font-weight: 600;
        }
        .message.success { background: #dcfce7; color: #166534; border: 2px solid #bbf7d0; }
        .message.error { background: #fee2e2; color: #991b1b; border: 2px solid #fecaca; }
        .form-section {
            background: var(--surface);
            border-radius: var(--radius-lg);
            padding: 1.25rem;
            margin-bottom: 1.25rem;
            border: 1px solid var(--border-color);
        }
        .form-section h2 {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 1rem;
        }
        .form-group { margin-bottom: 1rem; }
        .form-group label {
            display: block;
            font-weight: 600;
            font-size: 0.875rem;
            margin-bottom: 0.375rem;
        }
        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 0.625rem 0.875rem;
            border: 2px solid var(--border-color);
            border-radius: var(--radius-lg);
            font-family: 'Inter', sans-serif;
            font-size: 0.9rem;
            background: var(--background);
        }
        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            outline: none;
            border-color: var(--primary-color);
        }
        .form-group textarea { min-height: 70px; resize: vertical; }
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }
        .btn {
            padding: 0.625rem 1.5rem;
            border: none;
            border-radius: var(--radius-lg);
            font-family: 'Inter', sans-serif;
            font-size: 0.9rem;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }
        .btn-primary {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-light));
            color: white;
        }
        .btn-secondary {
            background: var(--surface);
            color: var(--text-primary);
            border: 2px solid var(--border-color);
        }
        .btn-danger {
            background: linear-gradient(135deg, #ef4444, #dc2626);
            color: white;
        }
        .btn-success {
            background: linear-gradient(135deg, var(--accent-color), #059669);
            color: white;
        }
        .table-container {
            background: var(--surface);
            border-radius: var(--radius-lg);
            padding: 1.25rem;
            border: 1px solid var(--border-color);
            overflow: hidden;
        }
        
        .table-scroll {
            max-height: 300px;
            overflow-y: auto;
        }
        
        .table-scroll::-webkit-scrollbar {
            width: 8px;
        }
        
        .table-scroll::-webkit-scrollbar-track {
            background: var(--surface);
            border-radius: 4px;
        }
        
        .table-scroll::-webkit-scrollbar-thumb {
            background: var(--border-color);
            border-radius: 4px;
        }
        
        .table-scroll::-webkit-scrollbar-thumb:hover {
            background: var(--primary-color);
        }
        .table-container h2 {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 1rem;
        }
        table { width: 100%; border-collapse: separate; border-spacing: 0; }
        
        thead {
            position: sticky;
            top: 0;
            z-index: 10;
        }
        
        th {
            font-weight: 700;
            color: var(--primary-color);
            background: var(--surface);
            position: sticky;
            top: 0;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }
        
        th, td {
            text-align: left;
            padding: 0.75rem;
            border-bottom: 1px solid var(--border-color);
        }
        tr:hover { background: var(--surface-hover); }
        .word-cell { font-weight: 600; font-size: 1rem; }
        .actions { display: flex; gap: 0.5rem; }
        .actions .btn { padding: 0.375rem 0.75rem; font-size: 0.8rem; }
        .count-badge {
            display: inline-block;
            background: var(--primary-color);
            color: white;
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
            font-size: 0.875rem;
            font-weight: 600;
        }
        .modal-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1000;
            justify-content: center;
            align-items: center;
            backdrop-filter: blur(4px);
        }
        
        .modal-overlay.active {
            display: flex;
        }
        
        .modal-content {
            background: var(--background);
            border-radius: var(--radius-lg);
            padding: 2rem;
            max-width: 600px;
            width: 90%;
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            animation: modalSlideIn 0.3s ease;
        }
        
        @keyframes modalSlideIn {
            from {
                opacity: 0;
                transform: translateY(-20px) scale(0.95);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }
        
        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid var(--border-color);
        }
        
        .modal-header h2 {
            margin: 0;
            font-size: 1.5rem;
        }
        
        .modal-close {
            background: none;
            border: none;
            font-size: 1.5rem;
            cursor: pointer;
            color: var(--text-muted);
            padding: 0.25rem;
            line-height: 1;
        }
        
        .modal-close:hover {
            color: var(--text-primary);
        }
        
        .file-upload {
            border: 2px dashed var(--border-color);
            border-radius: var(--radius-lg);
            padding: 1.5rem;
            text-align: center;
            background: var(--surface);
            transition: all 0.2s ease;
            cursor: pointer;
        }
        
        .file-upload:hover {
            border-color: var(--primary-color);
            background: var(--surface-hover);
        }
        
        .file-upload input[type="file"] {
            display: none;
        }
        
        .file-upload-label {
            color: var(--text-secondary);
            font-size: 0.9rem;
            cursor: pointer;
        }
        
        .file-upload-label strong {
            color: var(--primary-color);
        }
        
        .audio-preview {
            margin-top: 0.75rem;
            padding: 0.5rem;
            background: var(--background);
            border-radius: var(--radius-md);
            display: none;
        }
        
        .audio-preview.active {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div style="background: linear-gradient(135deg, var(--primary-color), var(--primary-dark)); color: white; padding: 1.5rem; margin: -1rem -1rem 1.5rem -1rem; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);">
        <div class="container">
            <h1 style="color: white; margin: 0; -webkit-text-fill-color: white; background: none;">📚 Dictionary Admin Panel</h1>
        </div>
    </div>
    
    <div class="container">
        <?php if ($message): ?>
            <div class="message <?php echo $messageType; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>
        
        <!-- Edit Modal -->
        <div id="editModal" class="modal-overlay">
            <div class="modal-content">
                <div class="modal-header">
                    <h2>✏️ Edit Word</h2>
                    <button type="button" class="modal-close" onclick="closeModal()">&times;</button>
                </div>
                
                <form id="editForm" method="POST" action="admin.php" enctype="multipart/form-data">
                    <input type="hidden" name="action" value="edit">
                    <input type="hidden" name="word_id" id="edit_word_id">
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>Word *</label>
                            <input type="text" name="word" id="edit_word" required>
                        </div>
                        <div class="form-group">
                            <label>Part of Speech *</label>
                            <select name="part_of_speech" id="edit_part_of_speech" required>
                                <option value="Noun">Noun</option>
                                <option value="Verb">Verb</option>
                                <option value="Adjective">Adjective</option>
                                <option value="Adverb">Adverb</option>
                                <option value="Pronoun">Pronoun</option>
                                <option value="Preposition">Preposition</option>
                                <option value="Conjunction">Conjunction</option>
                                <option value="Interjection">Interjection</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>Pronunciation</label>
                        <input type="text" name="pronunciation" id="edit_pronunciation">
                    </div>
                    
                    <div class="form-group">
                        <label>Meanings * (one per line)</label>
                        <textarea name="meanings" id="edit_meanings" required rows="3"></textarea>
                        <p class="help-text">Enter each meaning on a new line</p>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>Synonyms (comma-separated)</label>
                            <input type="text" name="synonyms" id="edit_synonyms">
                        </div>
                        <div class="form-group">
                            <label>Antonyms (comma-separated)</label>
                            <input type="text" name="antonyms" id="edit_antonyms">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>Example Sentence *</label>
                        <textarea name="example" id="edit_example" required rows="2"></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label>MP3 Audio File (Optional)</label>
                        <div class="file-upload" onclick="document.getElementById('edit_audio_file').click()">
                            <input type="file" name="audio_file" id="edit_audio_file" accept=".mp3,audio/mpeg" onchange="showAudioPreview(this, 'editPreview')">
                            <div class="file-upload-label">
                                📁 <strong>Click to upload</strong> or drag MP3 file here
                            </div>
                            <div id="editPreview" class="audio-preview">
                                <span>🎵</span>
                                <span id="editFilename"></span>
                            </div>
                        </div>
                        <p class="help-text">Upload MP3 audio for pronunciation (optional)</p>
                    </div>
                    
                    <div style="display: flex; gap: 0.75rem; justify-content: flex-end;">
                        <button type="button" class="btn btn-secondary" onclick="closeModal()">Cancel</button>
                        <button type="button" class="btn btn-primary" onclick="confirmEdit()">💾 Update Word</button>
                    </div>
                </form>
            </div>
        </div>
            <!-- Add New Word Form -->
            <div class="form-section">
                <h2>➕ Add New Word</h2>
                <form id="addForm" method="POST" action="admin.php" enctype="multipart/form-data">
                    <input type="hidden" name="action" value="add">
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>Word *</label>
                            <input type="text" name="word" required placeholder="Enter word (e.g., House)">
                        </div>
                        <div class="form-group">
                            <label>Part of Speech *</label>
                            <select name="part_of_speech" required>
                                <option value="">Select...</option>
                                <option value="Noun">Noun</option>
                                <option value="Verb">Verb</option>
                                <option value="Adjective">Adjective</option>
                                <option value="Adverb">Adverb</option>
                                <option value="Pronoun">Pronoun</option>
                                <option value="Preposition">Preposition</option>
                                <option value="Conjunction">Conjunction</option>
                                <option value="Interjection">Interjection</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>Pronunciation</label>
                        <input type="text" name="pronunciation" placeholder="/haʊs/ (IPA format)">
                    </div>
                    
                    <div class="form-group">
                        <label>Meanings * (one per line)</label>
                        <textarea name="meanings" required rows="3" placeholder="A building for human habitation.&#10;A place where people live."></textarea>
                        <p class="help-text">Enter each meaning on a new line</p>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>Synonyms (comma-separated)</label>
                            <input type="text" name="synonyms" placeholder="Home, Residence, Dwelling">
                        </div>
                        <div class="form-group">
                            <label>Antonyms (comma-separated)</label>
                            <input type="text" name="antonyms" placeholder="Outside, Away">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>Example Sentence *</label>
                        <textarea name="example" required rows="2" placeholder="The house on the hill is very beautiful."></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label>MP3 Audio File (Optional)</label>
                        <div class="file-upload" onclick="document.getElementById('audio_file').click()">
                            <input type="file" name="audio_file" id="audio_file" accept=".mp3,audio/mpeg" onchange="showAudioPreview(this, 'addPreview')">
                            <div class="file-upload-label">
                                📁 <strong>Click to upload</strong> or drag MP3 file here
                            </div>
                            <div id="addPreview" class="audio-preview">
                                <span>🎵</span>
                                <span id="addFilename"></span>
                            </div>
                        </div>
                        <p class="help-text">Upload MP3 audio for pronunciation (optional)</p>
                    </div>
                    
                    <button type="button" class="btn btn-primary" onclick="confirmAdd()">➕ Add Word</button>
                </form>
            </div>
        
        <!-- Words Table -->
        <div class="table-container">
            <h2>📋 All Dictionary Words <span class="count-badge"><?php echo count($words); ?></span></h2>
            
            <div class="table-scroll">
                <table>
                    <thead>
                        <tr>
                            <th>Word</th>
                            <th>Part of Speech</th>
                            <th>Meanings</th>
                            <th>Synonyms</th>
                            <th>Antonyms</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($words as $word): ?>
                            <tr>
                                <td class="word-cell"><?php echo htmlspecialchars($word['word']); ?></td>
                                <td><?php echo htmlspecialchars($word['part_of_speech']); ?></td>
                                <td><?php echo count($word['meanings']); ?> meaning(s)</td>
                                <td><?php echo count($word['synonyms']); ?> synonym(s)</td>
                                <td><?php echo count($word['antonyms']); ?> antonym(s)</td>
                                <td>
                                    <div class="actions">
                                        <button type="button" class="btn btn-success" onclick='openEditModal(<?php echo json_encode($word); ?>)'>Edit</button>
                                        <a href="admin.php?action=delete&id=<?php echo $word['id']; ?>" 
                                           class="btn btn-danger" 
                                           onclick="return confirm('Are you sure you want to delete this word?')">Delete</a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <script>
        // Word data for editing
        const wordsData = <?php echo json_encode($words); ?>;
        
        function openEditModal(word) {
            // Populate form fields
            document.getElementById('edit_word_id').value = word.id;
            document.getElementById('edit_word').value = word.word;
            document.getElementById('edit_part_of_speech').value = word.part_of_speech;
            document.getElementById('edit_pronunciation').value = word.pronunciation || '';
            document.getElementById('edit_meanings').value = word.meanings.join('\n');
            document.getElementById('edit_synonyms').value = word.synonyms.join(', ');
            document.getElementById('edit_antonyms').value = word.antonyms.join(', ');
            document.getElementById('edit_example').value = word.example;
            
            // Show modal
            document.getElementById('editModal').classList.add('active');
            document.body.style.overflow = 'hidden'; // Prevent background scrolling
        }
        
        function closeModal() {
            document.getElementById('editModal').classList.remove('active');
            document.body.style.overflow = ''; // Restore scrolling
        }
        
        // Close modal when clicking outside
        document.getElementById('editModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeModal();
            }
        });
        
        // Close modal on Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeModal();
            }
        });
        
        // Confirmation functions
        function confirmEdit() {
            const word = document.getElementById('edit_word').value;
            if (confirm('Are you sure you want to update "' + word + '"?')) {
                document.getElementById('editForm').submit();
            }
        }
        
        function confirmAdd() {
            const word = document.querySelector('#addForm input[name="word"]').value;
            if (confirm('Are you sure you want to add "' + word + '" to the dictionary?')) {
                document.getElementById('addForm').submit();
            }
        }
        
        // Audio file preview
        function showAudioPreview(input, previewId) {
            const preview = document.getElementById(previewId);
            const filename = preview.querySelector('span:last-child');
            
            if (input.files && input.files[0]) {
                const file = input.files[0];
                filename.textContent = file.name;
                preview.classList.add('active');
            } else {
                preview.classList.remove('active');
            }
        }
    </script>
</body>
</html>
