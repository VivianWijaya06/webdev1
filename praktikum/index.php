<?php
function merge(&$nums1, $m, $nums2, $n) {
    $i = $m + $n - 1;
    $j = $m - 1;
    $k = $n - 1;

    while ($k >= 0) {
        if ($j >= 0 && $nums1[$j] > $nums2[$k]) {
            $nums1[$i] = $nums1[$j];
            $j--;
        } else {
            $nums1[$i] = $nums2[$k];
            $k--;
        }
        $i--;
    }
}

function printExample($exampleNumber, $nums1, $m, $nums2, $n) {
    echo "Emxample $exampleNumber:<br>";
    echo "nums1 = [" . implode(", ", $nums1) . "]<br>";
    echo "nums2 = [" . implode(", ", $nums2) . "]<br>";
    
    $original_nums1 = array_slice($nums1, 0, $m);
    merge($nums1, $m, $nums2, $n);
    $output = [];
    foreach ($nums1 as $num) {
        if (($key = array_search($num, $original)) !== false) {
            $output[] = "<u>$num</u>";
            unset($original[$key]);
        } else {
            $output[] = $num;
        }
    }

    echo "Output: [" . implode(", ", $output) . "]<br><br>";
}
printExample(1, [1,2,3,0,0,0], 3, [2,5,6], 3);
printExample(2, [1], 1, [], 0);
printExample(3, [0],0,[1],1);
?>