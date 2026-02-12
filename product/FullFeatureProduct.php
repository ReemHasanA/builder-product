<?php

namespace Product;

final class FullFeatureProduct extends BasicProduct
{
    public function addVariants(array $variants)
    {
        $this->productBuilder->variants($variants);
        return $this;
    }
    public function addShippingMethods(array $shippingMethods)
    {
        $this->productBuilder->shippingMethods($shippingMethods);
        return $this;
    }
}
