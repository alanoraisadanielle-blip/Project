<?php
/**
 * Database Configuration
 * MySQL Connection for Dictionary Project
 */

// Database credentials
$db_host = 'localhost';
$db_name = 'project';
$db_user = 'root';
$db_pass = ''; // Default XAMPP password is empty

// Create database connection
try {
    $pdo = new PDO("mysql:host=$db_host;dbname=$db_name;charset=utf8mb4", $db_user, $db_pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

/**
 * Get all words from database
 */
function getAllWords($pdo) {
    $stmt = $pdo->query("SELECT * FROM words ORDER BY word ASC");
    $words = $stmt->fetchAll();
    
    foreach ($words as &$word) {
        $word['meanings'] = getWordMeanings($pdo, $word['id']);
        $word['synonyms'] = getWordSynonyms($pdo, $word['id']);
        $word['antonyms'] = getWordAntonyms($pdo, $word['id']);
        $word['audios'] = getWordAudios($pdo, $word['id']);
    }
    
    return $words;
}

/**
 * Get word meanings
 */
function getWordMeanings($pdo, $wordId) {
    $stmt = $pdo->prepare("SELECT meaning_text FROM meanings WHERE word_id = ?");
    $stmt->execute([$wordId]);
    return $stmt->fetchAll(PDO::FETCH_COLUMN);
}

/**
 * Get word synonyms
 */
function getWordSynonyms($pdo, $wordId) {
    $stmt = $pdo->prepare("SELECT synonym_word FROM synonyms WHERE word_id = ?");
    $stmt->execute([$wordId]);
    return $stmt->fetchAll(PDO::FETCH_COLUMN);
}

/**
 * Get word antonyms
 */
function getWordAntonyms($pdo, $wordId) {
    $stmt = $pdo->prepare("SELECT antonym_word FROM antonyms WHERE word_id = ?");
    $stmt->execute([$wordId]);
    return $stmt->fetchAll(PDO::FETCH_COLUMN);
}

/**
 * Get word audio files
 */
function getWordAudios($pdo, $wordId) {
    $stmt = $pdo->prepare("SELECT audio_file_path FROM audios WHERE word_id = ?");
    $stmt->execute([$wordId]);
    return $stmt->fetchAll(PDO::FETCH_COLUMN);
}

/**
 * Search words
 */
function searchWords($pdo, $query) {
    $search = "%$query%";
    $stmt = $pdo->prepare("
        SELECT DISTINCT w.* 
        FROM words w 
        LEFT JOIN meanings m ON w.id = m.word_id 
        WHERE w.word LIKE ? OR m.meaning_text LIKE ?
        ORDER BY w.word ASC
    ");
    $stmt->execute([$search, $search]);
    return $stmt->fetchAll();
}

/**
 * Get single word by ID
 */
function getWordById($pdo, $wordId) {
    $stmt = $pdo->prepare("SELECT * FROM words WHERE id = ?");
    $stmt->execute([$wordId]);
    $word = $stmt->fetch();
    
    if ($word) {
        $word['meanings'] = getWordMeanings($pdo, $word['id']);
        $word['synonyms'] = getWordSynonyms($pdo, $word['id']);
        $word['antonyms'] = getWordAntonyms($pdo, $word['id']);
        $word['audios'] = getWordAudios($pdo, $word['id']);
    }
    
    return $word;
}
