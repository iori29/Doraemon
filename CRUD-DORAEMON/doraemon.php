<?php include('session.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Chewy&family=Roboto:wght@700&display=swap" rel="stylesheet">
    <title>Doraemon Official Site Fan Clone</title>
    <link rel="stylesheet" href="../doraemon.css">
</head>
<body>

    <header>
        <nav class="navbar">
            <div class="logo">
                <img src="../img/doraemon-logo-banner.png" alt="Doraemon" id="logo-home" style="cursor: pointer;">
            </div>
            
            <ul class="nav-links">
                <li><a href="characters" id="nav-characters">CHARACTERS</a></li>
                <li><a href="gadgets" id="nav-gadgets">GADGETS</a></li>
                <li><a href="shows" id="nav-shows">SHOWS</a></li>
                <li><a href="movies" id="nav-movies">MOVIES</a></li>
                <li><a href="about" id="nav-about">ABOUT</a></li>
                <li>
                    <a href="logout.php" id="nav-logout" style="
                        background: #ffde00;
                        color: #007dc4 !important;
                        padding: 6px 16px;
                        border-radius: 20px;
                        font-family: 'Chewy', cursive;
                        transition: 0.3s;
                    " onmouseover="this.style.background='white'" onmouseout="this.style.background='#ffde00'">
                        👤 <?php echo htmlspecialchars($_SESSION['username']); ?> &nbsp;|&nbsp; LOGOUT
                    </a>
                </li>
            </ul>
        </nav>
    </header>

    <div id="character-details-page" style="display: none; padding-top: 200px; padding-bottom: 150px; background-image: url(../img/characters-page-bg.png); background-size: cover;">
        <div class="bio-container">

            <div class="section-header" style="text-align: center; margin-bottom: 80px;">
                <h2 style="color: #007dc4; font-family: 'Chewy', cursive; font-size: 2.5rem; letter-spacing: 1px; text-transform: uppercase;">
                    DORAEMON CHARACTERS
                </h2>    
                <p style="text-align: center; color: #454545 ; margin-bottom: 50px;">
                    Do you know Doraemon? Or do you know Doraemon friends and characters?<br>
                    Here we go; let's learn everything about them...
                </p>
            </div>

            <div class="char-row">
                <div class="polaroid-stack">
                <div class="polaroid"><img src="../img/doraemon.jpg"></div>
            </div>
            <div class="char-text">
                <h2>DORAEMON</h2>
                <p>Doraemon is a kind, futuristic, cat-like robot from the 22nd century, known for his big head, blue color (originally yellow), missing ears (eaten by a mouse), red nose, and a magical 4D pocket on his belly filled with futuristic gadgets like the Take-Copter and Anywhere Door, which he uses to help his clumsy friend Nobita while loving Dorayaki sweets and fearing mice due to his past. He's a beloved, iconic character, often acting as a best friend and life coach, though sometimes getting frustrated with Nobita's laziness. </p>
            </div>
            </div>

            <div class="char-row reverse">
                <div class="polaroid-stack">
                    <div class="polaroid"><img src="../img/nobita.jpg"></div>
                </div>
            <div class="char-text">
                <h2>NOBITA</h2>
                <p>Nobita Nobi is a lazy, clumsy, and academically poor boy known for his round glasses, yellow shirt and blue shorts, frequent naps, and reliance on Doraemon's gadgets, yet he possesses a kind heart, bravery to protect friends like Shizuka, and a talent for finding creative, albeit often disastrous, uses for Doraemon's tools. He struggles with bullies Gian and Suneo, desires Shizuka, and often faces negative consequences from his misuse of gadgets, but shows flashes of responsibility and deep care for others. </p>
            </div>
            </div>

            <div class="char-row">
                <div class="polaroid-stack">
                    <div class="polaroid"><img src="../img/gian.jpg"></div>
                </div>
                <div class="char-text">
                <h2>GIAN</h2>
                <p>Gian is characterized as a strong, hot-tempered neighborhood bully, physically imposing, and known for "borrowing" his friends' belongings, especially {Suneo's} and {Nobita's}. He's fiercely protective of his sister, surprisingly loyal, but deeply arrogant about his terrible singing and cooking, often forcing concerts or meals on others despite the awful results, though he has a good heart underneath his rough exterior. </p>
                </div>
            </div>

            <div class="char-row reverse">
                <div class="polaroid-stack">
                    <div class="polaroid"><img src="../img/shizuka.jpg"></div>
                </div>
                <div class="char-text">
                    <h2>SHIZUKA</h2>
                    <p>Shizuka is characterized by her immense kindness, empathy, intelligence, and a love for bathing, serving as the calm, moral compass for her chaotic friends, especially Nobita. She's hardworking, determined to improve, and has a nurturing spirit, often dreaming of careers like nursing, while her patience balances the group's antics, though she can become stern when necessary. </p>
                </div>
            </div>

            <div class="char-row">
                <div class="polaroid-stack">
                    <div class="polaroid"><img src="../img/suneo.jpg"></div>
                </div>
                <div class="char-text">
                    <h2>SUNEO</h2>
                    <p>Suneo Honekawa is a spoiled, rich, and arrogant kid known for his fox-like face, bird-shaped hair, and love for showing off material possessions like new toys and gadgets to make Nobita jealous, often teaming up with Gian to bully Nobita but also proving to be a talented artist/designer and knowledgeable in science, though he's self-conscious about his height and can be a bit of a coward in adventures, preferring comfort over trouble. </p>
                </div>
            </div> 
        
            <div class="char-row reverse">
                <div class="polaroid-stack">
                    <div class="polaroid"><img src="../img/suneo.jpg"></div>
                </div>
                <div class="char-text">
                    <h2>DORAMI</h2>
                    <p>Dorami is Doraemon's younger sister, a responsible, kind, and intelligent robot cat from the 22nd century. She is generally more advanced and capable than her brother, often serving as a sensible and reliable counterpart to his more panicked nature. </p>
                </div>
            </div>
        </div>
    </div>


    <div id="gadgets-page" style="display: none; padding-top: 200px; padding-bottom: 150px; background-image: url(../img/characters-page-bg.png); background-size: cover; min-height: 100vh;">
        <div class="bio-container">
            <div class="section-header" style="text-align: center; max-width: 800px; margin: 0 auto;">
                <h2 style="color: #007dc4; font-size: 2.5rem; font-family: 'Chewy', cursive;">DORAEMON GADGETS</h2>
                <p style="color: #454545; margin-bottom: 50px; font-size: 0.95rem; text-align: center;">
                    Blue Robot Cat From The Future Doraemon and Doraemon's magical gadgets.<br>
                    You can do everything with Doraemon Gadgets. Here is the list of Doraemon gadgets.
                </p>
            </div>

            <div class="gadget-grid" style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 40px; padding-bottom: 80px;">
            
            <div class="gadget-card" style="text-align: center;">
                <div class="gadget-frame frame-1">
                    <img src="../img/Anywhere Door.webp" alt="Anywhere Door">
                </div>
                <h3 style="color: #007dc4; font-family: 'Chewy', cursive; margin: 15px 0 10px 0; font-size: 1.2rem;">ANYWHERE DOOR</h3>
                <p style="font-size: 0.85rem; font-family: 'Roboto', sans-serif; color: #454545; line-height: 1.4; padding: 0 10px;">The Anywhere Door typically resembles a standard, pink, hinged door frame. To use it, a user simply states or thinks of their desired destination, opens the door, and steps through a resulting warp hole.</p><br>
                <p style="font-size: 0.85rem; font-family: 'Roboto', sans-serif; color: #454545; line-height: 1.4; padding: 0 10px;">The Anywhere Door is a staple in the Doraemon series, primarily used for convenience, but also for plot-driving adventures</p>
            </div>

            <div class="gadget-card" style="text-align: center;">
                <div class="gadget-frame frame-2">
                    <img src="../img/take-copter.webp" alt="Take-Copter">
                </div>
                <h3 style="color: #007dc4; font-family: 'Chewy', cursive; margin: 15px 0 10px 0; font-size: 1.2rem;">TAKE-COPTER</h3>
                <p style="font-size: 0.85rem; font-family: 'Roboto', sans-serif; color: #454545; line-height: 1.4; padding: 0 10px;">The Take-copter is a small, yellow device that consists of horizontally spinning rotors connected by a thin shaft to a small, wide base with a suction cup. Users attach it to their heads (like a propeller beanie) to fly.</p><br>
                <p style="font-size: 0.85rem; font-family: 'Roboto', sans-serif; color: #454545; line-height: 1.4; padding: 0 10px;">The Take-Copter is a ubiquitous gadget, appearing in almost every episode and movie for general transport. Its use often drives the plot or action sequences</p>
            </div>

            <div class="gadget-card" style="text-align: center;">
                <div class="gadget-frame frame-3">
                    <img src="../img/time-machine.jpg" alt="Time Machine">
                </div>
                <h3 style="color: #007dc4; font-family: 'Chewy', cursive; margin: 15px 0 10px 0; font-size: 1.2rem;">TIME MACHINE</h3>
                <p style="font-size: 0.85rem; font-family: 'Roboto', sans-serif; color: #454545; line-height: 1.4; padding: 0 10px;">The Time Machine is a primary gadget in the Doraemon series, allowing travel through space and time via a space-time tunnel. It is essential to the premise, as it's the very device Doraemon uses to travel from the 22nd century to the present to help Nobita.</p><br>
                <p style="font-size: 0.85rem; font-family: 'Roboto', sans-serif; color: #454545; line-height: 1.4; padding: 0 10px;">The Time Machine is fundamental to the entire premise of the series, as Doraemon uses it to travel from the 22nd century to the present to help Nobita.</p>
            </div>

            <div class="gadget-card" style="text-align: center;">
                <div class="gadget-frame frame-3">
                    <img src="../img/4d-pocket.webp" alt="Four-Dimensional Pocket">
                </div>
                <h3 style="color: #007dc4; font-family: 'Chewy', cursive; margin: 15px 0 10px 0; font-size: 1.2rem;">FOUR-DIMENSIONAL POCKET</h3>
                <p style="font-size: 0.85rem; font-family: 'Roboto', sans-serif; color: #454545; line-height: 1.4; padding: 0 10px;">The Four-Dimensional Pocket is Doraemon's signature gadget, a portal to an alternate dimension where he stores countless futuristic tools. It allows the user to access items of any size or mass with little concern for space occupation, and stored objects are generally preserved indefinitely.</p><br>
                <p style="font-size: 0.85rem; font-family: 'Roboto', sans-serif; color: #454545; line-height: 1.4; padding: 0 10px;">The primary use of the pocket in nearly every episode is for Doraemon to retrieve "secret tools" (himitsu dōgu) to help Nobita Nobi with his problems.</p>
            </div>

            <div class="gadget-card" style="text-align: center;">
                <div class="gadget-frame frame-3">
                    <img src="../img/memory-bread.png" alt="Memory Bread">
                </div>
                <h3 style="color: #007dc4; font-family: 'Chewy', cursive; margin: 15px 0 10px 0; font-size: 1.2rem;">MEMORY BREAD</h3>
                <p style="font-size: 0.85rem; font-family: 'Roboto', sans-serif; color: #454545; line-height: 1.4; padding: 0 10px;">The Memory Bread (known as Anki Pan in the original Japanese) is one of Doraemon's most famous and sought-after futuristic gadgets. It allows a user to instantly memorize information by copying it onto a slice of the bread and eating it.</p><br>
                <p style="font-size: 0.85rem; font-family: 'Roboto', sans-serif; color: #454545; line-height: 1.4; padding: 0 10px;">The Memory Bread typically appears in episodes where Nobita Nobi needs to cram for an exam at the last minute, leading to various comedic scenarios and moral lessons about responsibility and hard work.</p>
            </div>

            <div class="gadget-card" style="text-align: center;">
                <div class="gadget-frame frame-3">
                    <img src="../img/light.png" alt="Small Light & Big Light">
                </div>
                <h3 style="color: #007dc4; font-family: 'Chewy', cursive; margin: 15px 0 10px 0; font-size: 1.2rem;">SMALL LIGHT & BIG LIGHT</h3>
                <p style="font-size: 0.85rem; font-family: 'Roboto', sans-serif; color: #454545; line-height: 1.4; padding: 0 10px;">The Small Light and Big Light are a pair of recurring Doraemon gadgets, functioning as a shrink ray and growth ray respectively. They temporarily alter the mass and physical size of targets hit by their light beams.</p><br>
            </div>

            <div class="gadget-card" style="text-align: center;">
                <div class="gadget-frame frame-3">
                    <img src="../img/time-cloth.png" alt="Time Cloth">
                </div>
                <h3 style="color: #007dc4; font-family: 'Chewy', cursive; margin: 15px 0 10px 0; font-size: 1.2rem;">TIME CLOTH</h3>
                <p style="font-size: 0.85rem; font-family: 'Roboto', sans-serif; color: #454545; line-height: 1.4; padding: 0 10px;">The Time Cloth (or Time Furoshiki) is one of Doraemon's signature gadgets, capable of manipulating time on anything it covers to either restore it to a previous state or age it into the future.</p><br>
                <p style="font-size: 0.85rem; font-family: 'Roboto', sans-serif; color: #454545; line-height: 1.4; padding: 0 10px;">The Time Cloth is a frequently used gadget, often involved in plots where Nobita or his friends misuse its power for personal gain, leading to comedic chaos.</p>
            </div>

            <div class="gadget-card" style="text-align: center;">
                <div class="gadget-frame frame-3">
                    <img src="../img/dictator-switch.png" alt="Dictator Switch">
                </div>
                <h3 style="color: #007dc4; font-family: 'Chewy', cursive; margin: 15px 0 10px 0; font-size: 1.2rem;">DICTATOR SWITCH</h3>
                <p style="font-size: 0.85rem; font-family: 'Roboto', sans-serif; color: #454545; line-height: 1.4; padding: 0 10px;">The Dictator Switch is one of Doraemon's most infamous and powerful gadgets, a simple-looking black and red switch that can permanently erase anything from existence with a single press.</p><br>
                <p style="font-size: 0.85rem; font-family: 'Roboto', sans-serif; color: #454545; line-height: 1.4; padding: 0 10px;">The gadget is featured in a well-known, dark episode titled "The Dictator Switch" (also translated as "Nobita is a Dictator?!"), which has been remade across different anime series.</p>
            </div>

            </div>
        </div>
    </div>


    <div id="shows-page" style="display: none; padding-top: 200px; padding-bottom: 150px; background-image: url(../img/characters-page-bg.png);">
        <div class="bio-container">
            <div class="section-header" style="text-align: center;">
                <h2 style="color: #007dc4; font-family: 'Chewy', cursive; font-size: 2.5rem; font-weight: 900;">DORAEMON SHOWS</h2>
                <p style="color: #454545; margin-bottom: 50px;">
                    Explore the various television series and special broadcasts <br>
                    featuring everyone's favorite robotic cat from the future!
                </p>
            </div>
            
            <div class="shows-grid" style="display: flex; justify-content: center; gap: 40px; flex-wrap: wrap; padding-bottom: 50px;">
                <div class="show-item" style="text-align: center; width: 320px;">
                    <div class="show-frame" style="border: 2px solid #ddd; border-radius: 15px; overflow: hidden; margin-bottom: 15px; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
                        <img src="../img/doraemon-show1.jpg" alt="Doraemon 1973" style="width: 100%; height: auto; display: block;">
                    </div>
                    <h3 style="color: #007dc4; margin-bottom: 10px;">DORAEMON (1973 anime series)</h3>
                    <p style="font-size: 0.9rem; color: #454545;">This was the first anime adaptation of the manga by Fujiko F. Fujio.</p><br>
                    <p style="font-size: 0.9rem; color: #454545;">Original Run: April 1, 1973 – September 30, 1973</p><br>
                    <p style="font-size: 0.9rem; color: #454545;">Network: Nippon Television (NTV)</p><br>
                    <p style="font-size: 0.9rem; color: #454545;">Episode Count: 26 episodes (produced as 52 segments)</p><br>
                    <p style="font-size: 0.9rem; color: #454545;">Status: The series was cancelled abruptly and later removed from syndication to preserve the reputation of the subsequent 1979 series. Episodes are largely considered lost media.</p><br>
                    <p style="font-size: 0.9rem; color: #454545;">Episode Guide: Due to the series' limited run and subsequent suppression, a widely available, detailed episode guide with plot summaries is not common. A list of episode titles and airdates can be found on resources like the Doraemon Wiki. </p>
                </div>

                <div class="show-item" style="text-align: center; width: 320px;">
                    <div class="show-frame" style="border: 2px solid #ddd; border-radius: 15px; overflow: hidden; margin-bottom: 15px; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
                        <img src="../img/doraemon-show2.jpg" alt="Doraemon 1979" style="width: 100%; height: auto; display: block;">
                    </div>
                    <h3 style="color: #007dc4; margin-bottom: 10px;">DORAEMON (1979 anime series)</h3>
                    <p style="font-size: 0.9rem; color: #454545;">This is the most famous and longest-running adaptation, often referred to as the Ōyama Edition after the voice actress who played Doraemon.</p><br>
                    <p style="font-size: 0.9rem; color: #454545;">Original Run: April 2, 1979 – March 25, 2005</p><br>
                    <p style="font-size: 0.9rem; color: #454545;">Network: TV Asahi</p><br>
                    <p style="font-size: 0.9rem; color: #454545;">Episode Count: Over 1,787 individual episodes and 30 specials were produced during its 26-year run. Many episodes contained multiple short segments.</p><br>
                    <p style="font-size: 0.9rem; color: #454545;">Episode Guide: The vast number of episodes makes a full guide very extensive. The episodes covered thousands of stories from the original manga. You can find detailed episode lists for specific years on resources like the IMDb episode list for the 1979 series or the Doraemon Wiki episode list. </p>
                </div>

                <div class="show-item" style="text-align: center; width: 320px;">
                    <div class="show-frame" style="border: 2px solid #ddd; border-radius: 15px; overflow: hidden; margin-bottom: 15px; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
                        <img src="../img/doraemon-show3.jpg" alt="Doraemon 2005" style="width: 100%; height: auto; display: block;">
                    </div>
                    <h3 style="color: #007dc4; margin-bottom: 10px;">DORAEMON (2005 anime series)</h3>
                    <p style="font-size: 0.9rem; color: #454545;">This current series is known as the Mizuta Edition and features a different animation style and voice cast.</p><br>
                    <p style="font-size: 0.9rem; color: #454545;">Original Run: April 15, 2005 – present</p><br>
                    <p style="font-size: 0.9rem; color: #454545;">Network: TV Asahi</p><br>
                    <p style="font-size: 0.9rem; color: #454545;">Episode Count: The series has aired over 892 episodes (comprising over 1,707 segments) as of late 2025, and is still in production.</p><br>
                    <p style="font-size: 0.9rem; color: #454545;">Episode Guide: Like the 1979 series, this adaptation has an extensive and ongoing episode list. You can view segment lists and airdates via the Doraemon Wiki 2005 episode list.</p>
                </div>
            </div>    
        </div>
    </div>


    <div id="movies-page" style="display: none; padding-top: 150px; padding-bottom: 150px; background-image: url(../img/characters-page-bg.png); background-size: cover; ">
        <div class="movie-slider-container">

            <div class="section-header" style="text-align: center; margin-bottom: 60px;">
                <h2 style="color: #007dc4; font-family: 'Chewy', cursive; font-size: 2.5rem; letter-spacing: 1px; text-transform: uppercase;">
                DORAEMON MOVIES
                </h2>
                <p style="color: #454545; font-size: 1rem; margin-top: 15px; line-height: 1.6;">
                    Doraemon and his friends often go on epic adventures in feature films.<br>
                    Explore the magical world of Doraemon through these popular movies.
                </p>
            </div>

            <div class="featured-movie-box" id="featured-movie">
                <div class="featured-content">
                    <span class="movie-tag">FEATURED MOVIE</span>
                    <h2 id="main-movie-title">Doraemon: Nobita's Dinosaur</h2>
                    <p id="main-movie-desc">When Suneo does not show Nobita the fossil of a dinosaur claw, he takes up a challenge to find a dinosaur. He digs up a hillside and finds an egg, which later hatches and becomes a dinosaur.</p>
                    <div class="movie-actions">
                        <a href="https://www.imdb.com/video/vi1436728857/" target="_blank" class="play-btn" style="text-decoration: none; display: inline-flex; align-items: center;">
                            ▶ WATCH TRAILER
                        </a>
                    </div>
                </div>
                <div class="featured-image-holder">
                    <img src="../img/movieone-landscape.png" id="main-movie-img" alt="Featured">
                </div>
            </div>

            <div class="movie-poster-tray">
                <div class="poster-card active" onclick="updateMovie('Doraemon: Nobita\s Dinosaur', 'When Suneo does not show Nobita the fossil of a dinosaur claw, he takes up a challenge to find a dinosaur. He digs up a hillside and finds an egg, which later hatches and becomes a dinosaur.', 'movieone-landscape.png', 'https\://www.imdb.com/video/vi1436728857/',this)">
                    <img src="../img/movie-portrait.png" alt="Doraemon">
                </div>
                <div class="poster-card" onclick="updateMovie('Stand By Me Doraemon', 'A robotic cat named Doraemon from the 22nd century helps Nobita Nobi, a boy in the present, tackle life\s various troubles.', 'movietwo-landscape.webp', 'https\://www.imdb.com/video/vi3258827545/', this)">
                    <img src="../img/movie-portrait2.jpg" alt="Stand By Me Doraemon">
                </div>
                <div class="poster-card" onclick="updateMovie('Doraemon: Nobitas\s Treasure Island', 'Upon hearing about the story of Treasure Island, Nobita and his friends embark on an adventure to search for treasures, leading them to face pirates and a new island that emerges in the Pacific.', 'moviethree-landscape.webp', 'https\://www.imdb.com/video/vi1436728857/', this)">
                    <img src="../img/movie-portrait3.jpg" alt="Doraemon: Nobita's Treasure Island">
                </div>
            </div>
        </div>
    </div>

<div id="about-page" style="display: none; padding-top: 200px; padding-bottom: 200px; background-image: url(../img/characters-page-bg.png); background-size: cover;">
    <div class="about-container" style="max-width: 900px; margin: 0 auto;">
        
        <h2 style="color: #007dc4; text-align: center; margin-bottom: 60px; font-family: 'Chewy', cursive; font-size: 2.5rem; letter-spacing: 1px; text-transform: uppercase;">
            ABOUT DORAEMON
        </h2>
        <div style="background: #007dc4; border: 3px solid #005a91; border-radius: 20px 20px 0 0; padding: 10px 20px; display: flex; align-items: center; position: relative; margin-bottom: -3px; z-index: 2;">
            <img src="peek.png" style="height: 50px; margin-right: 15px;">
            <img src="peek.png" style="height: 50px; margin-left: auto;">
        </div>

        <div style="background: white; border: 3px solid #005a91; border-radius: 0 0 20px 20px; padding: 25px; box-shadow: 0 8px 0 rgba(0,0,0,0.1);">
            
            <div style="display: flex; gap: 20px; margin-bottom: 30px;">
                <div style="flex: 2; border: 2px solid #90caf9; border-radius: 12px; overflow: hidden;">
                    <div style="background: #007dc4; color: white; padding: 5px 15px; font-weight: bold; font-size: 0.9rem;">
                        🟡 The Creator
                    </div>
                        <div style="display: flex; padding: 15px; align-items: center; gap: 15px;">
                        <img src="../img/hiroshi.webp" style="width: 100px; height: 100px; border-radius: 50%; border: 2px solid #007dc4;">
                        <div>
                            <h3 style="color: #007dc4; margin: 0; font-family: 'Chewy', cursive;">Fujiko F. Fujio <span style="font-weight: normal; color: #454545; font-size: 0.8rem;">(Hiroshi Fujimoto)</span></h3>
                            <p style="margin: 5px 0; font-size: 0.9rem; color: #454545;">The creator of Doraemon.<br>1933 - 1996</p>
                        </div>
                    </div>
                </div>

                <div style="flex: 1; border: 2px solid #90caf9; border-radius: 12px; overflow: hidden;">
                    <div style="background: #007dc4; color: white; padding: 5px 15px; font-weight: bold; font-size: 0.9rem;">
                        🟡 The Studios
                    </div>
                    <div style="padding: 15px;">
                        <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 10px;">
                            <img src="../img/a-logo.svg" style="width: 20px;">
                            <strong>Shin-Ei Animation</strong>
                        </div>
                        <p style="font-size: 0.8rem; color: #454545; margin: 0 0 15px 30px;">Main animation studio.</p>
                        <div style="display: flex; align-items: center; gap: 10px;">
                        <img src="../img/asahi.png" style="width: 20px;">
                        <strong>TV Asahi</strong>
                        </div>
                        <p style="font-size: 0.8rem; color: #454545; margin: 5px 0 0 30px;">Broadcast partner.</p>
                    </div>
                </div>
            </div>

            <div style="border: 2px solid #90caf9; border-radius: 12px; overflow: hidden; margin-bottom: 30px;">
                <div style="background: #007dc4; color: white; padding: 5px 15px; font-weight: bold; font-size: 0.9rem; width: fit-content; border-radius: 0 0 12px 0;">
                    🟡 Franchise History
                </div>
                <div style="display: flex; justify-content: space-around; padding: 25px 10px; align-items: center; text-align: center;">
                    <div>
                        <div style="font-weight: bold; color: #007dc4; font-family: 'Chewy', cursive;">1970</div>
                        <div style="font-size: 0.75rem; color: #454545;">Manga Debut</div>
                        <img src="../img/manga-debut.octet-stream" style="width: 100px; margin-top: 5px;">
                    </div>
                    <div style="color: #90caf9; font-size: 1.5rem;">➔</div>
                    <div>
                        <div style="font-weight: bold; color: #007dc4; font-family: 'Chewy', cursive;">1979</div>
                        <div style="font-size: 0.75rem; color: #454545;">First Anime Series</div>
                        <img src="../img/1979.webp" style="width: 100px; margin-top: 5px;">
                    </div>
                    <div style="color: #90caf9; font-size: 1.5rem;">➔</div>
                    <div>
                        <div style="font-weight: bold; color: #007dc4; font-family: 'Chewy', cursive;">2005</div>
                        <div style="font-size: 0.75rem; color: #454545;">New Anime Series</div>
                        <img src="../img/2005.jpg" style="width: 100px; margin-top: 5px;">
                    </div>
                    <div style="color: #90caf9; font-size: 1.5rem;">➔</div>
                    <div>
                        <div style="font-weight: bold; color: #007dc4; font-family: 'Chewy', cursive;">2002</div>
                        <div style="font-size: 0.75rem; color: #454545;">Movies & Global Success</div>
                        <img src="../img/2002.jpg" style="width: 100px; margin-top: 5px;">
                    </div>
                </div>
            </div>

            <div style="border: 2px solid #90caf9; border-radius: 12px; overflow: hidden;">
                <div style="background: #007dc4; color: white; padding: 5px 15px; font-weight: bold; font-size: 0.9rem;">
                    🟡 Cultural Impact
                </div>
                <div style="padding: 20px; display: flex; gap: 20px;">
                    <div style="flex: 1;">
                        <p style="color: #007dc4; font-weight: bold; margin-bottom: 5px; font-family: 'Chewy', cursive;">Doraemon is loved by millions.</p>
                        <p style="font-size: 0.85rem; line-height: 1.6; color: #454545; margin: 0;">A symbol of Japanese pop culture, inspiring shows, books, and educational programs worldwide.</p>
                    </div>
                    <div style="display: flex; gap: 8px; flex: 1.2;">
                        <img src="../img/love1.jpeg" style="width: 33%; height: 80px; object-fit: cover; border-radius: 8px; border: 1px solid #ddd;">
                        <img src="../img/love2.jpg" style="width: 33%; height: 80px; object-fit: cover; border-radius: 8px; border: 1px solid #ddd;">
                        <img src="../img/love3.jpg" style="width: 33%; height: 80px; object-fit: cover; border-radius: 8px; border: 1px solid #ddd;">
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

    


<main class="hero-section">
    <div class="scene-container">
        <img src="../img/doraemon-flying.png" alt="Doraemon" class="floating-character">
    </div>
</main>
    
    <script>
        
        const homeHero = document.querySelector('.hero-section');
        const characterPage = document.getElementById('character-details-page');
        const gadgetsPage = document.getElementById('gadgets-page');
        const showsPage = document.getElementById('shows-page');
        const moviesPage = document.getElementById('movies-page');
        const aboutPage = document.getElementById('about-page');

        
        const navChar = document.getElementById('nav-characters');
        const navGadget = document.getElementById('nav-gadgets');
        const navShows = document.getElementById('nav-shows');
        const navMovies = document.getElementById('nav-movies');
        const navAbout = document.getElementById('nav-about');
        const logoHome = document.getElementById('logo-home');

        function hideAll() {
            homeHero.style.display = 'none';
            characterPage.style.display = 'none';
            gadgetsPage.style.display = 'none';
            showsPage.style.display = 'none';
            moviesPage.style.display = 'none';
            aboutPage.style.display = 'none';
        }

        function showHome(e) {
            if(e) e.preventDefault();
            hideAll();
            homeHero.style.display = 'block';
            homeGrid.style.display = 'block';
            document.querySelector('header').style.background = 'transparent';
            window.scrollTo(0, 0);
        }

        function showCharacters(e) {
            if(e) e.preventDefault();
            hideAll();
            characterPage.style.display = 'block';
            window.scrollTo(0, 0);
        }

        function showGadgets(e) {
            if(e) e.preventDefault();
            hideAll();
            gadgetsPage.style.display = 'block';
            document.querySelector('header').style.background = '#007dc4';
            window.scrollTo(0, 0);
        }

        function showShows(e) { 
            if(e) e.preventDefault();
            hideAll();
            showsPage.style.display = 'block';
            window.scrollTo(0, 0);
        }

        function showMovies(e) {
            if(e) e.preventDefault();
            hideAll();
            moviesPage.style.display = 'block';
            window.scrollTo(0, 0);
        }

        function updateMovie(title, desc, imgPath, element) {
            document.getElementById('main-movie-title').innerText = title;
            document.getElementById('main-movie-desc').innerText = desc;
            document.getElementById('main-movie-img').src = imgPath;

            document.querySelectorAll('.poster-card').forEach(card => {
                card.classList.remove('active');
            });
            element.classList.add('active');
        }

        function showAbout(e) {
            if(e) e.preventDefault();
            hideAll();
            aboutPage.style.display = 'block';
            window.scrollTo(0, 0);
        }

        window.onscroll = function() {
        var navbar = document.querySelector('.navbar');
        
        if (window.scrollY > 50) {
            navbar.classList.add('scrolled'); 
        } else {
            navbar.classList.remove('scrolled'); 
        }
        };

        navChar.addEventListener('click', showCharacters);
        navGadget.addEventListener('click', showGadgets);
        navShows.addEventListener('click', showShows);
        navMovies.addEventListener('click', showMovies);
        navAbout.addEventListener('click', showAbout);
        logoHome.addEventListener('click', showHome);

    </script>

<footer class="main-footer">
    <div class="footer-content">
        <div class="footer-about">
            <h3>ABOUT THIS WEBSITE</h3>
            <p>The Doraemon Fan Site is a comprehensive digital archive dedicated to celebrating the legacy of the robotic cat. This website showcases the evolution of Doraemon across multiple media formats, from his debut to modern interpretations.</p>
            <p>Created as a tribute to one of the most iconic characters in pop culture history, this collection serves as a resource for fans and researchers alike.</p>
        </div>

        <div class="footer-feedback">
            <div class="feedback-box">
                <h4>HELP US IMPROVE</h4>
                <p>Share your suggestions</p>
                <form>
                    <input type="text" placeholder="Your Name" required>
                    <input type="email" placeholder="Your Email" required>
                    <textarea placeholder="Your suggestions..." rows="4" required></textarea>
                    <button type="submit" class="feedback-btn">SEND FEEDBACK</button>
                </form>
            </div>
        </div>
    </div>

    <div class="footer-bottom">
        <p>&copy; 2026 Doraemon Website | CS/IT ELEC1/ES101 Final Project</p>
        <p>Doraemon and all related characters are property of Fujiko F. Fujio</p>
    </div>
</footer>

</body>

</html>