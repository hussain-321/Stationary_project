<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
<style>
body{
    font-family:'Roboto',sans-serif;
}


.main-navbar{
    background:#7d0fc240; 
    border-bottom:1px solid #c2b3ff;
    padding:14px 0;
}


.nav-all-right{
    display:flex;
    align-items:center;
    justify-content:flex-end;
    width:100%;
}


.logo{
    font-size:28px;
    font-weight:700;
    color:#4b2ea8;
    text-decoration:none;
    margin-right:600px;
}
.logo:hover{color:#4b2ea8;}


.main-menu{
    display:flex;
    list-style:none;
    padding:0;
    margin:0;
}
.main-menu li a{
    padding:10px 22px;
    color:#2f2a4d;
    font-size:16px;
    font-weight:500;
    text-decoration:none;
}
.main-menu li a:hover{
    color:#4b2ea8;
}


.header-icons a{
    color:#2f2a4d;
    font-size:20px;
    margin-left:20px;
    position:relative;
}
.header-icons a:hover{
    color:#4b2ea8;
}


.badge-cart{
    position:absolute;
    top:-7px;
    right:-10px;
    background:#4b2ea8;
    color:#fff;
    font-size:11px;
    padding:2px 6px;
    border-radius:50%;
    font-weight:600;
}
</style>

</head>
<body>
 <nav class="main-navbar">
    <div class="container">

        
        <div class="nav-all-right">

            <a href="index.php" class="logo">STATIONERY</a>

            <ul class="main-menu d-none d-lg-flex">
                <li><a href="index.php">Home</a></li>
                <li><a href="shop.php">Shop</a></li>
                <li><a href="about.php">About</a></li>
                <li><a href="contact.php">Contact</a></li>
            </ul>

            <div class="header-icons d-flex align-items-center">
                <a href="search.php"><i class="fa fa-search"></i></a>

                <a href="cart.php">
                    <i class="fa fa-shopping-cart"></i>
                    <span class="badge-cart">
                        <?php echo $_SESSION['cart_count'] ?? 0; ?>
                    </span>
                </a>

                <a href="login.php"><i class="fa fa-user"></i></a>
            </div>

        </div>

    </div>
</nav>   
</body>
</html>








