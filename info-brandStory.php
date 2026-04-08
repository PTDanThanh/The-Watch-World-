<?php
   include "header.php";
?>

<div class="brand-hero text-center py-5 mb-5 mt-5">
    <h6 class="text-uppercase gold-text fw-bold ls-3 mb-3">Legacy of Excellence</h6>
    <h1 class="display-3 fw-bold mb-4">Brand Stories</h1>
    <div class="container">
        <p class="lead text-muted mx-auto" style="max-width: 700px;">
        Discover the heritage journey of the world’s leading watch and jewelry icons,
        <br>where craftsmanship meets lasting innovation.

        </p>
    </div>
</div>

<div class="container mb-5">
    
    <div class="row align-items-center mb-5 py-5 border-bottom">
        <div class="col-lg-6 mb-4 mb-lg-0">
            <div class="brand-img-wrapper">
                <img src="img/all/brand-rolex.png" class="img-fluid shadow-sm" alt="Rolex Heritage">
            </div>
        </div>
        <div class="col-lg-5 offset-lg-1">
            <h6 class="gold-text fw-bold text-uppercase mb-2">Since 1905</h6>
            <h2 class="display-5 fw-bold mb-4" style="color: #4B2E2B;">Rolex Watch</h2>
            <p class="text-secondary lh-lg mb-4">
            Rolex is not only a watch, but also a symbol of persistence and achievement.
            From Mount Everest to the Mariana Trench, Rolex has accompanied some of the greatest pioneers.
            </p>
            <a href="#" class="btn btn-outline-dark btn-lux">EXPLORE ROLEX</a>
        </div>
    </div>

    <div class="row align-items-center mb-5 py-5 border-bottom flex-lg-row-reverse">
        <div class="col-lg-6 mb-4 mb-lg-0">
            <div class="brand-img-wrapper">
                <img src="img/all/brand-cartier.png" class="img-fluid shadow-sm" alt="Cartier Heritage">
            </div>
        </div>
        <div class="col-lg-5 offset-lg-1">
            <h6 class="gold-text fw-bold text-uppercase mb-2">Since 1847</h6>
            <h2 class="display-5 fw-bold mb-4" style="color: #4B2E2B;">Cartier Watch</h2>
            <p class="text-secondary lh-lg mb-4">
                Known as the “Jeweler of Kings,” Cartier redefines luxury through legendary designs like the Tank, Santos, and the timeless Love collection.
            </p>
            <a href="#" class="btn btn-outline-dark btn-lux">EXPLORE CARTIER</a>
        </div>
    </div>

    <div class="row align-items-center mb-5 py-5">
        <div class="col-lg-6 mb-4 mb-lg-0">
            <div class="brand-img-wrapper">
                <img src="img/all/brand-calvin.png" class="img-fluid shadow-sm" alt="Calvin Klein Modernity">
            </div>
        </div>
        <div class="col-lg-5 offset-lg-1">
            <h6 class="gold-text fw-bold text-uppercase mb-2">Since 1968</h6>
            <h2 class="display-5 fw-bold mb-4" style="color: #4B2E2B;">Calvin Klein Watch</h2>
            <p class="text-secondary lh-lg mb-4">
            Simplicity is the highest form of elegance.
            Calvin Klein brings a modern lifestyle, from high-end fashion to simple and attractive watches.
            </p>
            <a href="#" class="btn btn-outline-dark btn-lux">EXPLOR CALVIN KLEIN</a>
        </div>
    </div>
</div>
<style>
    /* Màu sắc chủ đạo */
    .gold-text { color: #b08d57; letter-spacing: 3px; font-size: 0.8rem; }
    .ls-3 { letter-spacing: 3px; }

    /* Hiệu ứng ảnh */
    .brand-img-wrapper {
        overflow: hidden;
        position: relative;
    }
    .brand-img-wrapper img {
        transition: transform 0.8s ease;
        width: 100%;
        height: 450px; /* Cố định chiều cao ảnh để đều nhau */
        object-fit: cover;
    }
    .brand-img-wrapper:hover img {
        transform: scale(1.05);
    }

    /* Style nút bấm Luxury đã thu gọn */
    .btn-lux {
        border: 1px solid #4B2E2B;
        color: #4B2E2B;
        background: transparent;
        border-radius: 0;
        padding: 10px 30px; /* Thu hẹp khung lại như yêu cầu của bạn */
        font-size: 0.8rem;
        letter-spacing: 2px;
        font-weight: 600;
        transition: 0.4s;
        text-decoration: none;
        display: inline-block;
    }

    .btn-lux:hover {
        background-color: #4B2E2B;
        color: white !important;
        transform: translateY(-2px);
    }

    /* Khoảng cách tiêu đề */
    .display-5 {
        font-family: 'Playfair Display', serif; /* Nếu bạn có font Serif */
        letter-spacing: -1px;
    }

    /* Cân bằng Layout di động */
    @media (max-width: 991px) {
        .brand-img-wrapper img {
            height: 300px;
        }
    }
</style>

<?php include "footer.php"; ?>