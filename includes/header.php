<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>

    <?php
    if (isset($title)):
            echo $title;
        else:
            echo "Mon site";
        endif
    ?>
    </title>
</head>
<body>

<header>
    <div class="logo">

    </div>

    <nav>
        <ul>
            <li><a class="nav-link <?php if ($nav === "home"): ?>active<?php endif; ?>" href="#" >Home</a></li>
            <li><a class="nav-link <?php if ($nav === "debug"): ?>active<?php endif; ?>" href="#">Debug</a></li>
            <li><a class="nav-link <?php if ($nav === "reset"): ?>active<?php endif; ?>" href="#">Reset</a></li>
            <li><a class="nav-link <?php if ($nav === "addition"): ?>active<?php endif; ?>" href="#">Addition</a></li>
            <li><a class="nav-link <?php if ($nav === "multiplication"): ?>active<?php endif; ?>" href="#">Multiplication</a></li>
            <li><a class="nav-link <?php if ($nav === "division"): ?>active<?php endif; ?>" href="#">Division</a></li>
            <li><a class="nav-link <?php if ($nav === "soustraction"): ?>active<?php endif; ?>" href="#">Soustraction</a></li>
            <li><a class="nav-link <?php if ($nav === "profile"): ?>active<?php endif; ?>" href="#">Mon Profile</a></li>
        </ul>
        <ul class="navbar-nav">
                        <?php 
                        if (!is_connected()) {?>
                            <li class="nav-item <?php if ($nav === "login"): ?> active <?php endif ?>">
                            <a class="nav-link" href="login">Login</a>
                        </li>
                        <?php
                        };
                        
                        
                        ?>
                         <?php 
                        if (is_connected()) {?>
                        <li class="nav-item">
                            <a class="nav-link" href="logout">Logout</a>
                        </li>
                        <?php
                        };
                        ?>
                    </ul>
    </nav>
</header>
    


