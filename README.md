# Builder Task
build nproduct using builder pattern

## Usage
```php
$builder = new ProductBuilder();
$product = new FullFeatureProduct($builder);

$product->addDetails(['name' => 'Laptop'])
        ->addVariants(['Color' => 'Silver'])
        ->addShippingMethods(['Aramex', 'DHL'])
        ->build();
```