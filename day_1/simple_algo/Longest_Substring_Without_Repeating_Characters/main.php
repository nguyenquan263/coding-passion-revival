<?php 
class Solution {

    /**
     * @param String $s
     * @return Integer
     */
    function lengthOfLongestSubstring($s) {
        $lastSeen = [];   // character => index where it last appeared
        $start = 0;       // left edge of the current window
        $best = 0;

        for ($i = 0; $i < strlen($s); $i++)
        {
            $ch = $s[$i];

            // duplicate inside the window: move the left edge past the old one
            if (isset($lastSeen[$ch]) && $lastSeen[$ch] >= $start)
            {
                $start = $lastSeen[$ch] + 1;
            }

            $lastSeen[$ch] = $i;
            $best = max($best, $i - $start + 1);
        }

        return $best;
    }
}
?>