<?php
if (!defined('_GNUBOARD_')) exit; // 개별 페이지 접근 불가

if(defined('G5_THEME_PATH')) {
    require_once(G5_THEME_PATH.'/tail.php');
    return;
}

if (G5_IS_MOBILE) {
    include_once(G5_MOBILE_PATH.'/tail.php');
    return;
}
?>

<footer>
    <div class="top">
        <div class="left">
            <p>구세군 디딤돌</p><br>
            <p>서울특별시 종로구 평창12길 8-18 자유빌라 302호</p><br>
            <p>Tel. 02-6953-8894&nbsp&nbsp;&nbsp;&nbsp;Fax. 02-396-8895&nbsp&nbsp;&nbsp;&nbsp;사업자등록번호 101-82-18207</p><br>
            <p>E-mail. didimdall@hanmail.net</p><br>
            <p>Copyright (c) 구세군디딤돌. All Rights Reserved.</p>
        </div>
        <div class="right">
            <img src="<?php echo G5_IMG_URL; ?>/f_logo.png" alt="">
            <!-- <div class="fs"><p>Family Site</p></div> -->
        </div>
    </div>
    <!-- <div class="bottom">
        <p>Copyright (c) 구세군디딤돌. All Rights Reserved.</p>
    </div> -->
</footer>


<?php
include_once(G5_PATH."/tail.sub.php");