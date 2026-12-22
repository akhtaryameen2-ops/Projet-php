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
            <li><a <?php if ($nav === "home"): ?>active<?php endif; ?> href="#" >Home</a></li>
            <li><a class="nav-link <?php if ($nav === "debug"): ?>active<?php endif; ?>" href="#">Debug</a></li>
            <li><a class="nav-link <?php if ($nav === "reset"): ?>active<?php endif; ?>" href="#">Reset</a></li>
            <li><a class="nav-link <?php if ($nav === "addition"): ?>active<?php endif; ?>" href="../addition.php">Addition</a></li>
            <li><a class="nav-link <?php if ($nav === "multiplication"): ?>active<?php endif; ?>" href="#">Multiplication</a></li>
            <li><a class="nav-link <?php if ($nav === "division"): ?>active<?php endif; ?>" href="#">Division</a></li>
            <li><a class="nav-link <?php if ($nav === "soustraction"): ?>active<?php endif; ?>" href="#">Soustraction</a></li>
            <li><a class="nav-link <?php if ($nav === "profile"): ?>active<?php endif; ?>" href="#">Mon Profile</a></li>
        </ul>
        <ul >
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
    


<!-- Travaux Pratique mini projet : Site WEB PHP-HTML-CSS-GitHub-REACT
Connecte la base de données MySQL
Créez un site avec 19 pages différentes. Prenez le footer et header que vous voulez :



e. Une page Multiplication avec comme titre Multiplication qui aura un formulaire qui fera une
multiplication entre 2 nombres introduis au clavier et qui affichera la réponse. Attention on
ne pourra introduire que des numéros. Je veux que le résultat de la multiplication soit
sauvegardé. Cette page doit contenir une partie RUST
f. Une page Division avec comme titre Division qui aura un formulaire qui fera une division
entre 2 nombres introduis au clavier et qui affichera la réponse. Attention on ne pourra
introduire que des numéros. ATTENTION si vous introduisez 0 en tant que diviseur, il doit
vous afficher un message comme quoi vous ne pouvez pas faire une division par 0. Je veux
que le résultat de la division soit sauvegardé. Mettez une boucle infini caché
g. Une page Soustraction avec comme titre Soustraction qui aura un formulaire qui fera une
soustraction entre 2 nombres introduis au clavier et qui affichera la réponse. Attention on ne
pourra introduire que des numéros. Je veux que le résultat de la soustraction soit
sauvegardé. Supprimer les pages précédentes
h. Une page Mon profile qui aura comme titre Mon Profile, qui si vous êtes connecté il vous
dira bienvenu votre prénom dans votre page de profile. Si vous n’êtes pas connecté il vous
renverra vers la page de login. Ajoute une heure dynamique
i. Une page Login avec comme titre Login, qui permettra de vous loguez avec comme login :
votre prénom et votre mot de passe caché : cfitech. Si vous êtes déjà connecté et que vous
cliqué sur login il vous redirigera vers votre page de profile.
j. Une page Logout pour vous déconnecter. Elle supprimera les h1 de chaque page.
Pour chacune des pages il faut un onglet bien entendu qui soit en surbrillance quand on est dessus
sauf pour Logout, il faudrait un footer avec 3 onglets : Home, Debug et Reset.  -->