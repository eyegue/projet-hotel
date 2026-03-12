<!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Document</title>
        <link rel="stylesheet" href="CSS/room.css">
        <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    </head>
    <body>
        <!-- <div id="sparkle-container"></div> -->
        <header>
            <nav class="navbar">
                <div class="navigation">
                    <ul>
                        <li><a href="acceuil.html">Home</a></li>
                        <li><a href="restaurant.php">Restaurant</a></li>
                        <li><a href="spa.php">Spa</a></li>
                     <li><a href="./contact.php" class="btn-contact">Contact</a></li> 
                        <link href="https://fonts.googleapis.com/css2?family=Playfair+Display&family=Raleway&family=Great+Vibes&display=swap" rel="stylesheet">
                    </ul>
                </div>
            </nav>
        </header>
    <section class="menu" id="menu">
        <section class="Slider1">
            <div id="image-track" data-mouse-down-at="0" data-prev-percentage="0">
                <img class="image" src="images/image (2).webp" draggable="false" />
                <img class="image" src="images/image (3).webp" draggable="false" />
                <img class="image" src="images/standar_room.webp" draggable="false" />
                <img class="image" src="images/suite_presidential.jpg" draggable="false" />
                <img class="image" src="images/suite.webp" draggable="false" />
                <img class="image" src="images/image (2).webp" draggable="false" />
            </div>
        </section>
        

        <section>
            <div class="presentation"> 
                <h1 class="H1">CHAMBRES ET RESERVATIONS<br>Bonjours et bienvenue a l'hotel <b>La Flèche d'Argent.</b></h1>
                <h2 class="H2">Vous etes ici sur les reservations de chambre.<br>Tout est fais et préparer pour vous donner la meilleur experience de votre vie</h2>
            </div>
        </section>
        <h2 class="titre_div">Type de chambres </h2>
        <div class="menu-items">
           
            <div class="menu-item">
                <img src="images/suite_presidential.jpg" alt="Plat 1">
                <div class="menu-description">
                    <h3>Suite presidential(103)</h3>
                    <p>Une suite de luxe allie élégance et confort avec un design raffiné. Elle offre une vue panoramique, des équipements haut de gamme et un service exclusif.</p>
                </div>
            </div>
            <div class="menu-item">
                <img src="images/family_room.webp" alt="Plat 2">
                <div class="menu-description">
                    <h3>Family-room(101)</h3>
                    <p>Une family-room spacieuse et confortable, idéale pour les séjours en famille. Elle dispose de plusieurs lits, d’un espace de détente et d’équipements adaptés pour tous.</p>
                </div>
            </div>
            <div class="menu-item">
                <img src="images/suite.webp" alt="Plat 3">
                <div class="menu-description">
                    <h3>Standar_room(101)</h3>
                    <p>Une standard-room offre confort et praticité avec un design épuré. Elle dispose d’un lit douillet, d’un espace fonctionnel et des équipements essentiels.</p>
                </div>
            </div>
            <div class="menu-item">
                <img src="images/image (2).webp" alt="Plat 3">
                <div class="menu-description">
                    <h3>Family-room-mini(105)</h3>
                    <p>
                        Une family-room mini offre un espace optimisé pour les petites familles. Elle comprend des lits confortables, des équipements essentiels et une atmosphère chaleureuse.</p>
                </div>
            </div>
            <div class="menu-item">
                <img src="images/image (3).webp" alt="Plat 1">
                <div class="menu-description">
                    <h3>VIP-Room(107)</h3>
                    <p>Une VIP-room allie luxe et exclusivité avec un design raffiné. Elle offre des services personnalisés, des équipements haut de gamme et un cadre prestigieux.</p>
                </div>
            </div>
            <div class="menu-item">
                <img src="images/standar_room.webp" alt="Plat 2">
                <div class="menu-description">
                    <h3>Standar_room(109)</h3>
                    <p>Une standard-room offre confort et praticité avec un design épuré. Elle dispose d’un lit douillet, d’un espace fonctionnel et des équipements essentiels.</p>
                </div>
            </div>
        </div><br><br>

        <div class="reservation-container">
            <a href="reservation_chambre.php" class="reservation-text">Réserver maintenant</a>
        </div>
        </section>
                <section class="wrapper">
                    <!-- <div class="profile-top">
                      <div class="profile-image"></div>
                    </div> -->
                    <div class="profile-bottom">
                      <div class="profile-infos">
                        <div class="main-infos">
                          <h3 class="name">Chambre Nuptial</h3>
                        </div>
                        <p class="ville"><ion-icon name="location"></ion-icon>Paris</p>
                      </div>
              
                      <div class="profile-stats">
                        <div class="stat-item">
                          <p class="stat">900$</p>
                          <p class="grey">Prix</p>
                        </div>
                        <div class="stat-item">
                          <p class="stat">103K</p>
                          <p class="grey">Likes</p>
                        </div>
                        <div class="stat-item">
                          <p class="stat">6</p>
                          <p class="grey">Photos</p>
                        </div>
                      </div>
                    </div>
                  </div>
                  <script
                    type="module"
                    src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"
                  ></script>
                  <script
                    nomodule
                    src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"
                  ></script>
                </section>
        <footer>  
            <section class="formulaire"> 
            <form action="avis.php" method="POST">
                <input type="text" id="nom" name="nom" placeholder="NAME" required />
          
                <input
                  type="email"
                  id="email"
                  name="email"
                  placeholder="EMAIL"
                  required
                />
          
                <textarea id="bio" name="bio" rows="5" placeholder="MESSAGE"></textarea>
                <button type="submit">Envoyer</button>
            </form>
            </section>
            <section class="part1_Foot">
                <div class="maps">
                    <!-- <h4>Integration d'une Carte</h4> -->
                       <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m12!1m3!1d21005.33328726268!2d2.3773042999999996!3d48.84549665!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!5e0!3m2!1sfr!2sfr!4v1728030677451!5m2!1sfr!2sfr" width="350" height="200" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div> 
                <a class="link-hotel" href="acceuil.html">
                    <img class="logo-hotel" src="images/logo.webp" alt="logo hotel">
                </a>
        <section class="regis"><h5>+33 1 49 54 87 00<br>92, Rue de Vaugirard<br>Quartier Saint-Germain — Rive Gauche</h5>
    
    
    <nav class="inscription_register">
        <a class="ins-reg" id="inscription" href="inscription.php" target="_blank">Se connecter</a><br>
        <a class="ins-reg" id="register" href="inscription.php" target="_blank">S'inscrire</a>
    
    </nav>
    
    <nav class="reseaux">
        <a class="reseau" href="images/instagram.png" target="_blank">
            <img class="logo" src="images/instagram.png" alt="instagram">
        </a>
        
        <a class="reseau" href="images/facebook.png" target="_blank">
            <img class="logo" src="images/facebook.png" alt="facebook">
        </a>
        
        <a class="reseau" href="images/twitter.png" target="_blank" >
        <img class="logo" src="images/twitter.png" alt="twitter">
        </a>
    </nav>
    </section>
    </section>
    <h6>GDS codes : Amadeus PARGVF / Sabre 600719 / Galileo-Apollo H5401 / Worldspan PARGV / DHISCO 41084<br>
    © 2024 Hotel des Grands Voyageurs. Tous droits réservés. Design : Saint-Lazare - Développement : Agence WEBCOM<br> 
          <br>          <br></h6>
        </footer>
    </body>
   <script src="JS/room.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    </html> 
    
