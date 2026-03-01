-- ==========================================
-- Dictionary Project - MySQL Database Schema
-- Database: project
-- ==========================================

-- Create database (if not exists)
CREATE DATABASE IF NOT EXISTS project CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE project;

-- ==========================================
-- TABLE: words
-- Main dictionary words
-- ==========================================
CREATE TABLE IF NOT EXISTS words (
    id INT AUTO_INCREMENT PRIMARY KEY,
    word VARCHAR(100) NOT NULL,
    pronunciation VARCHAR(100),
    part_of_speech VARCHAR(50),
    example TEXT,
    audio_path VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY unique_word (word)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ==========================================
-- TABLE: meanings
-- Word definitions/meanings
-- ==========================================
CREATE TABLE IF NOT EXISTS meanings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    word_id INT NOT NULL,
    meaning_text TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (word_id) REFERENCES words(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ==========================================
-- TABLE: synonyms
-- Word synonyms
-- ==========================================
CREATE TABLE IF NOT EXISTS synonyms (
    id INT AUTO_INCREMENT PRIMARY KEY,
    word_id INT NOT NULL,
    synonym_word VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (word_id) REFERENCES words(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ==========================================
-- TABLE: antonyms
-- Word antonyms
-- ==========================================
CREATE TABLE IF NOT EXISTS antonyms (
    id INT AUTO_INCREMENT PRIMARY KEY,
    word_id INT NOT NULL,
    antonym_word VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (word_id) REFERENCES words(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ==========================================
-- TABLE: saved_words
-- User's saved/bookmarked words
-- ==========================================
CREATE TABLE IF NOT EXISTS saved_words (
    id INT AUTO_INCREMENT PRIMARY KEY,
    word_id INT NOT NULL,
    saved_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (word_id) REFERENCES words(id) ON DELETE CASCADE,
    UNIQUE KEY unique_saved (word_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ==========================================
-- TABLE: audios
-- Audio files for words
-- ==========================================
CREATE TABLE IF NOT EXISTS audios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    word_id INT NOT NULL,
    audio_file_path VARCHAR(255) NOT NULL,
    uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (word_id) REFERENCES words(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ==========================================
-- INSERT SAMPLE DATA
-- ==========================================

-- Insert sample words
INSERT INTO words (word, pronunciation, part_of_speech, example, audio_path) VALUES
('House', '/haʊs/', 'Noun', 'The house on the hill is very beautiful.', 'audio/house.mp3'),
('Example', '/ɪɡˈzæmpəl/', 'Noun', 'For example, you could write a poem.', 'audio/example.mp3'),
('Dictionary', '/ˈdɪkʃəneri/', 'Noun', 'I consulted the dictionary for the correct spelling.', 'audio/dictionary.mp3'),
('Language', '/ˈlæŋɡwɪdʒ/', 'Noun', 'She speaks three languages fluently.', 'audio/language.mp3');

-- Insert meanings for House
INSERT INTO meanings (word_id, meaning_text) VALUES
(1, 'A building for human habitation.'),
(1, 'A place where people live.');

-- Insert meanings for Example
INSERT INTO meanings (word_id, meaning_text) VALUES
(2, 'A thing characteristic of its kind.'),
(2, 'A person or thing regarded as worthy of imitation.');

-- Insert meanings for Dictionary
INSERT INTO meanings (word_id, meaning_text) VALUES
(3, 'A book or electronic resource that lists words in alphabetical order.'),
(3, 'A book of words with definitions, synonyms, etc.');

-- Insert meanings for Language
INSERT INTO meanings (word_id, meaning_text) VALUES
(4, 'A system of communication using words spoken or written.'),
(4, 'The particular words used by a group or profession.');

-- Insert synonyms for House
INSERT INTO synonyms (word_id, synonym_word) VALUES
(1, 'Home'),
(1, 'Residence'),
(1, 'Dwelling');

-- Insert synonyms for Example
INSERT INTO synonyms (word_id, synonym_word) VALUES
(2, 'Instance'),
(2, 'Sample'),
(2, 'Model');

-- Insert synonyms for Dictionary
INSERT INTO synonyms (word_id, synonym_word) VALUES
(3, 'Lexicon'),
(3, 'Vocabulary'),
(3, 'Word book');

-- Insert synonyms for Language
INSERT INTO synonyms (word_id, synonym_word) VALUES
(4, 'Tongue'),
(4, 'Dialect'),
(4, 'Communication');

-- Insert antonyms for House
INSERT INTO antonyms (word_id, antonym_word) VALUES
(1, 'Outside');

-- Insert antonyms for Language
INSERT INTO antonyms (word_id, antonym_word) VALUES
(4, 'Silence');
