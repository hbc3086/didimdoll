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

<div class="wrap main">
    <div class="top">
    </div>
    <div class="main_menu">
        <a href="sub02_01.php"><div class="menu"><img src="<?php echo G5_IMG_URL; ?>/m_menu1.png" alt=""><p>입소안내</p></div></a>
        <a href="sub04_01.php"><div class="menu"><img src="<?php echo G5_IMG_URL; ?>/m_menu2.png" alt=""><p>지원서비스</p></div></a>
        <a href="../../didimdall/bbs/board.php?bo_table=qa"><div class="menu"><img src="<?php echo G5_IMG_URL; ?>/m_menu3.png" alt=""><p>상담안내</p></div></a>
        <a href="sub05_01.php"><div class="menu"><img src="<?php echo G5_IMG_URL; ?>/m_menu4.png" alt=""><p>후원하기</p></div></a>
        <a href="sub01_04.php"><div class="menu"><img src="<?php echo G5_IMG_URL; ?>/m_menu5.png" alt=""><p>오시는길</p></div></a>
        <a href="../../didimdall/bbs/board.php?bo_table=gallery"><div class="menu"><img src="<?php echo G5_IMG_URL; ?>/m_menu6.png" alt=""><p>갤러리</p></div></a>
    </div>
    <div class="section1">
        <div class="left">
            <div class="text">
                <p>구세군 디딤돌</p>
                <p>작은 행복을 나누는 <span>구세군 디딤돌</span></p>
                <p>구세군 디딤돌은 한부모들이 건강한 한 부모 가족으로 재사회화<br>할 수 있도록 함께 하고 있습니다.</p>
            </div>
            <a href="sub01_01.php"><div class="button btn_r">자세히보기</div></a>
        </div>
        <div class="right">
            <a href="sub02_01.php"><div class="content">
                <div class="text">
                    <div class="title">디딤돌 입소안내</div>
                    <p>따뜻한 보금자리가 필요한<br>엄마와 아기의 입소를 환영합니다</p>
                </div>
                <img src="<?php echo G5_IMG_URL; ?>/arrow.png" alt="">
            </div></a>
            <a href="sub04_01.php"><div class="content">
                <div class="text">
                    <div class="title">디딤돌 지원서비스</div>
                    <p>엄마와 아이에게 프로그램 및<br>보육서비스를 제공합니다</p>
                </div>
                <img src="<?php echo G5_IMG_URL; ?>/arrow.png" alt="">
            </div></a>
        </div>
    </div>
    <div class="section2">
        <div class="text">
            <p>디딤돌 후원 및 자원봉사</p>
            <p>후원자님들의 <span>따뜻한 손길</span>을 기다립니다.</p>
        </div>
        <div class="buttons">
            <a href="https://pf.kakao.com/_kxggxgG"><div class="button btn_w">후원하기</div></a>
            <a href="https://pf.kakao.com/_kxggxgG"><div class="button btn_b">자원봉사</div></a>
            <a href="https://pf.kakao.com/_kxggxgG"><img src="<?php echo G5_IMG_URL; ?>/kakaotalk.png" alt=""></a>
        </div>
    </div>
    <div class="section3">
        <img src="<?php echo G5_IMG_URL; ?>/m_img1.png" alt="">
        <img src="<?php echo G5_IMG_URL; ?>/m_img2.png" alt="">
        <img src="<?php echo G5_IMG_URL; ?>/m_img3.png" alt="">
        <img src="<?php echo G5_IMG_URL; ?>/m_img4.png" alt="">
    </div>
</div>


<?php
include_once(G5_PATH.'/tail.php');