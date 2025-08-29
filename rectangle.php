<?php

class Rectangle
{
    public float|int $width;
    public float|int $height;

    public function __construct(float|int $width = 1, float|int $height = 1)
    {
        $this->width = $width;
        $this->height = $height;
    }


    public function getArea(): float|int
    {
        return $this->width * $this->height;
    }

    public function getPerimeter(): float|int
    {
        return 2 * ($this->width + $this->height);
    }
}