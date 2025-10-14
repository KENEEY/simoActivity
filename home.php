<!DOCTYPE html>
<html lang="en">
<head>
    <title>World Cities</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h2>Cities</h2>
    </header>

    <section>
        <nav>
            <ul>
                <li><a href="home.php?page=london">London</a></li>
                <li><a href="home.php?page=paris">Paris</a></li>
                <li><a href="home.php?page=tokyo">Tokyo</a></li>
            </ul>
        </nav>
        
        <article>
            <?php 
            if (isset($_GET['page'])){
                $page = $_GET['page'];
                switch ($page){
                    case 'london':
                        include 'cities/london.php';
                        break;
                    case 'paris':
                        include 'cities/paris.php';
                        break;
                    case 'tokyo':
                        include 'cities/tokyo.php';
                        break;
                    default:
                        echo '<h1>Welcome</h1>';
                        echo '<p>Select a city from the menu to learn more about it.</p>';
                }
            } else {
                echo '<h1>Welcome</h1>';
                echo '<p>Select a city from the menu to learn more about it.</p>';
            }
            ?>
        </article>
    </section>

    <footer>
        <p>CITIES @ OTERO 2025</p>
    </footer>
</body>
</html>