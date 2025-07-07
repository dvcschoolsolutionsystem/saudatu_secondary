<?php
if ($graduated == 1) {
?>
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="panel panel-default">
                    <div class="panel-heading" id="p_heading" style="height: 600px;">
                        <h4 style="margin-top: 300px; text-align: center;">Dear <?php echo $name1 ?>, You have Graduated
                            from <?php echo $name ?>.<br>We wish you well in life and hope to see you scale higher heights
                            <br> have a nice day <br><br><a href="logout.php" class="btn">Logout</a>
                        </h4>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php } ?>


<!-- Side bar -->
<nav>
    <!-- image -->
    <div class="logo">
        <img src="../img/logo.png" alt="logo" class="img-fluid">
    </div>

    <!-- nav box -->
    <div class="nav-box">

        <!-- nav list -->
        <ul class="nav-list">

            <?php foreach ($nav_items as $item) { ?>
                <li class="nav-item">
                    <a href="<?= $item['link'] ?>" class="nav-link <?= $item['name'] == $title ? 'active' : '' ?>">
                        <span class="icon"><i data-feather="<?= $item['icon'] ?>"></i></span>
                        <span><?= $item['name'] ?></span>
                    </a>
                </li>
            <?php } ?>

        </ul>
    </div>
</nav>
<div class="viewbox-nav">
    <h1>
        <?= $title ?>
    </h1>

    <div id="droppy" class="dropdown">
        <div class="profile-bar dropdown-toggle" type="button" id="dropdownMenuButton1" data-bs-toggle="dropdown" aria-expanded="false">
            <div class="image">
                <img src="<?= $img2 ?>" alt="">
            </div>
            <div class="content">
                <p>
                    <?= $name1 ?>'s Parent
                </p>
                <center>
                    <span class="badge bg-secondary"><?= $auth->select14('class', 'class', 'sn', $class) ?></span>
                </center>
            </div>
        </div>

        <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1" style="top: 20px;">

            <?php foreach ($mini_nave_items as $item) { ?>
                <li>
                    <a href="<?= $item['link'] ?>" class="dropdown-item">
                        <span class="icon"><i data-feather="<?= $item['icon'] ?>"></i></span>
                        <span>
                            <?= $item['name'] ?>
                        </span>
                    </a>
                </li>
            <?php } ?>
        </ul>
    </div>

    <button id="sidebarBtn">
        <i data-feather="menu"></i>
    </button>
</div>