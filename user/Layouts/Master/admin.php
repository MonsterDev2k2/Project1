
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <title>NXB Hà Nội</title>
        <!-- Favicon-->
        <link rel="icon" type="image/x-icon" href="css/favicon.ico" />
        <!-- Bootstrap icons-->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css" rel="stylesheet" />
        <!-- Core theme CSS (includes Bootstrap)-->
        <link href="css/styles2.css" rel="stylesheet" />
        <link href="css/styles.css" rel="stylesheet" />
        <!-- font-awesome-->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"/>
    </head>
    <body>
        <!-- Header-->
        <header>

        </header>


        <!-- Master page layout       -->
        <?php
        if (isset($_GET['pagelayout'])){
            switch ($_GET['pagelayout']) {
                case 'product': include_once('Layouts/Master/product.php'); break;
                case 'cart': include_once('Layouts/Master/cart.php'); break;
                case 'checkout': include_once('Layouts/Master/checkout.php'); break;
                case 'order_history': include_once('Layouts/Master/order_history.php'); break;
                case 'order_detail': include_once('Layouts/Master/order_detail.php'); break;
                case 'account_info': include_once('Layouts/Master/account_info.php'); break;
                case 'categories': include_once('Layouts/Master/categories.php'); break;
                case 'login': include_once('Layouts/Master/login.php'); break;
                case 'register': include_once('Layouts/Master/register.php'); break;
                case 'search': include_once('Layouts/Master/search.php'); break;
                case 'allproducts': include_once('Layouts/Master/allproducts.php'); break;
                case 'success': include_once('Layouts/Master/success.php'); break;

            }
        }
        else {
            include_once('Layouts/Master/dashboard.php');
        }

        ?>

        <!-- Footer-->

        <!-- Bootstrap core JS-->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
        <!-- Core theme JS-->
        <script src="css/scripts.js"></script>
    </body>
</html>
