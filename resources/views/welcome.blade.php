<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

   <!-- NAVIGATION BAR -->
    <header class="header">
        <a href="#" class="logo">Portfolio</a>

        <i class='bx bx-menu' id="menu-icon"></i>

        <nav class="navbar">
            <a href="#home" class="active">Home</a>
            <a href="#about">About</a>
            <a href="#services">Services</a>
            <a href="#gallery">Gallery</a>
            <a href="#contact">Contact</a>
        </nav>
    </header>
    
    <!-- HOME SECTION DESIGN -->
     <section class="home" id="home">
        <div class="home-content">
            <h3>Hello, It's Me</h3>
            <h1>M. Khoirul</h1>
            <h2>Informatics Engineering Student</h2>
            <p>Saya merupakan seorang mahasiswa program studi Teknik Informatika semester 2 di Universitas Ma'arif Nahdlatul Ulama Kebumen</p>

            <div class="social-media">
                <a href="#"><i class='bx bxl-facebook'></i></a>
                <a href="#"><i class='bx bxl-instagram-alt'></i></a>
                <a href="#"><i class='bx bxl-twitter'></i></a>
                <a href="#"><i class='bx bxl-linkedin'></i></a>
            </div>
            <a  href="#" class="btn">Download CV</a>
        </div>

        <div class="home-img">
            <img src="{{ asset('img/fotoku2.jpeg') }}">
        </div>
     </section>

     <!-- ABOUT SECTION DESIGN -->
      <section class="about" id="about">
        <div class="about-img">
           <img src="{{ asset('img/fotoku3.jpeg') }}">
        </div>

        <div class="about-content">
            <h2 class="heading">About <span>Me</span></h2>
            <h3>Informatics Engineering Student</h3>
            <p>Saya merupakan seorang mahasiswa program studi Teknik Informatika semester 2 di Universitas Ma'arif Nahdlatul Ulama Kebumen. Saat ini saya sedang mengikuti pelatihan teknik 2026 guna untuk menambah ilmu serta pengalaman khususnya di bidang Web Development.</p>
            <a href="#" class="btn">Read More</a>
        </div>
      </section>

      <!-- SERVICES SECTION DESIGN -->
       <sectionon class="services" id="services">
            <h2 class="heading">Our <span>Services</span></h2>

            <div class="services-container">
                <div class="services-box">
                    <i class='bx bx-code-alt'></i>
                    <h3>Web Development</h3>
                    <p>​"Saat ini saya sedang mendalami dasar-dasar pengembangan web, mulai dari struktur HTML, tata letak CSS, hingga interaksi dasar menggunakan JavaScript. Saya sangat antusias untuk terus belajar membangun situs web yang fungsional dan responsif."</p>
                    <a href="#" class="btn">Read More</a>
                </div>

                <div class="services-box">
                    <i class='bx bxs-paint'></i>
                    <h3>Graphic Design</h3>
                    <p>​"Saya memiliki ketertarikan besar dalam dunia desain visual. Saya sedang mempelajari prinsip-prinsip desain, komposisi warna, dan penggunaan alat bantu desain untuk menciptakan karya visual yang estetik, bersih, dan komunikatif."</p>
                    <a href="#" class="btn">Read More</a>
                </div>

                <div class="services-box">
                    <i class='bx bx-bar-chart-alt'></i>
                    <h3>Digital Marketing</h3>
                    <p>​"Saya mulai mempelajari dasar-dasar strategi pemasaran digital. Saya ingin memahami bagaimana teknologi dapat digunakan untuk menjangkau audiens dan mengoptimalkan kehadiran sebuah brand secara daring."</p>
                    <a href="#" class="btn">Read More</a>
                </div>

            </div>

       </sectionon>

      <!-- GALLERY SECTION DESIGN -->
            <section class="gallery" id="gallery">
    <div style="display:flex; justify-content:space-between; align-items:center;">
        <h2 class="heading">Training <span>Gallery</span></h2>

        <a href="{{ route('trainings.create') }}" class="btn">
            + Tambah Karya
        </a>
    </div>
            <div class="gallery-container">

@foreach($trainings as $training)

<div class="gallery-box">
    <img src="{{ asset('storage/' . $training->image) }}">

    <div class="gallery-layer">
        <h4>{{ $training->title }}</h4>

        <p>{{ $training->description }}</p>

        <div style="display:flex; gap:10px; justify-content:center;">

            <a href="{{ route('trainings.edit',$training->id) }}"
               class="btn">
                Edit
            </a>

            <form action="{{ route('trainings.destroy',$training->id) }}"
                  method="POST">

                @csrf
                @method('DELETE')

                <button type="submit"
                        onclick="return confirm('Hapus karya ini?')"
                        class="btn">
                    Hapus
                </button>

            </form>

        </div>

    </div>
</div>

@endforeach

</div>
       </section>

       <!-- CONTACT  SECTION DESIGN -->
        <section class="contact" id="contact">
            <h2 class="heading">Contact <span>Me</span></h2>

            <form action="#">
                <div class="input-box">
                    <input type="text" placeholder="Full Name">
                    <input type="email" placeholder="Email Address">
                </div>
                 <div class="input-box">
                    <input type="number" placeholder="Mobile Number">
                    <input type="text" placeholder="Email Subject">
                </div>
                <textarea name="" id="" cols="30" rows="10" placeholder="Your Message"></textarea>
                <input type="submit" value="Send Message" class="btn">
            </form>
        </section>

        <!-- FOOTER DESIGN -->
         <footer class="footer">
            <div class="footer-text">
                <p>Copyright &copy; 2026 by Khoirul | All Rights Reserved.</p>
            </div>

            <div class="footer-iconTop">
                <a href="#home"><i class='bx bx-up-arrow-alt'></i></a>
            </div>
         </footer>

    
        <!-- CUSTOM JS -->
         <script src="js/script.js"></script>
</body>
</html>