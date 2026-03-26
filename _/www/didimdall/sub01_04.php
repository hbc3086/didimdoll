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

<div class="wrap sub01" id="sub0104">
    <div class="top">구세군 디딤돌
    </div>
    <div class="sub_menu">
        <a href="sub01_01.php"><p>인사말</p></a>
        <a href="sub01_02.php"><p>디딤돌 소개</p></a>
        <a href="sub01_03.php"><p>시설사진</p></a>
        <a href="sub01_04.php" class="slct"><p>오시는 길</p></a>
    </div>
    <div class="container">
        <div class="section">
            <div class="map pc">
                <!-- * 카카오맵 - 지도퍼가기 -->
                <!-- 1. 지도 노드 -->
                <div id="daumRoughmapContainer1719219722424" class="root_daum_roughmap root_daum_roughmap_landing"></div>

                <!--
                    2. 설치 스크립트
                    * 지도 퍼가기 서비스를 2개 이상 넣을 경우, 설치 스크립트는 하나만 삽입합니다.
                -->
                <script charset="UTF-8" class="daum_roughmap_loader_script" src="https://ssl.daumcdn.net/dmaps/map_js_init/roughmapLoader.js"></script>

                <!-- 3. 실행 스크립트 -->
                <script charset="UTF-8">
                    new daum.roughmap.Lander({
                        "timestamp" : "1719219722424",
                        "key" : "2jsct",
                        "mapWidth" : "1410",
                        "mapHeight" : "400"
                    }).render();
                </script>
                <p>서울특별시 종로구 평창동 164번지 자유빌라 302호</p>
            </div>
            <div class="map tablet">
                <!-- * 카카오맵 - 지도퍼가기 -->
                <!-- 1. 지도 노드 -->
                <div id="daumRoughmapContainer1719301714188" class="root_daum_roughmap root_daum_roughmap_landing"></div>

                <!--
                    2. 설치 스크립트
                    * 지도 퍼가기 서비스를 2개 이상 넣을 경우, 설치 스크립트는 하나만 삽입합니다.
                -->
                <script charset="UTF-8" class="daum_roughmap_loader_script" src="https://ssl.daumcdn.net/dmaps/map_js_init/roughmapLoader.js"></script>

                <!-- 3. 실행 스크립트 -->
                <script charset="UTF-8">
                    new daum.roughmap.Lander({
                        "timestamp" : "1719301714188",
                        "key" : "2jsrg",
                        "mapWidth" : "600",
                        "mapHeight" : "400"
                    }).render();
                </script>
                <p>서울특별시 종로구 평창동 164번지 자유빌라 302호</p>
            </div>
            <div class="map mobile">
                <!-- * 카카오맵 - 지도퍼가기 -->
                <!-- 1. 지도 노드 -->
                <div id="daumRoughmapContainer1719385737703" class="root_daum_roughmap root_daum_roughmap_landing"></div>

                <!--
                    2. 설치 스크립트
                    * 지도 퍼가기 서비스를 2개 이상 넣을 경우, 설치 스크립트는 하나만 삽입합니다.
                -->
                <script charset="UTF-8" class="daum_roughmap_loader_script" src="https://ssl.daumcdn.net/dmaps/map_js_init/roughmapLoader.js"></script>

                <!-- 3. 실행 스크립트 -->
                <script charset="UTF-8">
                    new daum.roughmap.Lander({
                        "timestamp" : "1719385737703",
                        "key" : "2jtcq",
                        "mapWidth" : "300",
                        "mapHeight" : "300"
                    }).render();
                </script>
                <p>서울특별시 종로구 평창동 164번지 자유빌라 302호</p>
            </div>
            <div class="way">
                <div class="content">
                    <div class="button btn_r">지하철 이용시</div>
                    <div class="text">
                        <img src="<?php echo G5_IMG_URL; ?>/sub0104_subway.png" alt="">
                        <p><span>3호선 경복궁역</span>에서 하차하여 <span>3번 출구</span>로 나와 직진<br>
                        버스정류장에서 <span>1020, 1711</span>번 타고<br>
                        예능교회에서 하차 후 200M</p>
                    </div>
                </div>
                <div class="content">
                    <div class="button btn_r">버스 이용시</div>
                    <div class="text">
                        <img src="<?php echo G5_IMG_URL; ?>/sub0104_bus.png" alt="">
                        <p><span>153, 1020, 1711, 7211, 110A, 110B</span><br>
                        평창동주민센터 또는 예능교회에서 하차 후 200M</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<?php
include_once(G5_PATH.'/tail.php');