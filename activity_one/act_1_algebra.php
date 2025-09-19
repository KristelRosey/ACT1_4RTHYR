<?php
class QuadraticEquation {
    private $a;
    private $b;
    private $c;

    public function __construct($a, $b, $c) {
        $this->a = $a;
        $this->b = $b;
        $this->c = $c;
    }

    public function getA() {
        return $this->a;
    }

    public function getB() {
        return $this->b;
    }

    public function getC() {
        return $this->c;
    }

    public function getDiscriminant() {
        return ($this->b * $this->b) - (4 * $this->a * $this->c);
    }

    public function getRoot1() {
        $discriminant = $this->getDiscriminant();
        if ($discriminant >= 0) {
            return (-$this->b + sqrt($discriminant)) / (2 * $this->a);
        }
        return null; 
    }

   
    public function getRoot2() {
        $discriminant = $this->getDiscriminant();
        if ($discriminant >= 0) {
            return (-$this->b - sqrt($discriminant)) / (2 * $this->a);
        }
        return null; 
    }
}

$quadratic = new QuadraticEquation(1, -3, 2);

echo "a: " . $quadratic->getA() . "<br>";
echo "b: " . $quadratic->getB() . "<br>";
echo "c: " . $quadratic->getC() . "<br>";
echo "Discriminant: " . $quadratic->getDiscriminant() . "<br>";
echo "Root 1: " . $quadratic->getRoot1() . "<br>";
echo "Root 2: " . $quadratic->getRoot2() . "<br>";
?>
