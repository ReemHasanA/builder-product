<?php

namespace Product;

use ProductBuilder;

class BasicProduct
{
    public function __construct(
        public ProductBuilder $productBuilder
    )
    {}

    public function addDetails($details)
    {
        $this->productBuilder->details($details);
        return $this;
    }
    public function build()
    {
        return $this->productBuilder->get();
    }

}
