<?php
class Math {
    public function pi(): float {
        return 3.141592653589793;
    }

    public function e(): float {
        return 2.718281828459045;
    }

    public function sqrt2(): float {
        return 1.414213562373095;
    }

    public function abs(float $x): float {
        if ($x < 0.0) {
            return -$x;
        }
        return $x;
    }

    public function min(float $a, float $b): float {
        if ($a < $b) {
            return $a;
        }
        return $b;
    }

    public function max(float $a, float $b): float {
        if ($a > $b) {
            return $a;
        }
        return $b;
    }

    public function floor(float $x): int {
        $i = intval($x);
        if ($x < floatval($i)) {
            return $i - 1;
        }
        return $i;
    }

    public function ceil(float $x): int {
        $i = intval($x);
        if ($x > floatval($i)) {
            return $i + 1;
        }
        return $i;
    }

    public function round(float $x): int {
        $i = intval($x);
        $diff = $x - floatval($i);
        if ($diff >= 0.5) {
            return $i + 1;
        }
        if ($diff <= -0.5) {
            return $i - 1;
        }
        return $i;
    }

    public function pow(float $base, int $exp): float {
        if ($exp < 0) {
            return 1.0 / $this->pow($base, -$exp);
        }
        $result = 1.0;
        $b = $base;
        $e = $exp;
        while ($e > 0) {
            if ($e % 2 == 1) {
                $result = $result * $b;
            }
            $b = $b * $b;
            $e = intdiv($e, 2);
        }
        return $result;
    }

    public function sqrt(float $x): float {
        if ($x < 0.0) {
            return 0.0;
        }
        if ($x == 0.0) {
            return 0.0;
        }
        $val = $x;
        $last = 0.0;
        $i = 0;
        while ($i < 100) {
            $last = $val;
            $val = 0.5 * ($val + $x / $val);
            $diff = $val - $last;
            if ($diff < 0.0) {
                $diff = -$diff;
            }
            if ($diff < 0.000000000001) {
                return $val;
            }
            $i = $i + 1;
        }
        return $val;
    }

    public function factorial(int $n): int {
        if ($n <= 1) {
            return 1;
        }
        return $n * $this->factorial($n - 1);
    }

    public function gcd(int $a, int $b): int {
        while ($b != 0) {
            $temp = $b;
            $b = $a % $b;
            $a = $temp;
        }
        return $a;
    }

    public function lcm(int $a, int $b): int {
        if ($a == 0) {
            return 0;
        }
        if ($b == 0) {
            return 0;
        }
        $prod = $a * $b;
        if ($prod < 0) {
            $prod = -$prod;
        }
        return intdiv($prod, $this->gcd($a, $b));
    }

    public function sin(float $x): float {
        $pi = $this->pi();
        $twopi = 2.0 * $pi;
        $x = $x - $twopi * floatval($this->floor($x / $twopi));
        if ($x > $pi) {
            $x = $x - $twopi;
        }
        $term = $x;
        $sum = $x;
        $x2 = $x * $x;
        $i = 1;
        while ($i < 10) {
            $term = -$term * $x2 / floatval((2 * $i) * (2 * $i + 1));
            $sum = $sum + $term;
            $i = $i + 1;
        }
        return $sum;
    }

    public function cos(float $x): float {
        return $this->sin($x + 0.5 * $this->pi());
    }

    public function tan(float $x): float {
        $c = $this->cos($x);
        if ($c == 0.0) {
            return 0.0;
        }
        return $this->sin($x) / $c;
    }

    public function deg2rad(float $deg): float {
        return $deg * $this->pi() / 180.0;
    }

    public function rad2deg(float $rad): float {
        return $rad * 180.0 / $this->pi();
    }

    public function sort(array $arr): array {
        $n = count($arr);
        $i = 0;
        while ($i < $n) {
            $j = 0;
            while ($j < $n - $i - 1) {
                if ($arr[$j] > $arr[$j + 1]) {
                    $temp = $arr[$j];
                    $arr[$j] = $arr[$j + 1];
                    $arr[$j + 1] = $temp;
                }
                $j = $j + 1;
            }
            $i = $i + 1;
        }
        return $arr;
    }

    public function mean(array $arr): float {
        $n = count($arr);
        if ($n == 0) {
            return 0.0;
        }
        $sum = 0.0;
        $i = 0;
        while ($i < $n) {
            $sum = $sum + floatval($arr[$i]);
            $i = $i + 1;
        }
        return $sum / floatval($n);
    }

    public function median(array $arr): float {
        $n = count($arr);
        if ($n == 0) {
            return 0.0;
        }
        $sorted = $this->sort($arr);
        $mid = intdiv($n, 2);
        if ($n % 2 == 0) {
            return (floatval($sorted[$mid - 1]) + floatval($sorted[$mid])) / 2.0;
        }
        return floatval($sorted[$mid]);
    }

    public function variance(array $arr): float {
        $n = count($arr);
        if ($n <= 1) {
            return 0.0;
        }
        $m = $this->mean($arr);
        $sumSqDiff = 0.0;
        $i = 0;
        while ($i < $n) {
            $diff = floatval($arr[$i]) - $m;
            $sumSqDiff = $sumSqDiff + ($diff * $diff);
            $i = $i + 1;
        }
        return $sumSqDiff / floatval($n - 1);
    }

    public function stddev(array $arr): float {
        return $this->sqrt($this->variance($arr));
    }
}
?>
