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

<div class="wrap sub02">
    <div class="top">입소안내</div>
    <div class="container">
        <div class="section1">
            <div class="content">
                <h2>입소대상</h2>
                <div class="text">
                    <p>6세 미만의 영유아를 양육하는 한부모로서<br>
                    일정기간 숙식 보호와 자립 자원을 필요로 하는 자</p>
                    <p>양육 및 자립의지가 강한 한부모</p>
                    <p>심신이 건강한 한부모</p>
                </div>
            </div>
            <div class="content">
                <h2>입소기간</h2>
                <div class="text">
                    <p>3년 이내</p>
                    <p>(입소기간 연장기준에 부합할 경우 6개월 미만의 기간을<br>
                    단위로 최장 1년 범위 안에서 연장 가능)</p>
                </div>
            </div>
        </div>
        <div class="section2">
            <h2>입소절차</h2>
            <img src="<?php echo G5_IMG_URL; ?>/sub0201_img.png" alt="">
        </div>
        <div class="section3">
            <h2>구비서류</h2>
            <div class="text">
                <p>주민등록등본</p>
                <p>가족관계증명서</p>
                <!-- <p>혼인관계증명서</p>
                <p>아기출생증명서</p> -->
                <p>한부모가족증명서</p>
                <p>수급자증명서(해당자)</p>
                <p>건강진단서(엑스레이, b형간염, 매독 포함, 1개월 이내 발급 서류)</p>
            </div>
        </div>
        <a href="https://pf.kakao.com/_kxggxgG"><div class="button btn_r">상담신청하기</div></a>
    </div>
</div>


<?php
include_once(G5_PATH.'/tail.php');