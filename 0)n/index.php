<?php

function lengthOfLongestSubstring($s) {
    // Stores last seen index of each character
    $lastSeen = [];

    $left = 0;        // Left pointer of sliding window
    $maxLength = 0;   // Result

    $len = strlen($s);

    for ($right = 0; $right < $len; $right++) {
        $char = $s[$right];

        // If character is seen and inside current window
        if (isset($lastSeen[$char]) && $lastSeen[$char] >= $left) {
            // Move left pointer after previous occurrence
            $left = $lastSeen[$char] + 1;
        }

        // Update last seen index
        $lastSeen[$char] = $right;

        // Calculate window size
        $currentLength = $right - $left + 1;

        // Update maximum length
        $maxLength = max($maxLength, $currentLength);
    }

    return $maxLength;
}


$s = "abcabcbb";
echo lengthOfLongestSubstring($s); 

?>