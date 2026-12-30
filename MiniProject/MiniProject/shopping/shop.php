        <?php  include 'secondNavbar.php';
session_start();
$db = mysqli_connect('localhost', '<REPLACE_USERNAME>', '<REPLACE_PASSWORD>', 'project');
$msg = "";
$table = "shop";
if (!empty($_GET["action"])) {
    switch ($_GET["action"]) {
        case "add":
            $msg = "";
            /* check if user left empty quantity box empty */
            if ((!empty($_POST["quantity"])) && (($_POST["quantity"]) > 0)) {
                $query = "SELECT * FROM $table WHERE code='" . $_GET["code"] . "'";
                $result = mysqli_query($db, $query);
                while ($row = mysqli_fetch_assoc($result)) {
                    $productByCode[] = $row;
                }
                /* Store item detail into a array based of product code
                  itemArray stores all the item detail that in the cart */
                $itemArray = array(
                    $productByCode[0]["code"] =>
                    /* Store item, name, quantity, price into array */
                    array('name' => $productByCode[0]["name"],
                        'code' => $productByCode[0]["code"],
                        'quantity' => $_POST["quantity"],
                        'price' => $productByCode[0]["price"],
                        'image' => $productByCode[0]["image"])
                );

                /* Check if cart is not empty */
                if (!empty($_SESSION["cart_item"])) {
                    /* cart not empty check if product code exist in cart array */
                    if (in_array($productByCode[0]["code"], $_SESSION["cart_item"])) {
                        /* product code exist in cart and update the quantity */
                        foreach ($_SESSION["cart_item"] as $k => $v) {
                            if ($productByCode[0]["code"] == $k) {
                                $_SESSION["cart_item"][$k]["quantity"] = $_POST["quantity"];
                            }
                        }
                        $msg = "Item added/updated to cart";
                    } else {
                        /* product code not exist in cart array, so just add as new item */
                        $_SESSION["cart_item"] = array_merge($_SESSION["cart_item"], $itemArray);
                        $msg = "Item added/updated to cart";
                    }
                } else {
                    /* cart is empty so just add the item array */
                    $_SESSION["cart_item"] = $itemArray;
                    $msg = "Item added/updated to cart";
                }
            } else {
                $msg = "Item add/update failed- Quantity need to be more than 0";
            }
            break;
    }
}
?>
<html>
    <head>
        <title>Shop</title>
        <link href="shop_style.css" type="text/css" rel="stylesheet" />
    </head>
    <body>
        <iframe src="announcement.php" frameBorder = "0" scrolling="no" style="width: 100%; height:30px;"></iframe>
        <?php
        $session_items = 0;
         $results2 = mysqli_query($db, "SELECT * FROM $table");
        if (($row2 = mysqli_fetch_assoc($results2))==0)$msg="Sorry, No product available currently";
        if (!empty($_SESSION["cart_item"])) {
            $session_items = count($_SESSION["cart_item"]);
        }
        ?>
        <h2 style="text-align:center">Product</h2>
        <div id="product-grid">
            <div class="top_links">
                <a href="shop_cart.php" title="Cart"><img src="cart.png"
                                                          width=30" height="30"><span class="cart">&nbsp;<?php echo $session_items; ?>&nbsp;</span></a>
            </div>
            <?php if (($msg != "") && ($msg != "Item add/update failed- Quantity need to be more than 0"))
                echo'<div class="statusmsg">' . $msg . '</div>';
            else if ($msg != "")
                echo'<div class="statusmsg errormsg">' . $msg . '</div>'
                ?>
            <?php
            $query = "SELECT * FROM $table ORDER BY id ASC";
            $result = mysqli_query($db, $query);
            while ($row = mysqli_fetch_assoc($result)) {
                $product_array[] = $row;
            }
            if (!empty($product_array)) {
                $i = 0;
                foreach ($product_array as $key => $value) {
                    $i++;
                    if (($i % 4) == 1)
                        echo"<br>";
                    ?>
                    <div class="product-item">
                        <form method="post" action="shop.php?action=add&code=<?php echo $product_array[$key]["code"]; ?>">
                            <div class="product-image"><img style="height: 100px;width: 100px" src="data:image/jpg;charset=utf8;base64,<?php echo base64_encode($product_array[$key]["image"]); ?>"></div>
                            <div><strong><?php echo $product_array[$key]["name"]; ?></strong></div>
                            <div class="product-price"><?php echo "$" . $product_array[$key]["price"]; ?></div>
                            <div><input type="number" name="quantity" value="1" style="width: 60px"/><input type="submit" value="Add to cart" class="btnAddAction" /></div>
                        </form>
                    </div>
        <?php
    }
}
?>
        </div>
    </body>
</html>
<?php include 'footer.php'?>