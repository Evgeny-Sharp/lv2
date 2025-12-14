<?php
declare(strict_types=1);


function mostRecent(string $text): ?string {
    
    if (mb_strlen($text) > 1000) {
        $text = mb_substr($text, 0, 1000);
    }

    
    $words = preg_split('/\W+/', mb_strtolower($text), -1, PREG_SPLIT_NO_EMPTY);

    if (empty($words)) {
        return null;
    }

    $frequency = [];
    foreach ($words as $word) {
        if (isset($frequency[$word])) {
            $frequency[$word]++;
        } else {
            $frequency[$word] = 1;
        }
    }

    
    $mostFrequentWord = null;
    $maxCount = 0;

    foreach ($frequency as $word => $count) {
        if ($count > $maxCount) {
            $maxCount = $count;
            $mostFrequentWord = $word;
        }
    }

    return $mostFrequentWord;
}


?>
