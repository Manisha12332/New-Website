<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="assets/images/icon.png" type="image/png">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" media="all">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">

</head>

<body>
    <div class="top-nav">
        <div class="container-fluid">
            <div class="row">
                <div class="topnavone">
                    <a class="email" href="info@lab.com">
                        <i class="bi bi-envelope-paper"></i>
                        info@safetydex.com</a>
                </div>
                <div class="topnavtwo">
                    <div class="searchInput">
                        <input type="text" placeholder="Search product here...">
                        <button>Search</button>
                        <div class="resultBox"></div>
                    </div>
                </div>
                <div class="topnavthree">

                    <div class="account dropdown-hover">
                        <a href="#" class="accountLink">
                            <i class="fa-regular fa-user"></i> My Profile
                        </a>
                        <div class="dropdown-menu">
                            <a href="Sign-in.php">Sign In</a>
                            <a href="sign-up.php">Sign Up</a>
                        </div>

                    </div>
                    <a href="#" class="cartbtn">
                        <i class="fa-solid fa-cart-arrow-down"></i>
                        <span class="cart-badge" id="cartCount">2</span> Cart
                    </a>
                </div>

            </div>
            <div class="row navbarr">
                <div class="logoimg">
                    <a href="index.php"> <img src="assets/images/logo.png" alt="logo"></a>
                </div>
                <div class="navlinks" id="navLinks">
                    <a href="index.php" class="nav-link">Home</a>
                    <a href="section.php" class="nav-link">Laboratory Equipment</a>
                    <a href="catalogs.php" class="nav-link">All Catalogs</a>
                    <a href="aboutUS.php" class="nav-link">About Us</a>
                    <a href="contactUs.php" class="nav-link">Contact Us</a>
                </div>
                <div class="quote-button-wrapper">
                    <button class="btn btn-sm text-white ctmbtn animated-btn" data-bs-toggle="modal" data-bs-target="#exampleModal">
                        <span></span>
                        <span></span>
                        <span></span>
                        <span></span>
                        Request Quote
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script src="assets/js/js.js"></script>
    <script src="	https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Modal -->
    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Request Quote Form</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <form>
                        <div class="row">
                            <div class="col-6 mb-3">
                                <input type="text" class="form-control" placeholder="Name">
                            </div>
                            <div class="col-6 mb-3">
                                <input type="email" class="form-control" placeholder="Email">
                            </div>
                            <div class="col-6 mb-3">
                                <input type="text" class="form-control" placeholder="Company Name">
                            </div>
                            <div class="col-6 mb-3">
                                <input type="text" class="form-control" placeholder="Product">
                            </div>
                            <div class="col-12 mb-3">
                                <textarea class="form-control" rows="3" placeholder="Message"></textarea>
                            </div>
                        </div>
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <div class="captcha-box">PI5</div>
                            <input type="text" class="form-control captcha-input" placeholder="Enter Captcha">
                            <button type="button" class="refresh-btn"><i class="fa fa-refresh"></i></button>
                        </div>
                    </form>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary close" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary submitt">Submit</button>
                </div>

            </div>
        </div>
    </div>
</body>
<script>
    function toggleCategoryMenu() {
        const menu = document.getElementById('categoryDropdown');
        menu.classList.toggle('active');
    }


    /*******Captcha */
    document.querySelector('.refresh-btn').addEventListener('click', () => {
        const chars = "ABCDEFGHJKLMNPQRSTUVWXYZ23456789";
        let captcha = "";
        for (let i = 0; i < 3; i++) {
            captcha += chars[Math.floor(Math.random() * chars.length)];
        }
        document.querySelector('.captcha-box').textContent = captcha;
    });
</script>


</html>