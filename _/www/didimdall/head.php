<?php
if (!defined('_GNUBOARD_')) exit; // 개별 페이지 접근 불가

run_event('pre_head');

if(defined('G5_THEME_PATH')) {
    require_once(G5_THEME_PATH.'/head.php');
    return;
}

if (G5_IS_MOBILE) {
    include_once(G5_MOBILE_PATH.'/head.php');
    return;
}

include_once(G5_PATH.'/head.sub.php');
include_once(G5_LIB_PATH.'/latest.lib.php');
include_once(G5_LIB_PATH.'/outlogin.lib.php');
include_once(G5_LIB_PATH.'/poll.lib.php');
include_once(G5_LIB_PATH.'/visit.lib.php');
include_once(G5_LIB_PATH.'/connect.lib.php');
include_once(G5_LIB_PATH.'/popular.lib.php');
?>

<header id="m-hd" <?php if(!defined('_INDEX_')){ echo "class=\"sub-hd\"";} ?>>
    <div class="hd-container">
        <!-- 로고 -->
        <h1 id="m-logo"><a href="<?php echo G5_URL; ?>"><img src="<?php echo G5_IMG_URL; ?>/d_logo.png" alt="logo" class="m-logo"></a></h1>
        <div id="m-nav">
            <ul id="m-gnb">
                <!-- 메인메뉴 접근 -->
                <li>
                    <a href="../../didimdall/sub01_01.php">구세군 디딤돌</a>
                    <ul class="lnb">
                        <li>
                            <a href="../../didimdall/sub01_01.php">인사말</a>
                            <a href="../../didimdall/sub01_02.php">디딤돌 소개</a>
                            <a href="../../didimdall/sub01_03.php">시설사진</a>
                            <a href="../../didimdall/sub01_04.php">오시는 길</a>
                        </li>
                    </ul>
                </li>
                <li><a href="../../didimdall/sub02_01.php">입소안내</a></li>
                <li><a href="../../didimdall/bbs/board.php?bo_table=faq">상담안내</a>
                    <ul class="lnb">
                        <li>
                            <a href="../../didimdall/bbs/board.php?bo_table=faq">자주하는 질문</a>
                            <!-- <a href="../../didimdall/bbs/board.php?bo_table=qa">온라인 상담</a> -->
                        </li>
                    </ul></li>
                <li><a href="../../didimdall/sub04_01.php">지원서비스</a></li>
                <li><a href="../../didimdall/sub05_01.php">후원 및 자원봉사</a></li>
                <li><a href="../../didimdall/bbs/board.php?bo_table=notice">커뮤니티</a>
                    <ul class="lnb">
                        <li>
                            <a href="../../didimdall/bbs/board.php?bo_table=notice">공지사항</a>
                            <a href="../../didimdall/bbs/board.php?bo_table=gallery">디딤돌 갤러리</a>
                        </li>
                    </ul></li>
                <!-- <img src="<?php echo G5_IMG_URL; ?>/h_icon.png" alt=""> -->
            </ul><!--m_gnb-->
        </div><!--m_nav-->
        

        <div id="mobile-btn" onclick="toggleMenu()">
            <div id="mobile-menu-open" class="mobile-menu">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>

    </div><!--container-->


    <div id="all-menu" class="all-menu">
      <div id="mobile-btn" onclick="toggleMenu()">
        <div id="mobile-menu-close" class="mobile-menu-close">
          <span></span>
          <span></span>
        </div>
      </div>

      <div id="menu-box">

        <div id="all-nav">

            <ul id="all-gnb">
            <li>
                <a href="../../didimdall/sub01_01.php">구세군 디딤돌</a>
                <ul class="lnb">
                    <li>
                        <a href="../../didimdall/sub01_01.php">인사말</a>
                    </li>
                    <li>
                        <a href="../../didimdall/sub01_02.php">디딤돌 소개</a>
                    </li>
                    <li>
                        <a href="../../didimdall/sub01_03.php">시설사진</a>
                    </li>
                    <li>
                        <a href="../../didimdall/sub01_04.php">오시는 길</a>
                    </li>
                </ul>
            </li>
            <li><a href="../../didimdall/sub02_01.php">입소안내</a></li>
            <li>
                <a href="../../didimdall/bbs/board.php?bo_table=faq">상담안내</a>
                <ul class="lnb">
                    <li>
                        <a href="../../didimdall/bbs/board.php?bo_table=faq">자주하는 질문</a>
                    </li>
                    <li>
                        <a href="../../didimdall/bbs/board.php?bo_table=qa">온라인 상담</a>
                    </li>
                </ul>
            </li>
            <li><a href="../../didimdall/sub04_01.php">지원서비스</a></li>
            <li><a href="../../didimdall/sub05_01.php">후원 및 자원봉사</a></li>			
            <li>
                <a href="../../didimdall/bbs/board.php?bo_table=notice">커뮤니티</a>
                <ul class="lnb">
                    <li>
                        <a href="../../didimdall/bbs/board.php?bo_table=notice">공지사항</a>
                    </li>
                    <li>
                        <a href="../../didimdall/bbs/board.php?bo_table=gallery">디딤돌 갤러리</a>
                    </li>
                </ul>
            </li>
            </ul><!--m_gnb-->
        </div>
      </div>
    </div>
</header><!--m_hd-->

<script>
    // #lang-nav 요소 가져오기
const langNav = document.getElementById('lang-nav');

// 클릭 이벤트 리스너 추가
langNav.addEventListener('click', function () {
    // #lang-nav의 클래스 토글
    langNav.classList.toggle('clicked');
});
function toggleMenu() {
    var menu = document.querySelector('.all-menu');
    menu.classList.toggle('open');
    var lock = document.querySelector('html');
    lock.classList.toggle('scrollLock');
  }
</script>

<?php if($bo_table=="faq") {?>
<div class="wrap sub01"><div class="top">자주하는 질문</div></div>
<?php } elseif($bo_table=="qa") {?>
<div class="wrap sub01"><div class="top">온라인 상담</div></div>	
<?php } elseif($bo_table=="notice") {?>
<div class="wrap sub01"><div class="top">공지사항</div></div>	
<?php } elseif($bo_table=="gallery") {?>
<div class="wrap sub01"><div class="top">디딤돌 갤러리</div></div>	
<?php } elseif($bo_table=="A_1") {?>
<div class="wrap sub05"><div class="top">후원 참여하기</div></div>	
<?php } elseif($bo_table=="B_1") {?>
<div class="wrap sub05"><div class="top">자원봉사 참여하기</div></div>	
<?php } ?>