<?php

class Rectangle {
    private $width;
    private $height;
    

    public function __construct($width = 1, $height = 1) {
        $this->width = $width;
        $this->height = $height;
    }

    public function getWidth() {
        return $this->width;
    }
    
    public function getHeight() {
        return $this->height;
    }
    
    public function setWidth($width) {
        $this->width = $width;
    }
    
    public function setHeight($height) {
        $this->height = $height;
    }
    
    public function getArea() {
        return $this->width * $this->height;
    }
    
    public function getPerimeter() {
        return 2 * ($this->width + $this->height);
    }
}

echo "<h2>Rectangle</h2>";

$rect1 = new Rectangle();
echo "Rectangle 1 (default): Width = " . $rect1->getWidth() . ", Height = " . $rect1->getHeight() . "<br>";
echo "Area: " . $rect1->getArea() . "<br>";
echo "Perimeter: " . $rect1->getPerimeter() . "<br><br>";

$rect2 = new Rectangle(5, 10);
echo "Rectangle 2: Width = " . $rect2->getWidth() . ", Height = " . $rect2->getHeight() . "<br>";
echo "Area: " . $rect2->getArea() . "<br>";
echo "Perimeter: " . $rect2->getPerimeter() . "<br><br>";

$rect2->setWidth(7);
$rect2->setHeight(3);
echo "Rectangle 2 (modified): Width = " . $rect2->getWidth() . ", Height = " . $rect2->getHeight() . "<br>";
echo "Area: " . $rect2->getArea() . "<br>";
echo "Perimeter: " . $rect2->getPerimeter() . "<br>";

?>