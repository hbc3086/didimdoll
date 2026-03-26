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

<div class="wrap sub04">
    <div class="top">지원서비스</div>
    <div class="container">
        <div class="section">
            <h1>사업안내</h1>
            <div class="content">
                <div class="area">
                    <img src="<?php echo G5_IMG_URL; ?>/sub0401_icon1.png" alt="">
                    <div class="button btn_b">심리·상담사업</div>
                    <div class="text">
                        <p>개인/집단상담</p>
                        <p>생활/진로상담</p>
                        <p>양육상담</p>
                        <p>성격유형검사(MBTI)</p>
                        <p>직업적성검사(에니어그램)</p>
                        <p>심리치료상담(미술, 음악 등)</p>
                    </div>
                </div>
                <div class="line"></div>
                <div class="area">
                    <img src="<?php echo G5_IMG_URL; ?>/sub0401_icon2.png" alt="">
                    <div class="button btn_b">생활지원사업</div>
                    <div class="text">
                        <p>생필품 및 아기양육 물품지원</p>
                        <p>어린이집 정보제공 및 연계</p>
                    </div>
                </div>
                <div class="line"></div>
                <div class="area">
                    <img src="<?php echo G5_IMG_URL; ?>/sub0401_icon3.png" alt="">
                    <div class="button btn_b">자립지원사업</div>
                    <div class="text">
                        <p>작업훈련교육기관 연계</p>
                        <p>구직정보 제공 및<br>지역사회 내 취업연계</p>
                        <p>검정고시 및 대안학교 연계</p>
                        <p>퇴소자 자립정착금지원<br>(최대 일천만원)</p>
                    </div>
                </div>
                <div class="line"></div>
                <div class="area">
                    <img src="<?php echo G5_IMG_URL; ?>/sub0401_icon4.png" alt="">
                    <div class="button btn_b">교육지원사업</div>
                    <div class="text">
                        <p>보건 및 안전교육</p>
                        <p>부모교육</p>
                        <p>경제교육</p>
                        <p>성교육</p>
                        <p>양육교육</p>
                        <p>인권교육</p>
                        <p>폭력 및 학대 예방교육 등</p>
                    </div>
                </div>
                <div class="line"></div>
                <div class="area">
                    <img src="<?php echo G5_IMG_URL; ?>/sub0401_icon5.png" alt="">
                    <div class="button btn_b">교양문화사업</div>
                    <div class="text">
                        <p>봄/가을나들이</p>
                        <p>연극 및 영화 등 문화체험</p>
                        <p>돌, 생일잔치</p>
                        <p>외식지원</p>
                        <p>취미 여가 지원</p>
                        <p>요리수업 등</p>
                    </div>
                </div>
            </div>
        </div>
        <a href="https://pf.kakao.com/_kxggxgG"><div class="button btn_r">상담신청하기</div></a>
    </div>
</div>


<?php
include_once(G5_PATH.'/tail.php');