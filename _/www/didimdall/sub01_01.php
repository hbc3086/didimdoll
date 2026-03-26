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

<div class="wrap sub01" id="sub0101">
    <div class="top">구세군 디딤돌
    </div>
    <div class="sub_menu">
        <a href="sub01_01.php" class="slct"><p>인사말</p></a>
        <a href="sub01_02.php"><p>디딤돌 소개</p></a>
        <a href="sub01_03.php"><p>시설사진</p></a>
        <a href="sub01_04.php"><p>오시는 길</p></a>
    </div>
    <div class="container">
        <div class="section">
            <div class="img"><img src="<?php echo G5_IMG_URL; ?>/sub0101_img.png" alt=""></div>
            <div class="text">
                <p>구세군디딤돌은 2008년 개원을 시작하여<br>
                <span>'마음은 하나님께 손길은 이웃에게' </span>슬로건 아래<br>
                믿음, 소망, 사랑의 실천으로 운영하고 있는 한부모양육지원시설입니다.</p>
                <p>구세군디딤돌에는 한부모가족이 행복하고 안정된 삶을 살아갈 수 있도록 자립을 위한 역량강화를<br>
                지원하며 희망의 디딤돌이 되어 주고자 합니다. 다양한 욕구를 반영한 맞춤형 서비스를 통해 개인의<br>
                소중한 꿈을 키워갈 수 있는 징검다리가 되어주고자 최선을 다하고 있습니다.</p>
                <p>햇살 같은 따스함으로 가정이 건강하고 문화적인 생활을 영위할 수 있도록 끊임없는 관심과 사랑을<br>
                부탁드립니다. 구세군디딤돌은 여러분들의 마음을 모아 아름다운 세상을 향해 다가가도록 오늘도<br>
                노력하겠습니다.</p>
                <p>구세군디딤돌 일동</p>
            </div>
        </div>
    </div>
</div>


<?php
include_once(G5_PATH.'/tail.php');