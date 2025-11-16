<?php
session_start();
$isAdmin = isset($_SESSION['history_admin']);
if (isset($_POST['pass']) && $_POST['pass'] === 'bagul2025') {
    $_SESSION['history_admin'] = true;
    header('Location: ?edit=1'); exit;
}
if (isset($_GET['logout'])) { unset($_SESSION['history_admin']); header('Location: .'); exit; }
if ($isAdmin && isset($_POST['save'])) {
    file_put_contents('history_data.php', '<?php $pages = ' . var_export($_POST['pages'], true) . '; ?>');
    header('Location: ?saved=1'); exit;
}
if (file_exists('history_data.php')) include 'history_data.php';
else $pages = [
    ['title'=>'Центральный районный народный суд г. Читы',
     'text'=>'20 декабря 1960 года — официальная дата рождения суда. В соответствии с Основами законодательства о судоустройстве СССР, принятыми в декабре 1958 года, участковая система народных судов была упразднена. Народные суды 1-го, 2-го и 3-го участков Центрального района г. Читы объединены в единый Центральный районный народный суд. С этого момента началось летоисчисление нашего суда.',
     'photos'=>['page1-document.jpg'],
     'captions'=>['Приказ № 100 от 20 декабря 1960 года о создании Центрального районного народного суда г. Читы']],
    ['title'=>'Первые судьи',
     'text'=>'Выборы первых судей Центрального районного народного суда г. Читы состоялись 18 декабря 1960 года, а первым председателем стала народный судья А.П. Жукова. Вместе с нею народными судьями были избраны Э. Н. Лесная и А.И. Желтышева. В 1964 году народным судьёй был избран П.А. Каширин, а в 1965 – В.И. Власова. По штатному расписанию на начало 1971 года в Центральном районном суде работали: председатель суда М.Л. Гительман, судьи В.И. Власова и П.А. Каширин. В дальнейшем в суде работали Ф.В. Измайлов, Н.Г. Григорьева, Р.П. Ёлхина, А.А. Куклин, П.П. Облог.',
     'photos'=>['page2-zhukova.jpg','page2-gitelman.jpg','page2-group.jpg'],
     'captions'=>['Жукова Антонина Павловна','Гительман Михаил Лейвикович','Коллектив суда, 1971 год']],
    ['title'=>'Рост состава',
     'text'=>'В 1982 году суд стал пятисоставным, в 1986 году – шестисоставным, ещё через два года – семисоставным. По данным на январь 1988 года в штат суда входили судьи: И.В. Рудковский, Г.В. Гордеева, Ю.И. Ильющенко, В.П. Старостина, Л.П. Вокина, Л.А. Лисафьина, Н.М. Мирсанова. В 1990 году судейский состав полностью обновился: председателем суда была назначена М.К. Истомина, судьями – Е.В. Подперигора, А.А. Антипенко, И.В. Марактаева, Н.С. Пермякова, В.Н. Новиков.',
     'photos'=>['page3-1990.jpg','page3-2007.jpg'],
     'captions'=>['Коллектив суда при Рудковском И.В., 1990 год','Коллектив суда при Новикове В.Н., 2007 год']],
    ['title'=>'Новое здание',
     'text'=>'К началу 1990-х годов старое здание суда по улице Забайкальского Рабочего, 80, построенное ещё в довоенные годы, полностью исчерпало свой ресурс. Оно было признано не подлежащим капитальному ремонту. В 1991 году противопожарная служба неоднократно выносила предписания о запрете эксплуатации из-за грубых нарушений норм безопасности: ветхие перекрытия, отсутствие эвакуационных выходов, устаревшая электропроводка. Вопрос о строительстве нового здания для суда поднимался на протяжении десятков лет, но так и оставался нерешённым. Однако в сентябре 1991 года, в период перестройки и смены политической системы, здание бывшего Дома политического просвещения КПСС по улице Бутина, 39 (позже — № 41), было передано Центральному районному народному суду г. Читы. Это стало настоящим спасением для коллектива: просторные залы, высокие потолки, центральное отопление и, главное, — безопасность для сотрудников и посетителей. Переезд состоялся в кратчайшие сроки. Новое помещение позволило не только улучшить условия работы, но и расширить штат, организовать архив и создать первые специализированные судебные участки.',
     'photos'=>['page4-old.jpg','page4-butina.jpg'],
     'captions'=>['Здание суда на ул. Забайкальского Рабочего, 80','Здание на ул. Бутина, 41 — бывший Дом политпросвещения КПСС']],
    ['title'=>'Трагедия 27 января 1994',
     'text'=>'В 1992 году заместителем председателя суда была назначена Валерия Ивановна Зарубина — человек, отдавший более 40 лет служению правосудию в судебных органах Читинской области. Она была удостоена высокого звания «Заслуженный юрист РСФСР» и пользовалась непререкаемым авторитетом среди коллег и жителей города. Но 1994 год стал чёрной датой в истории суда. 27 января жизнь Валерии Ивановны трагически оборвалась — она была расстреляна наёмным убийцей прямо на пороге своего дома. Мотивом стало её непреклонное исполнение служебного долга. Это убийство потрясло не только коллектив суда, но и всё российское судейское сообщество. Оно стало символом опасности, с которой сталкиваются судьи, отстаивая закон и справедливость. Спустя шесть лет, 24 мая 2000 года, в здании суда была торжественно открыта мемориальная доска в память о В.И. Зарубиной. Она и по сей день напоминает о цене чести и долга.',
     'photos'=>['page5-doska.jpg'],
     'captions'=>['Мемориальная доска в память о В.И. Зарубиной, открыта 24 мая 2000 года']],
    ['title'=>'Реконструция суда',
     'text'=>'С 1994 года Центральный районный народный суд г. Читы стал именоваться Центральным районным судом г. Читы.
    В 1998 году с созданием Управления Судебного департамента в Читинской области произошли значительные изменения в финансировании суда, снабжении материально-техническими средствами, улучшении условий труда.
    Поскольку здание бывшего Дома политпросвещения КПСС, расположенное по ул. Бутина, 41, ныне занимаемое судом, не было предназначено для осуществления правосудия, внутренние помещения суда неоднократно подвергались реконструкции. В частности, в 2001 году помещение большого актового зала было разделено на два этажа (второй и третий этажи), на которых разместили шесть залов судебных заседаний.'],
    ['title'=>'Музей',
     'text'=>'13 ноября 2002 года в помещении цокольного этажа Центрального районного суда г. Читы силами Управления Судебного департамента в Читинской области был открыт музей истории судебной системы Забайкалья. Большую помощь в наполнении экспонатами оказали многие районные суды. В становлении музея оказывал содействие Совет судей Читинской области. К сожалению, в связи с нехваткой служебной площади в суде музей был расформирован, и на его месте в 2015 году появилось конвойное помещение.',
     'photos'=>['page7-museum.jpg'],
     'captions'=>['Музей истории судебной системы Забайкалья, 2002 год']],
    ['title'=>'Первые присяжные',
     'text'=>'17 апреля 2003 года состоялось первое в истории Читинской области судебное заседание с участием присяжных заседателей. В связи с отсутствием в Читинском областном суде зала для рассмотрения таких дел, было принято решение провести судебный процесс в помещении Центрального районного суда г. Читы. Дело рассматривала судья Читинского областного суда Л.А. Калашникова.',
     'photos'=>['page8-zal1.jpg','page8-zal2.jpg'],
     'captions'=>['Зал судебного заседания','Присяжные заседатели']],
    ['title'=>'Численность суда',
     'text'=>'Год от года в связи с увеличением судебной нагрузки число судей продолжало возрастать, и судейский корпус был организационно разделен на гражданскую и уголовную коллегии, были введены должности заместителей председателя суда по гражданским и уголовным делам.
         В 2006 году в Центральном районном суде г. Читы отправляли правосудие 24 судьи. Сегодня штатная численность суда составляет 126 человек, включая 27 судей. Центральный районный суд г. Читы является самым многосоставным районным судом в Забайкальском крае.',
     'photos'=>['page9-judges.jpg','page9-general_photo.jpg'],
     'captions'=>['Судьи Центрального районного суда г. Читы','Общий коллектив суда']],
    ['title'=>'Звания и награды',
     'text'=>'В разное время судьями Читинского областного суда и Забайкальского краевого суда стали многие работавшие ранее судьями в Центральном районном суде г. Читы. Многие получили назначение в арбитражные и другие суды.
        Немало судей, работавших в Центральном районном суде г. Читы, за свой нелегкий и добросовестный труд были удостоены высоких государственных наград, в частности, почётного звания «Заслуженный юрист РСФСР» и «Заслуженный юрист РФ»: М.Л. Гительман, В.И. Зарубина, Р.П. Ёлхина, А.П. Жукова, А.А Куклин, Л.Н. Матюхина. Звания «Заслуженный юрист Читинской области» удостоены: Г.В. Гордеева, В.А. Гурулева, Ю.И. Ильющенко, Т.И. Красноярова, В.А. Лиханова, Л.Н. Матюхина, В.Н. Новиков, Т.П. Страмилова.',
     'photos'=>['page10-1.jpg','page10-2.jpg'],
     'captions'=>['Заслуженные юристы РСФСР и РФ','Заслуженные юристы Читинской области']],
    ['title'=>'Лучший суд Забайкальского края',
     'text'=>'По итогам работы за 2000 год и 2003 год Центральный районный суд г. Читы был признан лучшим судом Читинской области. В 2019 г. коллектив вновь стал победителем общественного смотра-конкурса на звание «Лучший суд Забайкальского края, имеющий в составе свыше 4-х судей», а председатель суда В.В. Горюнов, возглавляющий суд с 2018 года, признан победителем в номинации «Лучший судья, специализирующийся на рассмотрении уголовных дел». В 2021 г. В.В. Горюнов награжден знаком отличия 2 степени «За усердие».',
     'photos'=>['page11-Gorunov.jpg'],
     'captions'=>['Горюнов Владимир Владимирович, председатель суда']],
    ['title'=>'Новое здание',
     'text'=>'Знаковым событием последних лет в жизни суда стал переезд в 2019 году гражданской и административной коллегий в отдельное помещение по ул. Костюшко-Григоровича, 4. Передислокация части коллектива позволила дополнительно организовать ещё три зала судебных заседаний для рассмотрения уголовных дел.',
     'photos'=>['page12-kostushko.jpg'],
     'captions'=>['Новое здание суда по ул. Костюшко-Григоровича, 4']],
    ['title'=>'60 лет',
     'text'=>'В 2020 году суд отметил своё 60-летие со дня основания.']
];
?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>История суда — Книга времени</title>
  <style>
    :root{--bagul:#9D2E5C;--gold:#D4A017;--paper:#fdf6e8;--shadow:#00000033}
    *{margin:0;padding:0;box-sizing:border-box}
    body,html{height:100vh;overflow:hidden;background:linear-gradient(135deg,var(--bagul),#C45A7A);font-family:Georgia,serif;color:#333}
    .book{position:fixed;inset:0;display:flex;align-items:center;justify-content:center;background:linear-gradient(135deg,#f8e6f0,#E6A0B8)}
    #book{width:96%;max-width:1320px;height:96vh;box-shadow:0 0 100px #00000050;border-radius:38px;overflow:hidden;position:relative;background:#fff}
    .page-container{position:absolute;width:100%;height:100%;top:0;left:0;visibility:hidden;opacity:0;transition:opacity .4s;pointer-events:none}
    .page-container.visible{visibility:visible;opacity:1;pointer-events:auto}
    .page{background:var(--paper);height:100%;border-radius:12px;position:relative;box-shadow:0 20px 60px var(--shadow);overflow:hidden;padding:35px 50px;display:flex;flex-direction:column}
    .judges-title{font-size:2.7rem;font-weight:700;color:var(--gold);text-align:center;text-shadow:0 3px 10px rgba(0,0,0,0.4);margin-bottom:20px}
    .judges-center{flex:1;display:flex;flex-direction:column;align-items:center;justify-content:flex-start;gap:16px;max-width:100%}

    /* ЕДИНЫЙ СТИЛЬ ФОТО — ДЛЯ ВСЕХ СТРАНИЦ */
    .photo-block{
        padding:0;
        border-radius:16px;
        box-shadow:0 20px 50px rgba(0,0,0,0.45);
        cursor:zoom-in;
        transition:transform .3s;
        overflow:hidden;
        width:100%;
        max-width:460px;
        display:flex;
        flex-direction:column;
        align-items:center;
    }
    .photo-block:hover{transform:translateY(-6px)}
    .photo-block img{
        width:100%;
        max-height:350px;
        object-fit:contain;
        border-radius:12px;
        display:block;
        border:none !important;
    }
    .photo-caption{
        text-align:center;
        margin-top:8px;
        font-weight:bold;
        font-size:1.05rem;
        color:#333;
        line-height:1.3;
        font-family:'Times New Roman',serif;
        padding:0 8px;
    }
    .photo-pair{
        display:flex;
        gap:16px;
        justify-content:center;
        flex-wrap:wrap;
        margin-top:16px;
        width:100%;
    }
    .photo-block.single{
        max-width:680px;
    }

    /* 1-я страница — фото в общем стиле, но расположение как было */
    .first-page{padding:35px 50px;display:flex;flex-direction:column;height:100%;justify-content:space-between}
    .main-title{font-size:3.6rem;font-weight:700;color:var(--gold);text-align:center;line-height:1.1;letter-spacing:2px;text-shadow:0 6px 20px rgba(0,0,0,0.5);padding:10px 0}
    .bottom-section{display:flex;gap:35px;align-items:center;flex:1;padding:10px 0}
    .bottom-text{flex:1;font-size:1.3rem;line-height:1.9;text-align:justify}
    .first-photo-block{flex:0 0 44%;max-width:500px}

    /* 2-я страница */
    .judges-main{display:flex;gap:30px;align-items:flex-start;flex-wrap:wrap;justify-content:center;width:100%;max-width:1180px}
    .judges-text{flex:1 1 520px;font-size:1.25rem;line-height:1.9;text-align:justify;max-width:680px}
    .group-photo{flex:0 0 340px;padding:0;border-radius:16px;box-shadow:0 20px 50px rgba(0,0,0,0.45);cursor:zoom-in;transition:transform .3s;overflow:hidden}
    .group-photo:hover{transform:translateY(-6px)}
    .group-photo img{width:100%;max-height:350px;object-fit:contain;border-radius:12px;display:block}
    .bottom-portraits{display:flex;gap:18px;justify-content:center;width:100%;flex-wrap:wrap}
    .portrait-card{padding:0;border-radius:12px;box-shadow:0 16px 40px rgba(0,0,0,0.4);cursor:zoom-in;transition:transform .3s;width:48%;max-width:380px;overflow:hidden}
    .portrait-card:hover{transform:translateY(-5px)}
    .portrait-card img{width:100%;height:230px;object-fit:cover;border-radius:8px;display:block}

    .judges-text-wide{width:100%;max-width:1080px;font-size:1.26rem;line-height:1.75;text-align:justify;margin:0 auto;padding:0 15px}

    /* ВИДЕО */
    .video-wrapper{width:100%;max-width:780px;margin:20px auto 0;padding:0 15px}
    .video-frame{width:100%;height:440px;border:12px solid #fff;border-radius:16px;box-shadow:0 20px 60px rgba(0,0,0,0.5);display:block}

    .page-number{position:absolute;bottom:18px;right:28px;font-style:italic;color:#999}
    .arrow{position:fixed;top:50%;transform:translateY(-50%);width:68px;height:68px;background:rgba(212,160,23,.98);border:4px solid #fff;border-radius:50%;color:#fff;font-size:2.3rem;display:flex;align-items:center;justify-content:center;box-shadow:0 14px 38px #8B264D99;cursor:pointer;z-index:99999;transition:all .3s}
    .arrow:hover{transform:translateY(-50%) scale(1.1);background:#D4A017}
    #prev{left:22px}#next{right:22px}
    .arrow.disabled{opacity:0.3;cursor:not-allowed;background:#999}
    .back-btn,.admin-btn{position:fixed;z-index:9999;width:60px;height:60px;border-radius:50%;border:none;font-size:2rem;color:white;box-shadow:0 12px 35px #8B264D99;cursor:pointer;transition:all .3s}
    .back-btn:hover,.admin-btn:hover{transform:scale(1.1)}
    .back-btn{bottom:22px;right:22px;background:var(--bagul)}
    .admin-btn{top:14px;right:14px;background:var(--gold)}
    .flip-container{position:absolute;width:100%;height:100%;top:0;left:0;perspective:3000px;pointer-events:none;z-index:1000}
    .flip-page{position:absolute;width:100%;height:100%;transform-style:preserve-3d;transition:transform 1.2s cubic-bezier(.25,.8,.25,1);transform-origin:left center}
    .flip-front,.flip-back{position:absolute;width:100%;height:100%;backface-visibility:hidden;border-radius:12px;background:var(--paper);box-shadow:0 25px 80px rgba(0,0,0,.25),inset 2px 0 0 rgba(255,255,255,.9),inset -2px 0 0 rgba(0,0,0,.1);overflow:hidden}
    .flip-back{transform:rotateY(180deg)}
    .flip-page::after{content:'';position:absolute;top:2%;left:100%;width:50px;height:96%;background:linear-gradient(90deg,rgba(0,0,0,.25) 0%,transparent 100%);transform:rotateY(90deg);transform-origin:left center;opacity:0;transition:opacity .4s}
    .flip-page.animating::after{opacity:1}

    @media (max-width:1000px){
        .judges-text-wide{font-size:1.22rem;line-height:1.7;padding:0 12px;text-align:center}
        .photo-pair{flex-direction:column;gap:14px}
        .photo-block{max-width:100%}
        .photo-block img{max-height:300px}
        .judges-title{font-size:2.4rem}
        .page{padding:28px 32px}
        .bottom-section{flex-direction:column;gap:22px}
        .bottom-text{font-size:1.25rem}
        .first-photo-block{max-width:100%}
        .video-frame{height:300px}
        .group-photo{max-width:100%}
        .portrait-card{width:100%;max-width:100%}
    }
  </style>
</head>
<body>
<?php if ($isAdmin && isset($_GET['edit'])): ?>
  <div style="background:#111;color:#eee;padding:5vh 2vw;max-width:900px;margin:5vh auto;border-radius:20px">...</div>
<?php elseif (isset($_GET['saved'])): ?>
  <div style="position:fixed;top:20px;left:50%;transform:translateX(-50%);background:#28a745;color:#fff;padding:14px 40px;border-radius:50px;font-weight:bold;z-index:99999;animation:fade 3s forwards">
    Изменения сохранены!
  </div>
  <style>@keyframes fade{0%,100%{opacity:0}20%,80%{opacity:1}}</style>
<?php else: ?>
  <div class="book">
    <div id="book">
      <?php foreach($pages as $i=>$p): ?>
        <div class="page-container <?php echo $i === 0 ? 'visible' : ''; ?>" data-page="<?= $i ?>">
          <div class="page">
            <?php if ($i === 0): ?>
              <div class="first-page">
                <h1 class="main-title"><?=$p['title']?></h1>
                <div class="bottom-section">
                  <div class="bottom-text"><?= nl2br($p['text']) ?></div>
                  <div class="photo-block first-photo-block">
                    <img src="assets/history/<?=htmlspecialchars($p['photos'][0])?>" loading="lazy">
                    <div class="photo-caption"><?=htmlspecialchars($p['captions'][0] ?? '')?></div>
                  </div>
                </div>
              </div>

            <?php elseif ($i === 1): ?>
              <h2 class="judges-title"><?=$p['title']?></h2>
              <div class="judges-center">
                <div class="judges-main">
                  <div class="judges-text"><?= nl2br(htmlspecialchars($p['text'])) ?></div>
                  <div class="group-photo">
                    <img src="assets/history/<?=htmlspecialchars($p['photos'][2])?>" loading="lazy">
                    <div class="photo-caption"><?=htmlspecialchars($p['captions'][2]??'')?></div>
                  </div>
                </div>
                <div class="bottom-portraits">
                  <div class="portrait-card">
                    <img src="assets/history/<?=htmlspecialchars($p['photos'][0])?>" loading="lazy">
                    <div class="photo-caption"><?=htmlspecialchars($p['captions'][0]??'')?></div>
                  </div>
                  <div class="portrait-card">
                    <img src="assets/history/<?=htmlspecialchars($p['photos'][1])?>" loading="lazy">
                    <div class="photo-caption"><?=htmlspecialchars($p['captions'][1]??'')?></div>
                  </div>
                </div>
              </div>

            <?php else: // 3–13 страницы ?>
              <h2 class="judges-title"><?=$p['title']?></h2>
              <div class="judges-center">
                <div class="judges-text-wide"><?= nl2br(htmlspecialchars($p['text'])) ?></div>
                <?php if (!empty($p['photos'])): ?>
                  <div class="photo-pair">
                    <?php 
                    $photoCount = count($p['photos']);
                    foreach($p['photos'] as $idx => $photo): 
                      $photo = trim($photo);
                      if (!$photo) continue;
                      $isSingle = $photoCount === 1;
                    ?>
                      <div class="photo-block <?= $isSingle ? 'single' : '' ?>">
                        <img src="assets/history/<?=htmlspecialchars($photo)?>" loading="lazy">
                        <div class="photo-caption"><?=htmlspecialchars($p['captions'][$idx] ?? '')?></div>
                      </div>
                    <?php endforeach; ?>
                  </div>
                <?php endif; ?>
                <?php if ($i === 12): ?>
                  <div class="video-wrapper">
                    <iframe class="video-frame" src="https://rutube.ru/play/embed/8b0032d632be898f58b0f073239ea6df?autoplay=0" frameborder="0" allowfullscreen allow="clipboard-write"></iframe>
                  </div>
                <?php endif; ?>
              </div>
            <?php endif; ?>
            <div class="page-number"><?= $i+1 ?></div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>

  <div class="arrow" id="prev"><</div>
  <div class="arrow" id="next">></div>
  <button class="back-btn" onclick="history.back()"><</button>
  <a href="?edit=1" class="admin-btn" title="Админка">🔒</a>
<?php endif; ?>

<!-- МОДАЛКА -->
<div id="modal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.95);z-index:999999;justify-content:center;align-items:center;cursor:zoom-out;padding:20px">
  <img id="modal-img" style="max-width:100%;max-height:100%;object-fit:contain;border:20px solid #fff;border-radius:16px;box-shadow:0 40px 120px rgba(0,0,0,0.8)">
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
  const images = document.querySelectorAll('img[src]');
  images.forEach(img => { const i = new Image(); i.src = img.src; });
  const zoomElements = document.querySelectorAll('.photo-block, .group-photo, .portrait-card');
  const modal = document.getElementById('modal');
  const modalImg = document.getElementById('modal-img');
  zoomElements.forEach(el => {
    el.onclick = () => {
      const img = el.querySelector('img');
      if (img) {
        modalImg.src = img.src;
        modal.style.display = 'flex';
      }
    };
  });
  modal.onclick = () => modal.style.display = 'none';
  document.addEventListener('keydown', e => { if (e.key === 'Escape') modal.style.display = 'none'; });
});
</script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const book = document.getElementById('book');
    const pages = document.querySelectorAll('.page-container');
    const prevBtn = document.getElementById('prev');
    const nextBtn = document.getElementById('next');
    let currentPage = 0;
    let isAnimating = false;

    function updateArrows() {
        prevBtn.classList.toggle('disabled', currentPage === 0);
        nextBtn.classList.toggle('disabled', currentPage >= pages.length - 1);
    }

    function flipToNext() {
        if (isAnimating || currentPage >= pages.length - 1) return;
        isAnimating = true;
        const current = pages[currentPage];
        const next = pages[currentPage + 1];
        next.classList.add('visible');

        const flipContainer = document.createElement('div');
        flipContainer.className = 'flip-container';
        const flipPage = document.createElement('div');
        flipPage.className = 'flip-page';

        const front = current.querySelector('.page').cloneNode(true);
        front.classList.add('flip-front');
        const back = next.querySelector('.page').cloneNode(true);
        back.classList.add('flip-back');

        flipPage.appendChild(front);
        flipPage.appendChild(back);
        flipContainer.appendChild(flipPage);
        book.appendChild(flipContainer);

        requestAnimationFrame(() => {
            flipPage.classList.add('animating');
            requestAnimationFrame(() => flipPage.style.transform = 'rotateY(-180deg)');
        });

        setTimeout(() => {
            current.classList.remove('visible');
            currentPage++;
            book.removeChild(flipContainer);
            isAnimating = false;
            updateArrows();
        }, 1200);
    }

    function flipToPrev() {
        if (isAnimating || currentPage <= 0) return;
        isAnimating = true;
        const current = pages[currentPage];
        const prev = pages[currentPage - 1];
        prev.classList.add('visible');

        const flipContainer = document.createElement('div');
        flipContainer.className = 'flip-container';
        const flipPage = document.createElement('div');
        flipPage.className = 'flip-page';
        flipPage.style.transform = 'rotateY(-180deg)';

        const front = prev.querySelector('.page').cloneNode(true);
        front.classList.add('flip-front');
        const back = current.querySelector('.page').cloneNode(true);
        back.classList.add('flip-back');

        flipPage.appendChild(front);
        flipPage.appendChild(back);
        flipContainer.appendChild(flipPage);
        book.appendChild(flipContainer);

        requestAnimationFrame(() => {
            flipPage.classList.add('animating');
            requestAnimationFrame(() => flipPage.style.transform = 'rotateY(0deg)');
        });

        setTimeout(() => {
            current.classList.remove('visible');
            currentPage--;
            book.removeChild(flipContainer);
            isAnimating = false;
            updateArrows();
        }, 1200);
    }

    prevBtn.onclick = () => !prevBtn.classList.contains('disabled') && flipToPrev();
    nextBtn.onclick = () => !nextBtn.classList.contains('disabled') && flipToNext();

    document.addEventListener('keydown', e => {
        if (e.key === 'ArrowLeft') flipToPrev();
        if (e.key === 'ArrowRight') flipToNext();
    });

    updateArrows();
});
</script>
</body>
</html>