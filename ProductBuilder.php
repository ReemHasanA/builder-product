<?php

class ProductBuilder
{
    protected $product;
    public function __construct()
    {
        $this->reset();
    }

    public function reset()
    {
        $this->product = array();
    }
    public function details($data)
    {
        $this->product["details"] = $data;
    }
    public function variants($data)
    {
        $this->product["variants"] = $data;
    }
    public function shippingMethods($data)
    {
        $this->product["shippingMethods"] = $data;
    }
    public function get(): array
    {
        return $this->product;
    }
}