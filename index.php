  <!DOCTYPE html>
  <html lang="en">
    <head>
      <meta charset="UTF-8" />
      <meta name="viewport" content="width=device-width, initial-scale=1" />
      <link rel="icon" href="asset/img/logo.png" type="image/x-icon" style="width: 1000px; height: auto;">

      <!-- bt -->
      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous" />
      <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap" rel="stylesheet" />
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
      <link rel="stylesheet" href="asset/css/style.css" />
      <link rel="stylesheet" href="asset/css/swiper-bundle.min.css" />
      <title>Si Exhibition</title>
      <style>
        .dropdown-menu {
            width: 100%;
            text-align: center;
        }
    </style>
    </head>
    <body>
      <!-- Floating WhatsApp Button -->
      <a href="https://wa.me/+6281312633302" class="floating-whatsapp" target="_blank">
        <i class="fab fa-whatsapp"></i>
      </a>

      <!-- Popup -->
      <div class="popup" id="popup">
        <div class="popup-content">
          <div class="chat-bubble">
            <p>Butuh bantuan?</p>
            
          </div>
        </div>
      </div>

      <!-- nav -->
      <nav>
        <div class="container-fluid">
            <div class="navbar">
                <a href="#" class="logo"><img src="asset/img/logo.png" class="img-fluid" alt="logo" style=" height: auto; transition: all 0.3s ease;"></a>
                <button class="nav-btn"></button>
                <ul class="main-menu">
                    <li><a href="#" onclick="smoothScroll('#home')">Home</a></li>
                    <li><a href="#" onclick="smoothScroll('#event')">Event</a></li>
                    <li><a href="merchandise/index.php">Merchandise</a></li>
                    <div class="dropdown">
                        <button class="btn btn-register dropdown-toggle" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                            Register
                        </button>
                        <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                            <li class="dropdown-item-btn"><a class="dropdown-item" href="#" onclick="window.open('https://exhibition.sekolahimpian.com/', '_blank')">Wali Santri</a></li>
                            <li class="dropdown-item-btn"><a class="dropdown-item" href="#" onclick="window.open('https://docs.google.com/forms/d/e/1FAIpQLSe3HgkPY562ZRbXMdkcxABAHe7a-bbSEq92G5H3eQcHE8qGHA/viewform', '_blank')">Umum</a></li>
                        </ul>
                    </div>
                </ul>
            </div>
        </div>
    </nav>
    <script>
        function smoothScroll(element) {
            document.querySelector(element).scrollIntoView({ behavior: 'smooth' });
        }
    </script>
      <!-- hero -->
      <section class="hero position-relative">
        <img src="asset/img/planet.png" alt="left background" class="position-absolute  planet" style=" z-index: -1; height: 80%;">
        <img src="asset/img/pulau.png" alt="right background" class="position-absolute  pulau" style=" z-index: -1; height: 100%;">
        <div class="container">
          <div class="row">
            <div class="col text-center">
              <img src="asset/img/hero2.png" alt="hero image" class="img-fluid " style="width: 100%;">
              <p class="mt-4  text-slogan">"A tribute for Palestine"</p>
              <button class="btn-dark mt-4 btn-scroll" onclick="window.location.href='#about'">scroll down <i class="fa-solid fa-arrow-down" style="color: #601FEB;"></i></button>
            </div>
          </div>
        </div>
      </section>
      <hr class="hr-event">
      <!-- about -->
      <section class="about" id="about">
        <div class="container-fluid con-about">
          <div class="row">
            <div class="col text-center">
              <img src="asset/img/about.png" alt="about image" class="img-fluid" style="width: 100%;">
            </div>
          </div>
          <div class="row row-text-about">
            <div class="col">
              <p class="text-about">SI Exhibition adalah pameran dan pagelaran santri Sekolah Impian yang diselenggarakan sebagai puncak dari acara ITMI Fest, yang berfokus pada pengembangan ide, inovasi, dan monetisasi di berbagai bidang keilmuan IT.</p>
            </div>
          </div>
          <div class="row mt-4">
            <div class="col">
              <p class="text-about">Tahun ini SI Exhibition kembali hadir dengan tema "An Atribute For Palestine" sebagai bentuk kepedulian dan komitmen santri Sekolah Impian terhadap kemerdekaan Palestina.</p>
            </div>
          </div>
        </div>
      </section>
      <!-- event -->
      <section class="event" id="event">
        <div class="container-fluid">
          <div class="row">
            <div class="col">
              <div class="d-flex justify-content-between align-items-center">
                <h2 class="small-text">Our <span style="color: #b8e801;"">Events</span></h2>
                <p class="text-about">Inilah acara-acara menarik dari <br> SI Exhibition 2024!</p>
              </div>
              <hr class="hr-event">
              <div class="slide-container swiper">
                <div class="slide-content">
                    <div class="card-wrapper swiper-wrapper">
                        <div class="card swiper-slide">
                            <div class="circle-arrow" >
                                <i class="card-arrow fas fa-arrow-right"></i>
                            </div>
                            <div class="card-content-name">
                                <h2 class="name">SI</h2>
                                <h2 class="name">Expo</h2>
                            </div>
                            <hr class="hr-card">
                            <div class="card-content-des">
                                <p class="description">Dengan tema "A Tribute for Palestine", SI EXPO adalah pameran karya-karya santri yang menyuarakan perjuangan rakyat Palestina menghadapi gempuran perang yang tidak berujung. Selain itu di pameran ini juga menampilkan karya-karya santri selama satu semester ini, baik itu di bidang iot, desain produk, dan programming.</p>
                            </div>
                            <div class="img-card" style="padding: 10px; margin-top: auto;">
                              <img src="asset/img/expo.JPG" alt="expo" style="border-radius: 15px; width: 100%;">
                            </div>
                        </div>

                        <div class="card swiper-slide">
                            <div class="circle-arrow" >
                                <i class="card-arrow fas fa-arrow-right"></i>
                            </div>
                            <div class="card-content-name">
                                <h2 class="name">Quran</h2>
                                <h2 class="name">Camp</h2>
                            </div>
                            <hr class="hr-card">
                            <div class="card-content-des">
                                <p class="description">Rasakan sensasi 'mondok dan menjadi santri' dengan menginap di lingkungan pesantren QBS dan FQ selama dua hari satu malam. Parent bisa merasakan kegiatan sehari-hari santri Sekolah Impian, mulai dari tahajud pagi hingga kelas pembekalan tahsin Al-Quran.</p>
                            </div>
                            <div class="img-card" style="padding: 10px; margin-top: auto;">
                              <img src="asset/img/parentcamp.JPG" alt="quran camp" style="border-radius: 15px; width: 100%;">
                            </div>
                        </div>

                        <div class="card swiper-slide">
                            <div class="circle-arrow" >
                                <i class="card-arrow fas fa-arrow-right"></i>
                            </div>
                            <div class="card-content-name">
                                <h2 class="name">Live</h2>
                                <h2 class="name">Podcast</h2>
                            </div>
                            <hr class="hr-card">
                            <div class="card-content-des">
                                <p class="description">Menyajikan sebuah sesi diskusi dengan pembicara inspiratif, untuk melihat lebih dalam akar permasalahan dari konflik yang menimpa saudara seiman kita di Palestina saat ini.</p>
                            </div>
                            <div class="img-card" style="padding: 10px; margin-top: auto;">
                              <img src="asset/img/podcast.jpeg" alt="podcast" style="border-radius: 15px; width: 100%;">
                            </div>
                        </div>

                        <div class="card swiper-slide">
                            <div class="circle-arrow" >
                                <i class="card-arrow fas fa-arrow-right"></i>
                            </div>
                            <div class="card-content-name">
                                <h2 class="name">Talkshow</h2>
                                <h2 class="name">& Pitch</h2>
                            </div>
                            <hr class="hr-card">
                            <div class="card-content-des">
                                <p class="description">Sebuah simulasi bagi santri untuk menunjukkan ide dan produk mereka kepada narasumber dan juri yang sudah berkiprah di dunia IT secara profesional. Momen bagi santri, pembicara, dan pengunjung untuk bisa berkolaborasi secara interaktif dalam sebuah panggung Talkshow.</p>
                            </div>
                            <div class="img-card" style="padding: 10px; margin-top: auto;">
                              <img src="asset/img/pitch.JPG" alt="talkshow" style="border-radius: 15px; width: 100%;">
                            </div>
                        </div>

                        <div class="card swiper-slide">
                            <div class="circle-arrow" >
                                <i class="card-arrow fas fa-arrow-right"></i>
                            </div>
                            <div class="card-content-name">
                                <h2 class="name">Short</h2>
                                <h2 class="name">Course</h2>
                            </div>
                            <hr class="hr-card">
                            <div class="card-content-des">
                                <p class="description">Workshop praktis seputar dunia IT khusus bagi pengunjung yang membawa anak dengan jenjang SD,SMP, dan SMA. Bisa mendaftarkan anaknya untuk mengikuti shortcourse IT dengan output menghasilkan produk kreatif yang langsung jadi.</p>
                            </div>
                            <div class="img-card" style="padding: 10px; margin-top: auto;">
                              <img src="asset/img/shortscourse.JPG" alt="shortcourse" style="border-radius: 15px; width: 100%;">
                            </div>
                        </div>

                        <div class="card swiper-slide">
                            <div class="circle-arrow" >
                                <i class="card-arrow fas fa-arrow-right"></i>
                            </div>
                            <div class="card-content-name">
                                <h2 class="name">Dream</h2>
                                <h2 class="name">Land</h2>
                            </div>
                            <hr class="hr-card">
                            <div class="card-content-des">
                                <p class="description">Pengunjung dapat menjelajahi berbagai stan yang menawarkan kuliner unik yang digarap oleh santri Sekolah Impian, dengan metode pembayaran berbasis Dreampay.</p>
                            </div>
                            <div class="img-card" style="padding: 10px; margin-top: auto;">
                              <img src="asset/img/drimlen.JPEG" alt="dreamland" style="border-radius: 15px; width: 100%;">
                            </div>
                        </div>
                    </div>
                </div>
    
                
            
                <div class="swiper-pagination"></div>
            </div>
              <div class="mt-5">
                <h1 class="display-1">100<span style="color: #601FEB;">+</span></h1>
                <h3 class="display-2">Hasil Karya Santri</h3>
                <p class="text-about">karya-karya para santri ini merupakan surat terbuka santri Sekolah Impian untuk dunia.</p>
              </div>
              <hr class="hr-event">
            </div>
          </div>
        </div>
      <div class="container-fluid roundown-container">
          <div class="row">
              <div class="col-md-6">
                  <h5 class="small-text " style="color: #b8e801; font-size: 80px; margin-bottom: 0;">Event</h5>
                  <h2 class="small-text" style="font-size: 100px; margin-left: 5%; margin-top: 0;">Schedule <span style="color: #b8e801; ">.</span></h2>
              </div>
              <div class="col-md-6 d-flex justify-content-end">
                  <p class="text-about m-0" style="text-align: left">Berikut ini adalah <br> runtutan jadwal acara <br> yang ada di SI Exhibition.</p>
              </div>
              <section class="timeline">
                <div class="container timeline-container">
                  <ol>
                    <li>
                      <div style="background: transparent; ">
                        <img src="asset/img/podcast.jpeg" alt="Live Podcast" style="border-radius: 15px; width: 280px;" />
                        <h2 style="font-size: 40px; color: #b8e801; text-align: left; height: 45px; margin: 10px 0; font-weight: 600;">Live Podcast</h2>
                        <p style="font-size: 12px; color: #cbcbcb; text-align: left; font-weight: 500;">Sabtu, 30 Nov <br>13:30 - 15:00</p>
                      </div>
                    </li>
                    <li>
                      <div style="background: transparent; ">
                        <img src="asset/img/shortscourse.JPG" alt="Short Course" style="border-radius: 15px; width: 280px;" />
                        <h2 style="font-size: 40px; color: #b8e801; text-align: left; height: 45px; margin: 10px 0; font-weight: 600;">Short Course</h2>
                        <p style="font-size: 12px; color: #cbcbcb; text-align: left; font-weight: 500;">Sabtu, 30 Nov <br>13:30 - 15:00</p>
                      </div>
                    </li>
                    <li>
                      <div style="background: transparent; ">
                        <img src="asset/img/expo.JPG" alt="SI EXPO" style="border-radius: 15px; width: 280px;" />
                        <h2 style="font-size: 40px; color: #b8e801; text-align: left; height: 45px; margin: 10px 0; font-weight: 600;">SI EXPO</h2>
                        <p style="font-size: 12px; color: #cbcbcb; text-align: left; font-weight: 500;">Sabtu, 30 Nov <br>15:00 - 17:00</p>
                      </div>
                    </li>
                    <li>
                      <div style="background: transparent; ">
                        <img src="asset/img/pitch.JPG" alt="Pitching Deck" style="border-radius: 15px; width: 280px;" />
                        <h2 style="font-size: 40px; color: #b8e801; text-align: left; height: 45px; margin: 10px 0; font-weight: 600;">Pitching Deck</h2>
                        <p style="font-size: 12px; color: #cbcbcb; text-align: left; font-weight: 500;">Sabtu, 30 Nov <br>20:00 - 22:00</p>
                      </div>
                    </li>
                    <li>
                      <div style="background: transparent; ">
                        <img src="asset/img/drimlen.JPEG" alt="Dreamland" style="border-radius: 15px; width: 280px;" />
                        <h2 style="font-size: 40px; color: #b8e801; text-align: left; height: 45px; margin: 10px 0; font-weight: 600;">Dreamland</h2>
                        <p style="font-size: 12px; color: #cbcbcb; text-align: left; font-weight: 500;">Ahad, 1 Des <br>08:00 - 11:00</p>
                      </div>
                    </li>
                    <li></li>
                  </ol>
                </div>
              </section>
          </div>
      </div>
      </section>
      <!-- map -->
      <section class="map">
          <div class="container">
              <div class="text-center">
                  <img src="asset/img/map-title.png" alt="map title" class="img-fluid" style="width: 80%;">
              </div>
              <a href="asset/img/map.png" target="_blank">
                <img src="asset/img/map.png" alt="Map" style="max-width: 100%; height: auto; margin: 30px auto; cursor: pointer;">
              </a>
          </div>
      </section>
      <!-- merchandise -->
      <section class="merchandise" id="merchandise">
        <div class="container-fluid">
          <div class="row mb-4">
            <div class="col">
              <div class="">
                <img src="asset/img/merchandise.png" alt="map title" class="img-fluid mb-5" style="width: 90%; margin-left: auto; display: block;">
              </div>
            </div>
          </div>
          <div class="row align-items-center">
            <div class="col-xxl-1 col-xl-0 "></div>
            <div class="col-xxl-4 col-lg-6">
              <div class="row g-3">
                <div class="col-6">
                  <img src="merchandise/merch/T-shirt06.jpg" alt="Merchandise 1" class="img-fluid merch-img ">
                </div>
                <div class="col-6">
                  <img src="merchandise/merch/Totebag02.jpg" alt="Merchandise 2" class="img-fluid merch-img">
                </div>
                <div class="col-6">
                  <img src="merchandise/merch/Notebook7(2).png" alt="Merchandise 3" class="img-fluid merch-img">
                </div>
                <div class="col-6">
                  <img src="merchandise/merch/Mug5.png" alt="Merchandise 4" class="img-fluid merch-img">
                </div>
              </div>
            </div>
            <div class=" col-lg-6 mb-4 ">
              <div class="merch-text">
                
                <h2 class="mt-4 merch-text3">Take a piece of SI Gift; Our Exhibition Merchandise</h2>
                <p class="mt-3 merch-text4">Ayo jangan sampai kehabisan! segera beli aneka merchandise yang unik dan keren!</p>

                <a href="merchandise/index.php" class="cssbuttons-io-button merch-btn">
                  EXPLORE MERCH
                  <div class="icon">
                    <svg
                      height="24"
                      width="24"
                      viewBox="0 0 24 24"
                      xmlns="http://www.w3.org/2000/svg"
                    >
                      <path d="M0 0h24v24H0z" fill="none"></path>
                      <path
                        d="M16.172 11l-5.364-5.364 1.414-1.414L20 12l-7.778 7.778-1.414-1.414L16.172 13H4v-2z"
                        fill="currentColor"
                      ></path>
                    </svg>
                  </div>
                </a>
              </div>
            </div>
          </div>
        </div>
      </section>
      <!-- contact -->
      <section class="contact">
        
        <div class="container-fluid booking  ">
          <div class="row">
            <div class="col-12">
               <div class="book-title">
                 BOOK <img class="img-book img-fluid" src="asset/img/hero-1.png" alt=""> <span style="color: #fff;">YOUR</span>
                </div>
            </div>
          </div>
          <div class="row" class="w-70">
            <div class="col-6">
              <div class="ticket-title">
                TICKET
              </div>
            </div>
            <div class="col-6">
              <a href="#" onclick="window.open('https://docs.google.com/forms/d/e/1FAIpQLSe3HgkPY562ZRbXMdkcxABAHe7a-bbSEq92G5H3eQcHE8qGHA/viewform', '_blank')" class=" book-btn">
                      <span>
                      BOOK NOW
                      </span>

                      <div class="icon">
                        <svg
                          height="24"
                          width="24"
                          viewBox="0 0 24 24"
                          xmlns="http://www.w3.org/2000/svg"
                        >
                          <path d="M0 0h24v24H0z" fill="none"></path>
                          <path
                            d="M16.172 11l-5.364-5.364 1.414-1.414L20 12l-7.778 7.778-1.414-1.414L16.172 13H4v-2z"
                            fill="currentColor"
                          ></path>
                        </svg>
                      </div>
                    </a>
               </span>
              </a>
            </div>
          </div>
         
          
          
         
        </div>
        <div class="container-fluid container-tutup position-relative" style="margin-top: 0px; ">
          <img src="asset/img/pulau.png" alt="pulau" class="tutup-img"> 
          
          <div class="row justify-content-center">
              <div class="col-12 text-center mb-4">
                  <p style="font-size: 22px; color: #b8e801; font-weight: 600;">Let's Give What We Can</p>
              </div>
              
              <div class="col-12 text-left mb-4 position-relative text-container">
                  <div class="position-relative">
                      <h2 class="text-tutup" style="font-size: 70px; font-weight: 700; letter-spacing: 2px; color: #fff;">SHOW YOUR CONCERN FOR <span class="position-relative" style="color: #2f2f2f;">PALESTINE<div class="position-absolute bg-paletine" style="top: 0; left: 0; width: 100%; height: 100%; z-index: -1;"></div></span> BY JOINING SI EXHIBITION</h2>
                  </div>
              </div>
              
              <div class="col-12 text-end">
                  <p style="font-size: 20px; color: #666; max-width: 400px; margin-left: auto; font-weight: 600;">Terimakasih kami ucapkan kepada para hamba Allah yang turut berkontribusi dalam gerakan SI Exhibition ini.</p>
              </div>
          </div>
        </div>
        <div class="container-fluid container-contact">
          <div class="row">
            <div class="col-12 mb-5  align-items-center">
              <h1 class="display-4 contact-title text-center">Contact <span style="color: #b8e801;">Us</span> </h1>
            </div>
            
            <div class="col-lg-6 col-12 mb-4 col-contact-item">
              <div class="contact-item">
                <div class="contact-icon me-3">
                  <i class="fas fa-phone contact-icon"></i>
                </div>
                <div>
                  <h4>Call Us</h4>
                  <p class="mb-0"> 0813-1263-3302</p>
                </div>
              </div>
            </div>

            <div class="col-lg-6 col-12 mb-4">
              <div class="contact-item">
                <div class="contact-icon me-3">
                  <i class="fas fa-envelope contact-icon"></i>
                </div>
                <div>
                  <h4>Email Us</h4>
                  <p class="mb-0">info@sekolahimpian.com</p>
                </div>
              </div>
            </div>

            <div class="col-lg-6 col-12 mb-4">
              <div class="contact-item">
                <div class="contact-icon me-3">
                  <i class="fas fa-globe contact-icon"></i>
                </div>
                <div>
                  <h4>Website</h4>
                  <p class="mb-0">www.sekolahimpian.com</p>
                </div>
              </div>
            </div>

            <div class="col-lg-6 col-12 mb-4">
              <div class="contact-item">
                <div class="contact-icon me-3">
                  <i class="fas fa-map-marker-alt contact-icon"></i>
                </div>
                <div>
                  <h4>Location</h4>
                  <p class="mb-0">Kampung Ciangsana, RT.02/RW.04, Tapos I, Kec. Tenjolaya, Kabupaten Bogor, Jawa Barat</p>
                </div>
              </div>
            </div>

          </div>
        </div>

        

        
        <!-- footer -->
        <footer class="footer">
          <div class="container-fluid">
            <hr class="hr-footer">
            <div class="row">
              <div class="col-md-6">
                <h5 class="footer-title">SI Exhibition</h5>
                <p class="footer-address">Kampung Ciangsana, RT.02/RW.04, Tapos I, Kec. Tenjolaya, Kabupaten Bogor, Jawa Barat</p>
                <a href="https://www.sigift.com" class="footer-link">info@sekolahimpian.com</a>
              </div>
              <div class="col-md-6 d-flex justify-content-center align-items-center mt-3">
                <iframe 
                  src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3962.9246425259457!2d106.69447597475455!3d-6.656262193338541!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69d1027ef9ea39%3A0x8bc33d5bc117c098!2sQuadrant%20Boarding%20School%20(QBS)!5e0!3m2!1sid!2sid!4v1732085758364!5m2!1sid!2sid" 
                  width="500" 
                  height="200" 
                  style="border: 4px solid #601feb; border-radius: 10px; " 
                  allowfullscreen="" 
                  loading="lazy" 
                  referrerpolicy="no-referrer-when-downgrade">

                </iframe>
              </div>
            </div>
          </div>
        </footer>
        
      </section>


      <script src="asset/js/swiper-bundle.min.js"></script>
      <script src="asset/js/main.js"></script>
      <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
      <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js" integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy" crossorigin="anonymous"></script>


  </html>
