<style>
  /* CAROUSEL */
  #heroCarousel {
    overflow: hidden;
    border-radius: 0 0 25px 25px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.5);
  }

  /* GAMBAR */
  #heroCarousel .carousel-item img {
    height: 550px;
    object-fit: cover;
    filter: brightness(55%);
  }

  /* OVERLAY */
  #heroCarousel .overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(
      to right,
      rgba(0,0,0,0.75),
      rgba(0,0,0,0.35)
    );
    z-index: 1;
  }

  /* CAPTION */
  #heroCarousel .carousel-caption {
    z-index: 2;
    bottom: 50%;
    transform: translateY(50%);
    text-align: left;
    left: 8%;
    right: 8%;
  }

  #heroCarousel .carousel-caption h1 {
    font-size: 60px;
    font-weight: 800;
    color: #fff;
    margin-bottom: 15px;
    text-shadow: 0 4px 15px rgba(0,0,0,0.5);
  }

  #heroCarousel .carousel-caption p {
    font-size: 20px;
    color: #d1d1d1;
    max-width: 600px;
  }

  /* BUTTON */
  #heroCarousel .hero-btn {
    margin-top: 20px;
    padding: 12px 28px;
    border-radius: 50px;
    background: #ffffff;
    color: #000;
    font-weight: 600;
    text-decoration: none;
    display: inline-block;
    transition: 0.3s;
  }

  #heroCarousel .hero-btn:hover {
    background: #8b5cf6;
    color: white;
    transform: translateY(-3px);
  }

  /* CONTROL BUTTON */
  #heroCarousel .carousel-control-prev,
  #heroCarousel .carousel-control-next {
    width: 8%;
  }

  /* INDICATOR */
  #heroCarousel .carousel-indicators button {
    width: 12px;
    height: 12px;
    border-radius: 50%;
  }

  /* MOBILE */
  @media (max-width: 768px) {

    #heroCarousel .carousel-item img {
      height: 420px;
    }

    #heroCarousel .carousel-caption {
      bottom: 45%;
    }

    #heroCarousel .carousel-caption h1 {
      font-size: 32px;
    }

    #heroCarousel .carousel-caption p {
      font-size: 15px;
    }

    #heroCarousel .hero-btn {
      padding: 10px 20px;
      font-size: 14px;
    }
  }
</style>

<div id="heroCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel">

  <!-- INDICATOR -->
  <div class="carousel-indicators">
    <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active"></button>
    <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1"></button>
    <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2"></button>
  </div>

  <div class="carousel-inner">

    <!-- SLIDE 1 -->
    <div class="carousel-item active">

      <div class="overlay"></div>

      <img src="img/c1.jpg" class="d-block w-100">

      <div class="carousel-caption">

        <h1>Personal Website</h1>

        <p>
          Belajar, berkembang, dan membangun karya digital
          dengan desain modern dan premium.
        </p>

      </div>

    </div>

    <!-- SLIDE 2 -->
    <div class="carousel-item">

      <div class="overlay"></div>

      <img src="img/c2.jpg" class="d-block w-100">

      <div class="carousel-caption">

        <h1>Web Development</h1>

        <p>
          Membangun website modern menggunakan
          Bootstrap, PHP, dan MySQL.
        </p>

      </div>

    </div>

    <!-- SLIDE 3 -->
    <div class="carousel-item">

      <div class="overlay"></div>

      <img src="img/c3.jpg" class="d-block w-100">

      <div class="carousel-caption">

        <h1>Future Programmer</h1>

        <p>
          Fokus mempelajari teknologi, UI modern,
          dan pengembangan sistem digital.
        </p>

      </div>

    </div>

  </div>

  <!-- PREV -->
  <button class="carousel-control-prev"
          type="button"
          data-bs-target="#heroCarousel"
          data-bs-slide="prev">

    <span class="carousel-control-prev-icon"></span>

  </button>

  <!-- NEXT -->
  <button class="carousel-control-next"
          type="button"
          data-bs-target="#heroCarousel"
          data-bs-slide="next">

    <span class="carousel-control-next-icon"></span>

  </button>

</div>