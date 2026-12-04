<?php
// Gotta find the squares in a matrix
// Only scan positions of the trees.
// Each tree on a line will be evaluated as a top left coordinate.
class Edge
{
    public $start;
    public $end;
    public $distance;

    public function __construct($start, $end, $distance)
    {
        $this->start = $start;
        $this->end = $end;
        $this->distance = $distance;
    }

    public function equals(Edge $edge)
    {
        return $this->start === $edge->start && $this->end === $edge->end and $this->distance === $edge->distance;
    }
}
//$row = 0;
//$forrest = [];
//$total = 0;
//$fp = fopen('day-3-input.txt', 'r');
//while (false !== $line = fgets($fp)) {
//    $line = trim($line);
//    preg_match_all('/#/', $line, $trees, PREG_OFFSET_CAPTURE | PREG_UNMATCHED_AS_NULL);
//    // Partially empty grid of trees.  Each row has a boolean in the column where a tree is.
//    // The row key is y-axis, $tree[1] is x-axis.
//    $x = [];
//    foreach ($trees[0] as $tree) {
//        // $tree[1] is x-axis AND left point of edge.
//        // For each point, we need to look back to find all the starting points of that edge....
//        // or we could create a match condition going forward to find all the ending points of that edge.
//        foreach ($x as $start) {
//            $distance = $tree[1] - $start;
//            $edge = new Edge($start, $tree[1], $distance);
//            $matches[$edge->distance][] = $edge;
//            $edges[$row][] = $edge;
//
//            if (!empty($edges[$row - $distance])) {
//                foreach ($edges[$row - $distance] as $edge2) {
//                    if ($edge->equals($edge2)) {
//                        $total++;
//                    }
//                }
//            }
//        }
//        $x[] = $tree[1];
//    }
//
//    $row++;
//}
// Right answer was 273
//print $total . PHP_EOL;
//fclose($fp);

// can probably use same approach, but need to capture an offset... distance would still be the same, slope would be the y-axis difference
// probably have to have consistent anchor point (always first observed) so slope would have to be negative (pointing backwards).. Save this
// for later, need to actually work.

// Think we just get each start point and create max edges in down left, down right and to the right.
// Then, theoretically, we can just fit any smaller edges into that?  Maybe.

$row = 0;
$edges = [];

$fp = fopen('day-3-input.txt', 'r');
$max = 0;
while (false !== $line = fgets($fp)) {
    if (empty($max)) {
        $max = strlen(trim($line));
    }
    preg_match_all('/#/', $line, $hits, PREG_OFFSET_CAPTURE | PREG_UNMATCHED_AS_NULL);
    // collect the column numbers
    $cols = array_map(fn($tree) => $tree[1] , $hits[0]);
    foreach ($cols as $col) {
        $map["$col:$row"] = true;
    }
    $row++;
}
// There's the map.  Now find squares...
$straight = 0;
foreach (array_keys($map) as $tree) {
    list($x, $y) = array_map(fn($tree) => intval($tree), explode(':', $tree));
    // should be able to just scan for squares up to the max size.
    for ($i = 1; $x + $i < $max && $y + $i < $max; $i++) {
        // already found top left in x:y
        // calculate coordinate triplets to max.
        $tr = $x + $i . ":$y";
        $bl = $x . ":" . ($y + $i);
        $br = $x + $i . ":" . ($y + $i);
        if (isset($map[$tr]) && isset($map[$bl]) && isset($map[$br])) {
            $straight += 1;
        }
    }
}
print "straight:" . $straight . PHP_EOL;

/// shifty ones.
$skewed = 0;
foreach (array_keys($map) as $tree) {
    // We have a 0 index so we need to subtract 1 from max.
    list($x, $y) = array_map(fn($tree) => intval($tree), explode(':', $tree));
    // min length is 2 for a square.
    for ($length = 2; $length < $max; $length++) {
        // already found top left in x:y
        // calculate coordinate triplets to max length.
        $tr = $bl = $br = '';
        // Can rotate one or more points, up to the length.
        // Fun inner loop here.
        for ($drop = 1; $drop < $length; $drop++) {
            // now calculate coordinates.
            $trX = $x + $length - $drop;
            $trY = $y + $drop;
            $tr = $trX . ":" . $trY;
            // Samish process, but we take inverse of trX, and use $tr as our ref.
            $brX = $trX - $drop;
            $brY = $y + ($length - $drop) + $drop;
            $br = $brX . ":" . $brY;
            // No
            $blX = $x - $drop; //$trX - $brX - $x;
            $blY = $y + ($length - $drop); //($length + $brX) - $length;
            $bl = $blX. ":" . $blY;
            if (isset($map[$tr]) && isset($map[$bl]) && isset($map[$br])) {
                $skewed += 1;
            }
        }
    }
}
print "Skewed: " . $skewed . PHP_EOL;
print "Total Squares: " . ($skewed + $straight) . PHP_EOL;

// something goofy about 3 x 3 squares.



