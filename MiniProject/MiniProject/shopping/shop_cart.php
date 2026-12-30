<?php  include 'secondNavbar.php';?> 

<?php
session_start();
$total_price = 0;
$item_price = 0;
$msg = "";
$db = mysqli_connect('localhost', '<REPLACE_USERNAME>', '<REPLACE_PASSWORD>', 'project');
$table = "shop";
if (!empty($_GET["action"])) {
    switch ($_GET["action"]) {
        case "remove":
            if (!empty($_SESSION["cart_item"])) {
                foreach ($_SESSION["cart_item"] as $k => $v) {
                    if ($_GET["code"] == $k)
                        unset($_SESSION["cart_item"][$k]);
                    if (empty($_SESSION["cart_item"]))
                        unset($_SESSION["cart_item"]);
                }
                $msg = "Item removed";
            }
            break;
        case "empty":
            unset($_SESSION["cart_item"]);
            $total_price = 0;
            $msg = "All item(s) removed";
            break;
    }
}
?>
<html>
    <head>
        <title>Shop Cart</title>
        <link href="shop_style.css" type="text/css" rel="stylesheet" />
    </head>
    <body>
        <iframe src="announcement.php" frameBorder = "0" scrolling="no" style="width: 100%; height:30px;"></iframe>
        <div id="shopping-cart">
            <h2 style="text-align:center">Cart</h2>
            <?php if ($msg != "") echo'<div class="statusmsg" style="margin-top: 20px">' . $msg . '</div>' ?>
            <?php
            if (isset($_SESSION["cart_item"])) {
                $item_total = 0;
                $i=0;
                ?>	
                <?php
                foreach ($_SESSION["cart_item"] as $item) {
                    $query = "SELECT * FROM $table WHERE code = '" . $item["code"] . "'";
                    $result = mysqli_query($db, $query);
                    while ($row = mysqli_fetch_assoc($result)) {
                        $product_info[0] = $row;
                    }
                    ?>
                    <div class="product-item" onMouseOver="document.getElementById('<?php echo $item["code"]; ?>').style.display = 'block';"  onMouseOut="document.getElementById('<?php echo $item["code"]; ?>').style.display = '';" >
                        <div class="product-image"><img style="height: 100px;width: 100px" src="data:image/jpg;charset=utf8;base64,<?php echo base64_encode($item["image"]); ?>"></div>                        <div><strong><?php echo $item["name"]; ?></strong></div>
                        <div class="product-price"><?php echo "$" . $item["price"]; ?></div>
                        <div>Quantity: <?php echo $item["quantity"]; ?></div>
                        <div class="btnRemoveAction" id="<?php echo $item["code"]; ?>"><a href="shop_cart.php?action=remove&code=<?php echo $item["code"]; ?>" title="Remove from Cart">x</a></div>
                    </div>
                    <?php
                    
                    $item_price = $item["price"] * $item["quantity"];
                    $total_price += $item_price;
                    $i++;
                    if(($i%4)==0)echo"<br>";  
                }
                echo "<hr style=><div style='bold'><br>Total price: $" . sprintf("%0.2f", $total_price) . "</div>";
                echo"<input type='hidden' name='amount'  id='amount' value=" . sprintf("%0.2f", $total_price * 0.71699) . ">";
            }
            ?>
            <!--Hide empty cart button when no item is in cart-->
            <?php if (($total_price == 0) && ($msg == "")) echo'<div class="statusmsg" style="margin-top: 20px">Cart empty</div>' ?>
            <div class="cart_footer_link">
                <?php if ($total_price != 0) echo'<a href="shop_cart.php?action=empty" class="btn">Clear Cart</a>' ?>
                <a href="shop.php" title="Cart" class="btn">Continue Shopping</a>
                <!-- Paypal code starts here && hide is price is less than 0, no item in cart -->
                <?php
                if ($total_price != 0)
                    echo '<p><br>Checkout with:<p/>
        <script src="https://www.paypal.com/sdk/js?client-id=<REPLACE_PAYPAL_CLIENT_ID>"> // Replace YOUR_CLIENT_ID with your sandbox client ID
    </script>

    <div id="paypal-button-container" style="display: block;
    margin-left: auto;
    margin-right: auto;height:10px;";>

    <!-- Add the checkout buttons, set up the order and approve the order -->
    <script>
      paypal.Buttons({
        createOrder: function(data, actions) {
          var amt = document.getElementById("amount").value;
          return actions.order.create({
            purchase_units: [{
              amount: {
                value: amt
              }
            }]
          });
        },
        onApprove: function(data, actions) {
          return actions.order.capture().then(function(details) {
            alert(\'Payment completed by \' + details.payer.name.given_name);
            window.location.replace("http://localhost:8080/MiniProject/shopping/shop_cart_sucess.php");
          });
        }
      }).render(\'#paypal-button-container\'); // Display payment options on your web page</div>
    </script>';
                ?>
                <!-- Paypal code ends here -->
                
            </div>
        </div>

        <script>
            function toggleAction(id) {
                if (document.getElementById("remove" + id).style.display == 'none') {
                    document.getElementById("remove" + id).style.display = 'block';
                } else {
                    document.getElementById("remove" + id).style.display = 'none';
                }
            }
        </script>
        <br><br><br><br><br><br><br><br>
    </body>
</html>
<?php include 'footer.php'?>