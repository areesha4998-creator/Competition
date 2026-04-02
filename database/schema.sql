CREATE DATABASE IF NOT EXISTS veritrust;
USE veritrust;

-- Table to store trusted news facts (The "Knowledge Base" for RAG)
CREATE TABLE IF NOT EXISTS trusted_sources (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    content TEXT NOT NULL,
    url VARCHAR(255),
    published_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    -- Full-text index allows for fast MySQL-based "Semantic/Smart Search"
    FULLTEXT(title, content)
);

-- Table to track user searches and Gemini's responses
CREATE TABLE IF NOT EXISTS search_history (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_query TEXT NOT NULL,
    verdict VARCHAR(50) NOT NULL,
    score DECIMAL(5,2),
    raw_response TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Insert some dummy "Trusted News" for testing the RAG engine
INSERT INTO trusted_sources (title, content, url) VALUES 
('NASA Confirms Moon is Not Made of Cheese', 'Scientists at NASA have once again confirmed through extensive lunar sampling that the moon consists of rock and dust, not dairy products. Any claims that the moon is made of cheese are entirely false and lack scientific backing.', 'https://nasa.gov/moon-facts'),
('Global Heating Accelerates', 'The average global temperature has risen by 1.2 degrees Celsius since the pre-industrial era, heavily influenced by carbon emissions. Climate scientists agree this is a long-term trend.', 'https://climate.science/report'),
('No, Eating Garlic Does Not Cure All Viruses', 'Medical experts warn against the viral claim that rubbing or eating raw garlic can cure the flu or other viruses. While garlic has some mild antimicrobial properties, it is not a cure.', 'https://health.factcheck.org/garlic');
