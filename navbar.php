<div class="website-heading">
    <h1> Gallery Management System </h1>
</div>

<div class="navbar">
    <div class="logo-container">
        <img class="logo-image" src="home_logo.jpg" alt="ART Holic Logo">
        <h2 class="logo-text"> ART Holic </h2>
    </div>

    <ul class="nav-links">
        <li> <a href="index.php"> <i class="fas fa-home"> </i> Home </a> </li>

        <?php
        if (isset($_SESSION['user_id'])):
        ?>

            <?php
            if (isset($_SESSION['user_id']) && $_SESSION['user_id'] === 12345678):
            ?>

                <li> <a href="upload_form.php"> <i class="fas fa-upload"> </i> Add Artwork </a> </li>

            <?php
            endif;
            ?>

            <li> <a href="cart.php"> <i class="fas fa-shopping-cart"> </i> Cart </a> </li>
            <li> <a href="about.php"> <i class="fas fa-info-circle"> </i> About Us </a> </li>
            <!--<li> <a href="contact.php"> <i class="fas fa-phone"> </i> Contact </a> </li>-->
            <li>
                <div class="profile-dropdown">
                    <a href="#" class="profile-link"> <i class="fas fa-user-circle"> </i> Profile </a>
                    <div class="dropdown-content">
                        <a href="profile.php"> <i class="fas fa-id-card"> </i> Visit Profile </a>
                        <a href="update.php"> <i class="fas fa-user-edit"> </i> Update Profile </a>
                        <a href="collection.php"> <i class="fas fa-image"> </i> My Collection </a>
                        <a href="orders.php"> <i class="fas fa-shopping-bag"> </i> My Orders </a>
                        <a href="logout.php"> <i class="fas fa-sign-out-alt"> </i> Logout </a>
                    </div>
                </div>
            </li>

        <?php
        else:
        ?>
            <li> <a href="register_form.php"> <i class="fas fa-user-plus"> </i> Register </a> </li>
            <li> <a href="login_form.php"> <i class="fas fa-sign-in-alt"> </i> Login </a> </li>
            <li> <a href="about.php"> <i class="fas fa-envelope"> </i> About Us </a> </li>
            <!--<li> <a href="contact.php"> <i class="fas fa-phone"> </i> Contact </a> </li>-->

        <?php
        endif;
        ?>

    </ul>
</div>