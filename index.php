<?php
session_start();

$json_file = 'data/links.json';
if (!file_exists('data')) mkdir('data', 0777, true);
if (!file_exists('logs')) mkdir('logs', 0777, true);

if (!file_exists($json_file)) {
    $initial = [
        "categories" => [
            ["id"=>1,"name"=>"성인 야동","icon"=>"🔥","links"=>[
                ["rank"=>1,"site_name"=>"야동코리아","url"=>"https://www.yako03.com/","desc"=>"한국야동·BJ 최신 콘텐츠","status"=>"normal"],
                ["rank"=>2,"site_name"=>"Pornhub","url"=>"https://www.pornhub.com/","desc"=>"세계 최대 야동 플랫폼","status"=>"normal"],
                ["rank"=>3,"site_name"=>"XVideos","url"=>"https://www.xvideos.com/","desc"=>"빠른 로딩 무료 야동","status"=>"normal"],
                ["rank"=>4,"site_name"=>"SpankBang","url"=>"https://spankbang.com/","desc"=>"4K 고화질 야동 전문","status"=>"normal"],
                ["rank"=>5,"site_name"=>"야동티비","url"=>"https://yadongtv86.com/","desc"=>"한국 야동 대량 아카이브","status"=>"normal"],
                ["rank"=>6,"site_name"=>"av19","url"=>"https://av19.to/","desc"=>"고품질 AV·해외 야동","status"=>"normal"],
                ["rank"=>7,"site_name"=>"XHamster","url"=>"https://xhamster.com/","desc"=>"아마추어·고화질 콘텐츠","status"=>"normal"],
                ["rank"=>8,"site_name"=>"헬븐넷","url"=>"https://hellven.net/","desc"=>"한국 성인물 공유","status"=>"normal"],
                ["rank"=>9,"site_name"=>"야동레드","url"=>"https://yako.online/","desc"=>"고화질 한국야동","status"=>"normal"],
                ["rank"=>10,"site_name"=>"19다모아","url"=>"https://www.19damoa.org/","desc"=>"야동·유흥 종합","status"=>"normal"]
            ]],
            ["id"=>2,"name"=>"유흥 / 오피","icon"=>"💋","links"=>[
                ["rank"=>1,"site_name"=>"오피뷰","url"=>"https://opview.net/","desc"=>"전국 오피·키스방 정보","status"=>"normal"],
                ["rank"=>2,"site_name"=>"밤의민족","url"=>"https://bamminjok.com/","desc"=>"유흥 업소 후기 실시간","status"=>"warning"],
                ["rank"=>3,"site_name"=>"오피가이드","url"=>"https://opguide.kr/","desc"=>"오피 전문 순위 가이드","status"=>"normal"],
                ["rank"=>4,"site_name"=>"오피스타","url"=>"https://opstar.net/","desc"=>"오피·건마 최신 정보","status"=>"normal"],
                ["rank"=>5,"site_name"=>"부달","url"=>"https://budal.net/","desc"=>"부산 중심 유흥 정보","status"=>"normal"],
                ["rank"=>6,"site_name"=>"오피아트","url"=>"https://opart.net/","desc"=>"고급 오피·안마","status"=>"normal"],
                ["rank"=>7,"site_name"=>"아이러브밤","url"=>"https://ilovebam.net/","desc"=>"알밤 유흥 종합","status"=>"normal"],
                ["rank"=>8,"site_name"=>"대밤","url"=>"https://daebam.net/","desc"=>"대형 유흥 정보","status"=>"normal"],
                ["rank"=>9,"site_name"=>"오피나라","url"=>"https://opnara.net/","desc"=>"전국 오피·룸살롱","status"=>"normal"],
                ["rank"=>10,"site_name"=>"헬로밤","url"=>"https://hellobam.com/","desc"=>"유흥 실시간 업데이트","status"=>"normal"]
            ]],
            ["id"=>3,"name"=>"스포츠 중계","icon"=>"⚽","links"=>[
                ["rank"=>1,"site_name"=>"스피드티비","url"=>"https://speedtv.app/","desc"=>"축구·야구·농구 실시간 중계","status"=>"normal"],
                ["rank"=>2,"site_name"=>"아톰티비","url"=>"https://www.attv24.com/","desc"=>"해외축구·NBA 전문","status"=>"normal"],
                ["rank"=>3,"site_name"=>"헐크티비","url"=>"https://www.hulk24.com/","desc"=>"전 종목 고화질 중계","status"=>"normal"],
                ["rank"=>4,"site_name"=>"로얄티비","url"=>"https://royaltv01.com/","desc"=>"EPL·챔스 중계","status"=>"normal"],
                ["rank"=>5,"site_name"=>"벳모아티비","url"=>"https://betmoa.tv/","desc"=>"스포츠 중계 + 분석","status"=>"normal"],
                ["rank"=>6,"site_name"=>"빠른티비","url"=>"https://ppantv.com/","desc"=>"빠른 로딩 중계","status"=>"normal"],
                ["rank"=>7,"site_name"=>"지킴이티비","url"=>"https://jikimtv.com/","desc"=>"안정적 스포츠 중계","status"=>"normal"],
                ["rank"=>8,"site_name"=>"넥스트티비","url"=>"https://nexttv.app/","desc"=>"최신 해외 스포츠","status"=>"normal"],
                ["rank"=>9,"site_name"=>"스포츠티비24","url"=>"https://sportstv24.com/","desc"=>"다양한 종목 중계","status"=>"normal"],
                ["rank"=>10,"site_name"=>"타이거티비","url"=>"https://tigertv.app/","desc"=>"고화질 생중계","status"=>"normal"]
            ]],
            ["id"=>4,"name"=>"도박 / 토토","icon"=>"🎰","links"=>[
                ["rank"=>1,"site_name"=>"마닐라벳","url"=>"https://manilabett.com/","desc"=>"메이저 토토 + 카지노","status"=>"normal"],
                ["rank"=>2,"site_name"=>"네라벳","url"=>"https://nerabet.com/","desc"=>"안전 토토 놀이터","status"=>"normal"],
                ["rank"=>3,"site_name"=>"대왕카지노","url"=>"https://daewangcasino.com/","desc"=>"토토 + 카지노 대형","status"=>"warning"],
                ["rank"=>4,"site_name"=>"유로88","url"=>"https://euro88.com/","desc"=>"카지노·토토 한국어 지원","status"=>"normal"],
                ["rank"=>5,"site_name"=>"럭키비키카지노","url"=>"https://luckybiki.com/","desc"=>"보너스 강한 토토","status"=>"normal"],
                ["rank"=>6,"site_name"=>"원탑벳","url"=>"https://1topbet.com/","desc"=>"메이저 토토사이트","status"=>"normal"],
                ["rank"=>7,"site_name"=>"이지벳","url"=>"https://easybet.com/","desc"=>"페이백 좋은 토토","status"=>"normal"],
                ["rank"=>8,"site_name"=>"위고88","url"=>"https://wego88.com/","desc"=>"스포츠 베팅 전문","status"=>"normal"],
                ["rank"=>9,"site_name"=>"1XBET","url"=>"https://1xbet.com/","desc"=>"국제 토토 높은 배당률","status"=>"normal"],
                ["rank"=>10,"site_name"=>"벳센스","url"=>"https://bet-sense.com/","desc"=>"안정적인 메이저 토토","status"=>"normal"]
            ]],
            ["id"=>5,"name"=>"드라마 다시보기","icon"=>"📺","links"=>[
                ["rank"=>1,"site_name"=>"티비위키","url"=>"https://tiviwiki.com/","desc"=>"최신 드라마·예능 다시보기","status"=>"normal"],
                ["rank"=>2,"site_name"=>"티비몬","url"=>"https://tvmon.net/","desc"=>"빠른 드라마 업데이트","status"=>"normal"],
                ["rank"=>3,"site_name"=>"티비착","url"=>"https://tvchak.com/","desc"=>"드라마 다시보기 전문","status"=>"normal"],
                ["rank"=>4,"site_name"=>"티비나무","url"=>"https://tvnamu.net/","desc"=>"고화질 드라마·예능","status"=>"normal"],
                ["rank"=>5,"site_name"=>"무비위키","url"=>"https://moviewiki.net/","desc"=>"영화·드라마 종합","status"=>"normal"],
                ["rank"=>6,"site_name"=>"드라마코리아","url"=>"https://dramakorea.net/","desc"=>"한국 드라마 전문","status"=>"normal"],
                ["rank"=>7,"site_name"=>"티비하이","url"=>"https://tvhigh.net/","desc"=>"고화질 스트리밍","status"=>"normal"],
                ["rank"=>8,"site_name"=>"코티비씨","url"=>"https://m79.kotbc2.com/","desc"=>"최신 드라마·예능","status"=>"normal"],
                ["rank"=>9,"site_name"=>"도토리TV","url"=>"https://dotori.tv/","desc"=>"빠른 업로드 다시보기","status"=>"normal"],
                ["rank"=>10,"site_name"=>"온디맨드코리아","url"=>"https://www.ondemandkorea.com/","desc"=>"합법 한국 드라마","status"=>"normal"]
            ]],
            ["id"=>6,"name"=>"웹툰","icon"=>"📖","links"=>[
                ["rank"=>1,"site_name"=>"뉴토끼","url"=>"https://newtoki.com/","desc"=>"최신 웹툰 빠른 업데이트","status"=>"normal"],
                ["rank"=>2,"site_name"=>"툰코","url"=>"https://toonkor.com/","desc"=>"깔끔한 UI 무료 웹툰","status"=>"normal"],
                ["rank"=>3,"site_name"=>"블랙툰","url"=>"https://blacktoon.com/","desc"=>"성인 웹툰 전문","status"=>"normal"],
                ["rank"=>4,"site_name"=>"조아툰","url"=>"https://xn--he5b11d80l.kr/","desc"=>"무료·성인웹툰 종합","status"=>"normal"],
                ["rank"=>5,"site_name"=>"탑툰","url"=>"https://toptoon.net/","desc"=>"성인 웹툰 1위","status"=>"normal"],
                ["rank"=>6,"site_name"=>"꿀웹툰","url"=>"https://kkultoon.com/","desc"=>"인기 웹툰 모음","status"=>"normal"],
                ["rank"=>7,"site_name"=>"마나토끼","url"=>"https://manatoki.com/","desc"=>"망가·웹툰 번역","status"=>"normal"],
                ["rank"=>8,"site_name"=>"무툰","url"=>"https://mootoon.net/","desc"=>"무료 만화·웹툰","status"=>"normal"],
                ["rank"=>9,"site_name"=>"애니툰","url"=>"https://anitoon.net/","desc"=>"애니·웹툰 혼합","status"=>"normal"],
                ["rank"=>10,"site_name"=>"큐툰","url"=>"https://qtoon.net/","desc"=>"다양한 장르 웹툰","status"=>"normal"]
            ]]
        ]
    ];
    file_put_contents($json_file, json_encode($initial, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}

$data = json_decode(file_get_contents($json_file), true);

// 관리자 로그인 처리
if (isset($_POST['admin_login'])) {
    if ($_POST['password'] === '시우123') {
        $_SESSION['admin'] = true;
    } else {
        $error = "비밀번호가 틀렸습니다.";
    }
}

// 로그아웃
if (isset($_GET['logout'])) {
    unset($_SESSION['admin']);
    header("Location: index.php");
    exit;
}

// 링크 저장 처리 (관리자 모드)
if (isset($_POST['save_links']) && isset($_SESSION['admin'])) {
    $new_data = json_decode($_POST['data'], true);
    if ($new_data) {
        file_put_contents($json_file, json_encode($new_data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        $data = $new_data;
        $success = "링크가 성공적으로 저장되었습니다.";
    }
}

// 접속 로그 기록
if (isset($_POST['log_site'])) {
    $logFile = 'logs/access.log';
    $ip = $_SERVER['REMOTE_ADDR'];
    $time = date('Y-m-d H:i:s');
    $site = $_POST['site_name'] ?? 'Unknown';
    $url = $_POST['url'] ?? '';
    $line = "[{$time}] IP: {$ip} | 사이트: {$site} | URL: {$url}\n";
    file_put_contents($logFile, $line, FILE_APPEND);
}
?>

<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>리모드 발렌타인</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body { background: linear-gradient(135deg, #1a0f1f, #2d0b1f); color:#fff; overflow-x:hidden; }
        .bg-animation { position:fixed; top:0; left:0; width:100%; height:100%; background:radial-gradient(circle at 20% 30%, rgba(236,72,153,0.18) 0%, transparent 50%), radial-gradient(circle at 80% 70%, rgba(168,85,247,0.15) 0%, transparent 50%); background-size:250% 250%; animation:moveBg 30s ease infinite; z-index:-1; }
        @keyframes moveBg { 0%{background-position:0% 50%} 50%{background-position:100% 50%} 100%{background-position:0% 50%} }
        .neon-pink { text-shadow: 0 0 25px #ec4899, 0 0 50px #ec4899; }
        .banner { background: linear-gradient(90deg, #7e22ce, #ec4899, #7e22ce); background-size:200% 100%; animation:bannerMove 10s linear infinite; cursor:pointer; }
        @keyframes bannerMove { 0%{background-position:0% 50%} 100%{background-position:200% 50%} }
        .card { transition:all 0.3s ease; }
        .card:hover { transform:translateY(-8px); box-shadow:0 0 30px rgba(236,72,153,0.7); }
    </style>
</head>
<body class="min-h-screen relative">
    <div class="bg-animation"></div>

    <div id="banner" class="banner text-white py-4 text-center font-bold text-xl tracking-widest shadow-lg select-none" ondblclick="showLoginModal()">
        💕 리모드 발렌타인 💕 차단된 사이트를 지금 바로 리모드하세요! <span class="text-yellow-300">실시간 업데이트 중 ♥</span>
    </div>

    <div class="container mx-auto px-4 py-12 relative z-10">
        <div class="text-center mb-14">
            <h1 class="text-7xl font-bold neon-pink mb-4">리모드 발렌타인</h1>
            <p class="text-pink-300 text-2xl">차단당한 그 주소, 지금 바로 리모드해서 들어가세요 💕</p>
        </div>

        <?php if (isset($_SESSION['admin'])): ?>
        <div class="bg-zinc-900 border border-pink-500 p-6 rounded-3xl mb-10">
            <div class="flex justify-between items-center">
                <h2 class="text-2xl font-bold text-pink-400">관리자 모드 활성화</h2>
                <a href="?logout=1" class="bg-red-600 hover:bg-red-500 px-6 py-2 rounded-xl text-sm">로그아웃</a>
            </div>
            <p class="text-sm text-gray-400 mt-2">링크를 수정한 후 아래 [저장하기] 버튼을 눌러주세요.</p>
        </div>
        <?php endif; ?>

        <!-- 검색 -->
        <div class="max-w-2xl mx-auto mb-12">
            <input type="text" id="searchInput" class="w-full px-8 py-5 bg-zinc-900 border-2 border-pink-600 rounded-full text-lg focus:outline-none" placeholder="사이트명 검색...">
        </div>

        <form id="linksForm" method="POST">
            <input type="hidden" name="save_links" value="1">
            <input type="hidden" name="data" id="jsonData">

            <?php foreach ($data['categories'] as $catIndex => $cat): ?>
                <div class="mb-16">
                    <h2 class="text-4xl font-bold mb-8 flex items-center gap-4 border-b border-pink-900 pb-4">
                        <span class="text-5xl"><?= htmlspecialchars($cat['icon']) ?></span> 
                        <?= htmlspecialchars($cat['name']) ?>
                    </h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        <?php foreach ($cat['links'] as $linkIndex => $link): 
                            $statusClass = ($link['status'] ?? 'normal') === 'normal' ? 'text-emerald-400' : 'text-amber-400';
                        ?>
                            <div class="card bg-zinc-900/90 border border-zinc-700 hover:border-pink-500 p-6 rounded-3xl">
                                <div class="flex items-center justify-between mb-3">
                                    <div class="flex items-center gap-3">
                                        <span class="text-2xl font-bold text-pink-400 w-8"><?= $link['rank'] ?></span>
                                        <input type="text" value="<?= htmlspecialchars($link['site_name']) ?>" 
                                               class="bg-transparent font-bold text-xl focus:outline-none w-full" 
                                               onchange="updateData()">
                                    </div>
                                    <span class="<?= $statusClass ?> text-3xl">●</span>
                                </div>
                                <input type="text" value="<?= htmlspecialchars($link['url']) ?>" 
                                       class="bg-transparent text-blue-400 text-sm w-full mb-2 focus:outline-none" 
                                       onchange="updateData()">
                                <input type="text" value="<?= htmlspecialchars($link['desc'] ?? '') ?>" 
                                       class="bg-transparent text-gray-400 text-sm w-full focus:outline-none" 
                                       onchange="updateData()">
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>

            <?php if (isset($_SESSION['admin'])): ?>
                <div class="text-center mt-12">
                    <button type="button" onclick="saveLinks()" 
                            class="bg-pink-600 hover:bg-pink-500 px-12 py-5 rounded-2xl text-xl font-bold">
                        링크 저장하기
                    </button>
                </div>
            <?php endif; ?>
        </form>
    </div>

    <!-- 관리자 로그인 모달 -->
    <div id="loginModal" class="hidden fixed inset-0 bg-black/70 flex items-center justify-center z-50">
        <div class="bg-zinc-900 p-8 rounded-3xl w-96">
            <h3 class="text-2xl font-bold text-pink-400 mb-6 text-center">관리자 로그인</h3>
            <?php if (isset($error)): ?>
                <p class="text-red-500 text-center mb-4"><?= $error ?></p>
            <?php endif; ?>
            <form method="POST">
                <input type="password" name="password" id="adminPass" placeholder="비밀번호 입력" 
                       class="w-full px-5 py-4 bg-black border border-pink-600 rounded-2xl text-white mb-4 text-center text-lg">
                <button type="submit" name="admin_login" 
                        class="w-full py-4 bg-pink-600 hover:bg-pink-500 rounded-2xl font-bold text-lg">로그인</button>
            </form>
            <button onclick="hideLoginModal()" class="mt-4 text-gray-400 text-sm w-full">취소</button>
        </div>
    </div>

    <script>
        function showLoginModal() {
            document.getElementById('loginModal').classList.remove('hidden');
        }
        function hideLoginModal() {
            document.getElementById('loginModal').classList.add('hidden');
        }

        function updateData() {
            // 실시간으로 폼 데이터 반영 (관리자 모드일 때만)
        }

        function saveLinks() {
            const form = document.getElementById('linksForm');
            const dataInput = document.getElementById('jsonData');
            dataInput.value = JSON.stringify(<?= json_encode($data) ?>);
            form.submit();
        }

        function logAccess(siteName, url) {
            fetch('index.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                body: `log_site=1&site_name=${encodeURIComponent(siteName)}&url=${encodeURIComponent(url)}`
            });
        }

        document.getElementById('searchInput').addEventListener('keyup', function() {
            const term = this.value.toLowerCase();
            document.querySelectorAll('.card').forEach(card => {
                card.style.display = card.textContent.toLowerCase().includes(term) ? 'block' : 'none';
            });
        });
    </script>
</body>
</html>
