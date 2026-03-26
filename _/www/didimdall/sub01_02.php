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

<div class="wrap sub01" id="sub0102">
    <div class="top">구세군 디딤돌
    </div>
    <div class="sub_menu">
        <a href="sub01_01.php"><p>인사말</p></a>
        <a href="sub01_02.php" class="slct"><p>디딤돌 소개</p></a>
        <a href="sub01_03.php"><p>시설사진</p></a>
        <a href="sub01_04.php"><p>오시는 길</p></a>
    </div>
    <div class="container">
        <div class="section1">
            <div class="img"><img src="<?php echo G5_IMG_URL; ?>/sub0102_img1.png" alt=""></div>
            <div class="text">
                <p>구세군 디딤돌은</p>
                <p>2008년 5월 개원된 한부모양육지원시설으로 양육을 희망하는 한부모들에게 안정된<br>
                자녀양육과 자립준비를 도와 건강한 한 부모 가족으로 재사회화 할 수있도록 돕는<br>
                시설입니다.</p>
            </div>
        </div>
        <div class="section2">
            <h2>소재 및 규모</h2>
            <p>서울특별시 종로구 평창 12길 8-18번지 자유빌라 301, 302, 401호</p>
            <img src="<?php echo G5_IMG_URL; ?>/sub0102_table.png" alt="">
            <p><span>입소정원</span>한부모가족 5가족(10명)</p>
        </div>
        <div class="section3">
            <h2>주요 연혁</h2>
            <div class="content">
                <img src="<?php echo G5_IMG_URL; ?>/sub0102_img2.png" alt="">
                <img src="<?php echo G5_IMG_URL; ?>/sub0102_img3.png" alt="">
                <div class="text">
                    <p><span>2020. 08. 12</span><b>입소정원변경 (8세대 → 5세대)</b></p>
                    <p><span>2019. 04. 30</span><b>2019 가정평화상 수상(한국기독교가정생활협회)</b></p>
                    <p><span>2015. 10. 30</span><b>KB국민은행 차량지원 선정(모닝)</b></p>
                    <p><span>2010. 01. 19</span><b>입소정원변경: 5세대(10명)에서 8세대(16명)로 증원<br>
                    소재지변경: 서울시종로구평창동164번지 자유빌라 302, 401호에서<br>
                    서울시 종로구 평창동164번지 자유빌라 302, 401호, 301호</b></p>
                    <p><span>2008. 07. 29</span><b>구세군 디딤돌 시설허가</b></p>
                    <p><span>2008. 5. 26</span><b>구세군 디딤돌 개원</b></p>
                </div>
            </div>
        </div>
    </div>
</div>


<?php
include_once(G5_PATH.'/tail.php');