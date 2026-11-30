<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Week 2 - Advanced PHP</title>
</head>
<body>

    <h1>Week 2 - Advanced PHP</h1>
    <p>Full Stack Web Development - Week 2 Tutorial</p>

    <?php
        $categories = ["Laptops", "Phones", "Accessories", "Audio"];

        echo "<ul>";

        foreach ($categories as $category) {
            echo "<li> $category </li>";
        }

        echo "</ul>";
    ?>

    <?php
        $product = [
            "name" => "Wireless Mouse",
            "price" => 850,
            "stock" => 12
        ];
    ?>

    <h1 style="color:blue">Sample Product</h1>

    Name = <?= $product["name"] ?> <br>
    Price = <?= $product["price"] ?> <br>
    Stock = <?= $product["stock"] ?> <br>

    <?php
        $products = [
            ["id"=>101, "name"=>"Wireless Mouse", "category"=>"Accessories", "price"=>850, "stock"=>12],
            ["id"=>102, "name"=>"USB-C Cable", "category"=>"Accessories", "price"=>350, "stock"=>25],
            ["id"=>103, "name"=>"Keyboard", "category"=>"Accessories", "price"=>1000, "stock"=>33],
            ["id"=>104, "name"=>"Air Pod", "category"=>"Accessories", "price"=>2500, "stock"=>34],
            ["id"=>105, "name"=>"Charger", "category"=>"Accessories", "price"=>700, "stock"=>10]
        ];

        foreach ($products as $product):
    ?>

        <h3><?= $product["name"] ?></h3>
        <h3><?= $product["category"] ?></h3>
        <h3><?= $product["price"] ?></h3>
        <h3><?= $product["stock"] ?></h3>

    <?php endforeach; ?>

</body>
</html>