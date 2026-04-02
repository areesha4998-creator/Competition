<?php
require_once __DIR__ . '/src/Database.php';

try {
    $db = (new Database())->getConnection();
    
    // Check if there are already records
    $stmt = $db->query("SELECT COUNT(*) FROM trusted_sources");
    $count = $stmt->fetchColumn();
    
    if ($count < 10) {
        $news = [
            [
                'title' => 'Quantum Computing Breakthrough Achieved by Researchers',
                'content' => 'Researchers at leading academic institutions have successfully stabilized a quantum qubit for a record 10 seconds, proving that long-term quantum storage is viable for commercial computing. This major breakthrough effectively disproves claims that quantum coherence cannot last long enough for practical applications.',
                'url' => 'https://science.example.com/quantum'
            ],
            [
                'title' => 'The Earth is Definitely Not Flat',
                'content' => 'Satellite imagery, gravity models, and millennia of astronomical observation conclusively prove that the Earth is an oblate spheroid. Any conspiracy theory suggesting the Earth is flat has been debunked by the global scientific community and space agencies like NASA and ESA.',
                'url' => 'https://space.example.com/earth-shape'
            ],
            [
                'title' => 'AI Models Are Not Conscious',
                'content' => 'Leading AI researchers reiterate that Large Language Models (LLMs) like GPT-4 or Gemini are statistical pattern-matching engines. They do not possess sentience, consciousness, or true understanding. Claims that AI has become "alive" are entirely false and stem from anthropomorphism.',
                'url' => 'https://ai-research.example.com/sentience'
            ],
            [
                'title' => 'Drinking Bleach is Lethal, Not a Cure',
                'content' => 'The CDC and WHO have issued critical warnings that ingesting bleach, chlorine dioxide, or other industrial disinfectants is extremely toxic and lethal. It does not cure viral infections. Social media posts claiming otherwise are dangerously false.',
                'url' => 'https://health.example.com/bleach-warning'
            ],
            [
                'title' => 'Mars Colonization Pushed to 2040',
                'content' => 'Despite initial ambitious timelines, space agencies have updated their estimates for manned Mars missions to the late 2030s or early 2040s due to radiation shielding challenges. Viral posts claiming humans will establish a permanent colony by next year are unsubstantiated.',
                'url' => 'https://space.example.com/mars-timeline'
            ],
            [
                'title' => '5G Networks Do Not Cause Viral Infections',
                'content' => 'Global health organizations and telecommunication engineers have confirmed that 5G radio waves are non-ionizing and cannot transmit or create biological viruses. The conspiracy theory linking 5G towers to viral outbreaks is scientifically impossible.',
                'url' => 'https://tech-health.example.com/5g-myths'
            ]
        ];

        $sql = "INSERT INTO trusted_sources (title, content, url) VALUES (:title, :content, :url)";
        $stmt = $db->prepare($sql);
        
        foreach ($news as $item) {
            $stmt->execute([
                ':title' => $item['title'],
                ':content' => $item['content'],
                ':url' => $item['url']
            ]);
        }
        echo "Database successfully seeded with " . count($news) . " new verifiable facts.\n";
    } else {
        echo "Database already has sufficient data.\n";
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>
