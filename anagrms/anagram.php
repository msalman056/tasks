<?php

function groupAnagrams($strs) {
    $map = [];

    foreach ($strs as $word) {

        // Step 1: create frequency array
        $count = array_fill(0, 26, 0);

        for ($i = 0; $i < strlen($word); $i++) {
            $index = ord($word[$i]) - ord('a');
            $count[$index]++;
        }

        // Step 2: build unique key from frequency
        $key = "";
        for ($i = 0; $i < 26; $i++) {
            $key .= $count[$i] . "#";
        }

        // Step 3: group words
        if (!isset($map[$key])) {
            $map[$key] = [];
        }

        $map[$key][] = $word;
    }

    // Step 4: return grouped values
    return array_values($map);
}

// Example
$input = ["eat", "tea", "tan", "ate", "nat", "bat"];

print_r(groupAnagrams($input));

?>