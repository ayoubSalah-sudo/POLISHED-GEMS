<?php
/**
 * Profanity Filter
 * Detects vulgar and inappropriate words in user content
 */

class ProfanityFilter
{
    private array $badWords = [];
    
    public function __construct()
    {
        $this->badWords = [
            // French vulgar words
            'merde', 'putain', 'connard', 'salope', 'con', 'conne',
            'enculé', 'enculer', 'chier', 'pute', 'bordel', 'foutre',
            'bite', 'couille', 'bâtard', 'batard', 'crétin', 'cretin',
            'débile', 'debile', 'abruti', 'idiot', 'imbécile', 'imbecile',
            'taré', 'tare', 'nique', 'niquer', 'enc***', 'pd', 'pédé', 'pede',
            
            // English vulgar words
            'fuck', 'shit', 'ass', 'bitch', 'damn', 'hell',
            'bastard', 'dick', 'pussy', 'cock', 'cunt', 'whore',
            'slut', 'fag', 'nigger', 'retard', 'stupid',
            
            // Arabic vulgar words (transliterated)
            'kalb', 'hmar', 'khanzir', 'sharmouta', 'kus', 
            'ayr', 'zbb', 'kahba', 'wld lhram', 'miboun',
            
            // Variations and masked versions
            'f**k', 'sh*t', 'b*tch', 'f***', 's***', 'connasse',
            'fdp', 'ntm', 'ta gueule', 'ferme ta gueule',
        ];
    }
    
    /**
     * Check if text contains profanity
     */
    public function containsProfanity(string $text): bool
    {
        $text = mb_strtolower($text, 'UTF-8');
        
        // Remove special characters but keep spaces
        $cleanText = preg_replace('/[^\p{L}\p{N}\s]/u', '', $text);
        
        foreach ($this->badWords as $badWord) {
            // Search for whole word matches
            $pattern = '/\b' . preg_quote(mb_strtolower($badWord, 'UTF-8'), '/') . '\b/u';
            if (preg_match($pattern, $cleanText)) {
                return true;
            }
            
            // Also check for variations with removed spaces
            $noSpaceText = str_replace(' ', '', $cleanText);
            $noSpaceBadWord = str_replace(' ', '', mb_strtolower($badWord, 'UTF-8'));
            if (strpos($noSpaceText, $noSpaceBadWord) !== false) {
                return true;
            }
        }
        
        return false;
    }
    
    /**
     * Get detected bad words from text
     */
    public function getDetectedWords(string $text): array
    {
        $detected = [];
        $text = mb_strtolower($text, 'UTF-8');
        $cleanText = preg_replace('/[^\p{L}\p{N}\s]/u', '', $text);
        
        foreach ($this->badWords as $badWord) {
            $pattern = '/\b' . preg_quote(mb_strtolower($badWord, 'UTF-8'), '/') . '\b/u';
            if (preg_match($pattern, $cleanText)) {
                $detected[] = $badWord;
            }
        }
        
        return array_unique($detected);
    }
    
    /**
     * Censor profanity in text
     */
    public function censor(string $text): string
    {
        $text = $text;
        
        foreach ($this->badWords as $badWord) {
            $pattern = '/\b' . preg_quote($badWord, '/') . '\b/ui';
            $replacement = str_repeat('*', mb_strlen($badWord));
            $text = preg_replace($pattern, $replacement, $text);
        }
        
        return $text;
    }
}
