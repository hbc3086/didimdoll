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

<div class="wrap sub05">
    <div class="top">후원 및 자원봉사</div>
    <div class="container">
        <div class="section1">
            <img src="<?php echo G5_IMG_URL; ?>/sub0501_img.png" alt="">
            <div class="content">
                <div class="area">
                    <h2>후원안내</h2>
                    <div class="text">
                        <p>물품: 각종 생필품 및 아기양육 물품, 여성 및 아동 의류, 가전, 가구 등<br>
                        금품: 교육비, 양육비, 자립지원비 등</p>
                    </div>
                </div>
                <div class="area">
                    <h2>후원방법</h2>
                    <div class="text">
                        <p>정기: 월 10,000원 이상 일정한 후원금을 정기적으로 납입(매월 자동이체)<br>
                        특별: 일시적, 비정기적으로 후원금 납입 또는 후원물품 지원</p>
                    </div>
                </div>
                <div class="area">
                    <h2>후원납입방법</h2>
                    <div class="text">
                        <p>납입계좌: 신한은행 140-011-938510 구세군디딤돌</p>
                        <p>보내주신 후원금은 법인세법 18조, 소득세법 제34조항에 의해 연말정산시 100% 소득공제혜택을 받으실 수 있습니다.</p>
                    </div>
                </div>
                <div class="button btn_r"><a href="https://pf.kakao.com/_kxggxgG">후원 참여하기</a></div>
            </div>
        </div>
    </div>
    <div class="section2">
        <h1>자원봉사안내</h1>
        <div class="content">
            <div class="box">
                <img src="<?php echo G5_IMG_URL; ?>/sub0501_icon1.png" alt="">
                <p>차량봉사<br>차량 및 이동지원</p>
            </div>
            <div class="box">
                <img src="<?php echo G5_IMG_URL; ?>/sub0501_icon2.png" alt="">
                <p>청소 및<br>환경개선</p>
            </div>
            <div class="box">
                <img src="<?php echo G5_IMG_URL; ?>/sub0501_icon3.png" alt="">
                <p>프로그램강사<br><span>(요가, 원예치료, 만들기, 기타 등)</span></p>
            </div>
            <div class="box">
                <img src="<?php echo G5_IMG_URL; ?>/sub0501_icon4.png" alt="">
                <p>재능기부<br><span>(교육, 문화 예술, 의료, 멘토링 등)</span></p>
            </div>
        </div>
        <div class="button btn_r"><a href="https://pf.kakao.com/_kxggxgG">자원봉사 참여하기</a></div>
    </div>
</div>


<?php
include_once(G5_PATH.'/tail.php');