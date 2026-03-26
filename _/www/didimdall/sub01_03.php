<?php
include_once('./_common.php');

define('_INDEX_', true);
if (!defined('_GNUBOARD_')) exit; // 개별 페이지 접근 불가

if(defined('G5_THEME_PATH')) {
    require_once(G5_THEME_PATH.'/index.php');
    return;
}

if (G5_IS_MOBILE) {
    include_once(G5_MOBILE_PATH.'/index.php');
    return;
}

include_once(G5_PATH.'/head.php');
?>

<div class="wrap sub01" id="sub0103">
    <div class="top">구세군 디딤돌
    </div>
    <div class="sub_menu">
        <a href="sub01_01.php"><p>인사말</p></a>
        <a href="sub01_02.php"><p>디딤돌 소개</p></a>
        <a href="sub01_03.php" class="slct"><p>시설사진</p></a>
        <a href="sub01_04.php"><p>오시는 길</p></a>
    </div>
    <div class="container">
        <div class="section">
            <div class="swiper-pagination-custom"></div>
            <div class="swiper-container slider1">
                <div class="swiper-wrapper">
                    <div class="swiper-slide"><img src="<?php echo G5_IMG_URL; ?>/sub0103_img1.png" alt="거실"></div>
                    <div class="swiper-slide"><img src="<?php echo G5_IMG_URL; ?>/sub0103_img2.png" alt="방"></div>
                    <div class="swiper-slide"><img src="<?php echo G5_IMG_URL; ?>/sub0103_img3.png" alt="상담실"></div>
                    <div class="swiper-slide"><img src="<?php echo G5_IMG_URL; ?>/sub0103_img4.png" alt="주방"></div>
                    <div class="swiper-slide"><img src="<?php echo G5_IMG_URL; ?>/sub0103_img5.png" alt="화장실"></div>
                </div>
                <div class="swiper-button-prev"></div>
                <div class="swiper-button-next"></div>
            </div>
        </div>
    </div>
</div>

<link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css" />
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<script>
    var text = ['거실', '방', '상담실', '주방', '화장실']

    var swiper = new Swiper('.slider1', {
    slidesPerView: 1, // 한 번에 표시할 슬라이드 수
    spaceBetween: 0, // 슬라이드 사이의 간격 (픽셀 단위) //
    
    pagination: {
        el: ".swiper-pagination-custom",
        clickable: true,
        bulletClass: "custom_bullet",
        bulletActiveClass: "swiper-pagination-custom-bullet-active",
        renderBullet: function (index, className) { return '<div class="'+className+'"><span>'+(text[index]) +'</span></div>'},
    },

    navigation: {
        nextEl: '.slider1 .swiper-button-next',
        prevEl: '.slider1 .swiper-button-prev',
        },
    loop: true, // 무한 루프 활성화
    });

    // 이전 버튼 클릭 시 페이지네이션 이동
    document.querySelector('.swiper-button-prev').addEventListener('click', function () {
    mySwiper.slidePrev(); // 이전 슬라이드로 이동
    });

    // 다음 버튼 클릭 시 페이지네이션 이동
    document.querySelector('.swiper-button-next').addEventListener('click', function () {
        mySwiper.slideNext(); // 다음 슬라이드로 이동
    });
</script>


<?php
include_once(G5_PATH.'/tail.php');