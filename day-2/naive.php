<?php
// Challenge one.
class RainbowRobot {
    private array $map = [
        'r' => 1,
        'o' => 2,
        'y' => 3,
        'g' => 4,
        'b' => 5,
        'v' => 6
    ];

    private int $size;

    public function __construct()
    {
        $this->size = count($this->map);
    }

    public function calculateDistance($filepath): int
    {
        $total = 0;
        $first = 1;
        foreach ($this->readInput($filepath) as $char) {
            $second = $this->map[$char];
            if ($second > $first) {
                $total += ($second - $first);
            } else if ($second < $first) {
                $total += ($this->size - $first) + $second;
            } else {
                $total += $this->size;
            }
            $first = $second;
        }

        return $total;
    }

    protected function readInput($filepath): Generator
    {
        $input = fopen($filepath, 'r');
        while (false !== $char = fgetc($input)) {
            yield $char;
        }
        fclose($input);
    }
}

$robot = new RainbowRobot();
echo 'Total Distance: ' . $robot->calculateDistance('day-2-input.txt') . PHP_EOL;

// Challenge two.
class RainbowRobotMax extends RainbowRobot
{
    private array $strings = [];

    public function __construct()
    {
        parent::__construct();
        $this->strings = [
            'r' => '',
            'v' => '',
            'b' => '',
            'g' => '',
            'y' => '',
            'o' => '',
        ];
    }

    protected function readInput($filepath): Generator
    {
        // Furthest distance is always either the same character
        // or the one directly before it.  We start on r so
        // the order should be r, v, b, g, y, o

        // Read the file and aggregate strings.
        $fp = fopen($filepath, 'r');
        while (false !== $char = fgetc($fp)) {
            $this->strings[$char] .= $char;
        }
        fclose($fp);
        foreach ($this->strings as $string) {
            for ($i = 0; $i < strlen($string); $i++) {
                yield $string[$i];
            }
        }
    }
}

$robot2 = new RainbowRobotMax();
echo 'Total MAX Distance: ' . $robot2->calculateDistance('day-2-input.txt') . PHP_EOL;


