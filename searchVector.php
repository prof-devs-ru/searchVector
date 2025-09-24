<?php

class searchVector
{
    private $dbWord;
    private $dictionary = [];
    private $vectors = [];

    public function __construct($dbWord)
    {
        $this->dbWord = $dbWord;

        $this->setDictionary();
        $this->generateVectors();
    }


    private function setDictionary()
    {

        foreach ($this->dbWord as $document) {
            $words = $this->tokenize($document);
            foreach ($words as $word) {
                if (!in_array($word, $this->dictionary)) {
                    $this->dictionary[] = $word;
                }
            }
        }
        sort($this->dictionary);
    }


    private function tokenize($text)
    {
        $text = mb_strtolower($text, 'UTF-8');
        $words = preg_split('/\s+/', $text);

        $words = array_filter($words, function ($word) {
            return !empty(trim($word, ' .,!?;:"\'()[]{}'));
        });

        $words = array_map(function ($word) {
            return trim($word, ' .,!?;:"\'()[]{}');
        }, $words);

        return array_values($words);
    }


    private function generateVectors()
    {
        foreach ($this->dbWord as $index => $document) {
            $this->vectors[$index] = $this->getDocumentVector($document);
        }
    }


    private function getDocumentVector($document)
    {
        $words = $this->tokenize($document);
        $wordCounts = array_count_values($words);

        $vector = array_fill(0, count($this->dictionary), 0);

        foreach ($this->dictionary as $index => $word) {
            if (isset($wordCounts[$word])) {
                $vector[$index] = $wordCounts[$word];
            }
        }

        return $vector;
    }


    private function cosineSimilarity($vector1, $vector2)
    {
        $scalarCreativity = 0;
        $magnitude1 = 0;
        $magnitude2 = 0;

        if (count($vector1) != count($vector2)) return false;
        for ($index = 0; $index < count($vector1); $index++) {
            $scalarCreativity += $vector1[$index] * $vector2[$index];
            $magnitude1 += $vector1[$index] * $vector1[$index];
            $magnitude2 += $vector2[$index] * $vector2[$index];
        }

        $magnitude1 = sqrt($magnitude1);
        $magnitude2 = sqrt($magnitude2);

        if ($magnitude1 == 0 || $magnitude2 == 0) {
            return 0;
        }

        return $scalarCreativity / ($magnitude1 * $magnitude2);
    }

   
    public function search($query, $limit = 10)
    {
        $queryVector = $this->getDocumentVector($query);
        $results = [];

        foreach ($this->vectors as $index => $documentVector) {
            $similarity = $this->cosineSimilarity($queryVector, $documentVector);

            if ($similarity > 0) {
                $results[] = [
                    'index' => $index,
                    'text' => $this->dbWord[$index],
                    'similarity' => round($similarity * 100, 2)
                ];
            }
        }

        
        usort($results, function ($a, $b) {
            return $b['similarity'] <=> $a['similarity'];
        });

        return array_slice($results, 0, $limit);
    }
}
?>