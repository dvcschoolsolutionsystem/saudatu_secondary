<!-- Side bar -->
<nav>
    <!-- image -->
    <div class="logo">
        <img src="<?= $auth->SiteLogo() ?>" alt="logo" class="img-fluid">
    </div>

    <!-- nav box -->
    <div class="nav-box">

        <!-- nav list -->
        <ul class="nav-list">

            <?php foreach ($nav_items as $item) { ?>
                <li class="nav-item">
                    <a href="<?= $item['link'] ?>" class="nav-link <?= $item['name'] == $title ? 'active' : '' ?>">
                        <span class="icon"><i data-feather="<?= $item['icon'] ?>"></i></span>
                        <span style="font-size:17px"><?= $item['name'] ?></span>
                    </a>
                </li>
            <?php } ?>

        </ul>
    </div>
</nav>
<div class="viewbox-nav">
    <h1 style="font-size:20px">
        <?= $title ?>
    </h1>

    <div id="droppy" class="dropdown">
        <div class="profile-bar dropdown-toggle" type="button" id="dropdownMenuButton1" data-bs-toggle="dropdown" aria-expanded="false">
            <div class="image">
                <img src="<?= $img2 ?>" alt="">
            </div>
            <div class="content">
                <p>
                    <?= $name_nav ?>
                </p>
                <span class="badge bg-secondary"><?= $role ?></span>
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