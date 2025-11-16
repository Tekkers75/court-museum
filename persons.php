<?php
// === ДАННЫЕ ===
$chairmen = [
    [
        "id" => "chair1",
        "name" => "Горюнов Виталий Владимирович",
        "photos" => ["Председатель2.jpg", "Председатель.jpg"],
        "desc" => "Родился 12 августа 1982 года в г. Чите. В 2004 году окончил Уральскую государственную юридическую академию, в 2007 году – аспирантуру там же. С июля 2004 года по январь 2008 года – ведущий, затем главный специалист по юридическим вопросам ЗАО «Центр экономических экспертиз «Налоги и финансовое право». С февраля 2008 года по март 2014 года работал в органах прокуратуры помощником прокурора Центрального района г. Читы, прокурором, старшим прокурором отдела прокуратуры Забайкальского края, заместителем прокурора Центрального района г. Читы. Указом Президента РФ от 18 марта 2014 года назначен судьёй Ингодинского районного суда г. Читы, 9 июня 2017 года – заместителем председателя Центрального районного суда г. Читы по уголовным делам. С августа 2018 года временно исполнял полномочия председателя суда. Указом Президента РФ от 4 ноября 2019 года назначен председателем Центрального районного суда г. Читы. С 2017 года – член Совета судей Забайкальского края. Делегат Х Всероссийского съезда судей. С 2020 года – заместитель председателя Совета судей Забайкальского края. Победитель общественного смотра-конкурса в номинации «Лучший судья районного (городского) суда Забайкальского края 2019 года, специализирующийся на рассмотрении уголовных дел». Кандидат юридических наук. С 2020 года – внештатный научный редактор научно-практического правового журнала «Закон и практика»."
    ]
];

$judges = [
    [
        "id" => "judge1",
        "name" => "Петрова Анна Сергеевна",
        "photos" => ["judge1_1.jpg"],
        "desc" => "Судья по уголовным делам. 15 лет опыта. Участвовала в 400+ резонансных процессах. Преподаёт в СПбГУ. Автор учебника по уголовному процессу."
    ],
    [
        "id" => "judge2",
        "name" => "Смирнов Алексей Викторович",
        "photos" => ["judge2_1.jpg", "judge2_2.jpg"],
        "desc" => "Судья по гражданским делам. Специализация — семейное право. Награждён медалью «За безупречную службу»."
    ]
];

$assistants = [
    [
        "id" => "assistant1",
        "name" => "Козлова Мария Владимировна",
        "photos" => ["assistant1_1.jpg"],
        "desc" => "Помощник председателя. Аналитика, подготовка решений, сопровождение дел. Владеет английским и немецким."
    ]
];

$data = [
    'chairmen' => $chairmen,
    'judges' => $judges,
    'assistants' => $assistants
];
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Персоналии</title>
    <style>
        :root {
            --bagul-dark: #9D2E5C;
            --bagul-mid: #C45A7A;
            --bagul-light: #E6A0B8;

            /* === НАСТРОЙКА РАЗМЕРА КАРТОЧЕК === */
            --card-width: 300px;     /* ← МЕНЯЙ ЗДЕСЬ */
            --card-height: 350px;    /* ← МЕНЯЙ ЗДЕСЬ */
            --frame-padding: 40px;   /* ← Отступ рамки */

            /* === МОДАЛЬНОЕ ОКНО — РАЗМЕР ФОТО + РАМКИ === */
             --modal-frame-size: 500px;      /* ← МЕНЯЙ ЗДЕСЬ */
              --modal-frame-padding: 50px;    /* ← Отступ рамки */
        }

       

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Georgia', serif;
           
        background: url('img/back.jpg') center/cover no-repeat fixed;
            color: #333;
            min-height: 100vh;
            padding: 40px 20px;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            text-align: center;
        }

        h1 {
            font-size: 3rem;
            color: var(--bagul-dark);
            margin-bottom: 10px;
            text-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .subtitle {
            font-size: 1.3rem;
            color: var(--bagul-mid);
            margin-bottom: 40px;
            font-style: italic;
        }

        /* Вкладки */
        .tabs {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-bottom: 50px;
            flex-wrap: wrap;
        }

        .tab-btn {
            padding: 14px 28px;
            background: white;
            border: 2px solid var(--bagul-mid);
            border-radius: 12px;
            cursor: pointer;
            font-weight: bold;
            color: var(--bagul-dark);
            transition: all 0.3s;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }

        .tab-btn.active,
        .tab-btn:hover {
            background: var(--bagul-mid);
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 8px 16px rgba(196, 90, 122, 0.3);
        }

        /* Доска персоналий */
        .persons-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(var(--card-width), 1fr));
            gap: 30px;
            padding: 20px;
        }

        .person-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
            transition: all 0.4s;
            cursor: pointer;
        }

        .person-card:hover {
            transform: translateY(-12px) scale(1.03);
            box-shadow: 0 20px 40px rgba(157, 46, 92, 0.2);
        }

        /* === РАМКА + ФОТО === */
        .photo-frame {
            position: relative;
            width: 100%;
            height: var(--card-height);
            padding: var(--frame-padding);
            background: url('img/ramka.jpg') center/contain no-repeat;
            background-size: contain;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden; /* ← важно */
        }

        .photo-frame img {
            width: calc(100% - (var(--frame-padding) * 2));
            height: calc(100% - (var(--frame-padding) * 2));
            object-fit: cover;
            border-radius: 12px;
            box-shadow: 0 6px 16px rgba(0,0,0,0.25);
            border: none;
            z-index: 1; /* ← фото под рамкой */
        }

        .person-card .info {
            padding: 18px;
            background: white;
        }

        .person-card .info h3 {
            color: var(--bagul-dark);
            font-size: 1.25rem;
            margin-bottom: 8px;
        }

        .person-card .info p {
            font-size: 0.95rem;
            color: #666;
            font-style: italic;
        }

        /* === МОДАЛЬНОЕ ОКНО — ФИКСИРОВАННЫЙ РАЗМЕР === */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0; top: 0;
            width: 100%; height: 100%;
            background: rgba(0,0,0,0.9);
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .modal-content {
            background: white;
            border-radius: 24px;
            width: 95%;
            max-width: 1000px;
            height: 80vh; /* ← ФИКСИРОВАННАЯ ВЫСОТА */
            overflow: hidden;
            position: relative;
            box-shadow: 0 20px 60px rgba(0,0,0,0.4);
            display: flex;
            flex-direction: column;
        }

        .close {
            position: absolute;
            top: 20px;
            right: 25px;
            font-size: 40px;
            color: #aaa;
            cursor: pointer;
            z-index: 10;
            font-weight: bold;
        }

        .close:hover { color: var(--bagul-dark); }

        .modal-body {
            display: flex;
            flex: 1;
            overflow: hidden;
            align-items: stretch;
        }

      /*  .carousel {
            flex: 1;
            padding: 40px;
            background: url('img/ramka.jpg') center/contain no-repeat;
            background-size: contain;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }

        .carousel img {
            width: calc(100% - 80px);
            height: calc(100% - 80px);
            object-fit: contain;
            border-radius: 16px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.4);
            border: 4px solid white;
            z-index: 1;
        }*/

.carousel {
    width: var(--modal-frame-size);
    height: var(--modal-frame-size);
    max-width: 100%;
    max-height: 100%;
    margin: auto;
    padding: var(--modal-frame-padding);
    background: url('img/ramka.jpg') center/contain no-repeat;
    background-size: contain;
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    flex-shrink: 0;
    overflow: hidden; /* ← важно */
}

.carousel img {
    width: calc(100% - (var(--modal-frame-padding) * 2));
    height: calc(100% - (var(--modal-frame-padding) * 2));
    object-fit: contain;
    border-radius: 16px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.4);
    border: none;
    z-index: 1;
    position: relative;
}
.carousel::after {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0; bottom: 0;
    background: url('img/ramka.jpg') center/contain no-repeat;
    background-size: contain;
    z-index: 2; /* ← РАМКА ПОВЕРХ ФОТО */
    pointer-events: none;
}
        .carousel-btn {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            background: rgba(157, 46, 92, 0.9);
            color: white;
            border: none;
            width: 60px;
            height: 60px;
            font-size: 28px;
            cursor: pointer;
            border-radius: 50%;
            z-index: 5;
            box-shadow: 0 4px 12px rgba(0,0,0,0.3);
        }

        .prev { left: 20px; }
        .next { right: 20px; }

        .modal-info {
            flex: 1;
            padding: 35px;
            display: flex;
            flex-direction: column;
            background: #fdfaf7;
            overflow: hidden;
        }

        .modal-info h2 {
            color: var(--bagul-dark);
            margin-bottom: 20px;
            text-align: center;
            font-size: 2.1rem;
            text-shadow: 0 1px 2px rgba(0,0,0,0.1);
        }

        .scrollable {
            flex: 1;
            overflow-y: auto;
            padding-right: 15px;
            font-size: 1.3rem;
            line-height: 1.9;
            color: #444;
        }

        .scrollable::-webkit-scrollbar {
            width: 10px;
        }

        .scrollable::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }

        .scrollable::-webkit-scrollbar-thumb {
            background: var(--bagul-mid);
            border-radius: 10px;
        }

        @media (max-width: 900px) {
            .modal-body { flex-direction: column; }
            .carousel, .modal-info { flex: none; height: 50%; }
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Персоналии</h1>
    <p class="subtitle">Сотрудники судебной системы</p>

    <div class="tabs">
        <button class="tab-btn active" data-category="chairmen">Председатели</button>
        <button class="tab-btn" data-category="judges">Судьи</button>
        <button class="tab-btn" data-category="assistants">Помощники</button>
    </div>

    <div id="person-container" class="persons-grid"></div>
</div>

<!-- Модальное окно -->
<div id="modal" class="modal">
    <div class="modal-content">
        <span class="close">×</span>
        <div class="modal-body">
            <div class="carousel">
                <button class="carousel-btn prev">Left Arrow</button>
                <img id="modal-img" src="" alt="">
                <button class="carousel-btn next">Right Arrow</button>
            </div>
            <div class="modal-info">
                <h2 id="modal-name"></h2>
                <div id="modal-desc" class="scrollable"></div>
            </div>
        </div>
    </div>
</div>

<script>
    const data = <?php echo json_encode($data, JSON_UNESCAPED_UNICODE); ?>;
    const container = document.getElementById('person-container');
    const modal = document.getElementById('modal');
    const modalImg = document.getElementById('modal-img');
    const modalName = document.getElementById('modal-name');
    const modalDesc = document.getElementById('modal-desc');
    const closeBtn = document.querySelector('.close');
    const prevBtn = document.querySelector('.prev');
    const nextBtn = document.querySelector('.next');
    let currentPerson = null;
    let currentPhotoIndex = 0;
    let autoSlideInterval = null;
    const placeholder = 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDAwIiBoZWlnaHQ9IjQwMCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iMTAwJSIgaGVpZ2h0PSIxMDAlIiBmaWxsPSIjZGRkIi8+PHRleHQgeD0iNTAlIiB5PSI1MCUiIGZvbnQtc2l6ZT0iMjgiIGZpbGw9IiM5OTkiIHRleHQtYW5jaG9yPSJtaWRkbGUiIGR5PSIuM2VtIj5QSE9UTzwvdGV4dD48L3N2Zz4=';

    function renderPersons(category) {
        const people = data[category] || [];
        container.innerHTML = '';
        people.forEach(person => {
            const card = document.createElement('div');
            card.className = 'person-card';
            card.dataset.id = person.id;
            const mainPhoto = person.photos?.[0] ? `img/${person.photos[0]}` : placeholder;
            card.innerHTML = `
                <div class="photo-frame">
                    <img src="${mainPhoto}" alt="${person.name}" onerror="this.src='${placeholder}'">
                </div>
                <div class="info">
                    <h3>${person.name}</h3>
                    <p>${category === 'chairmen' ? 'Председатель' : category === 'judges' ? 'Судья' : 'Помощник'}</p>
                </div>
            `;
            card.addEventListener('click', () => openModal(person));
            container.appendChild(card);
        });
    }

    function startAutoSlide() {
        stopAutoSlide();
        if (!currentPerson || !currentPerson.photos || currentPerson.photos.length <= 1) return;
        autoSlideInterval = setInterval(() => {
            currentPhotoIndex = (currentPhotoIndex + 1) % currentPerson.photos.length;
            updateModal();
        }, 5000);
    }

    function stopAutoSlide() {
        if (autoSlideInterval) {
            clearInterval(autoSlideInterval);
            autoSlideInterval = null;
        }
    }

    function openModal(person) {
        currentPerson = person;
        currentPhotoIndex = 0;
        updateModal();
        modal.style.display = 'flex';
        document.body.style.overflow = 'hidden';
        startAutoSlide();
    }

    function updateModal() {
        const photo = currentPerson.photos?.[currentPhotoIndex];
        modalImg.src = photo ? `img/${photo}` : placeholder;
        modalName.textContent = currentPerson.name;
        modalDesc.textContent = currentPerson.desc || 'Информация отсутствует.';
        const hasMultiple = (currentPerson.photos?.length || 0) > 1;
        prevBtn.style.display = hasMultiple ? 'block' : 'none';
        nextBtn.style.display = hasMultiple ? 'block' : 'none';
    }

    prevBtn.onclick = () => {
        if (!currentPerson.photos || currentPerson.photos.length <= 1) return;
        currentPhotoIndex = (currentPhotoIndex - 1 + currentPerson.photos.length) % currentPerson.photos.length;
        updateModal();
        startAutoSlide();
    };

    nextBtn.onclick = () => {
        if (!currentPerson.photos || currentPerson.photos.length <= 1) return;
        currentPhotoIndex = (currentPhotoIndex + 1) % currentPerson.photos.length;
        updateModal();
        startAutoSlide();
    };

    closeBtn.onclick = () => {
        modal.style.display = 'none';
        document.body.style.overflow = 'auto';
        stopAutoSlide();
    };

    modal.onclick = (e) => {
        if (e.target === modal) closeBtn.click();
    };

    document.querySelectorAll('.tab-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            renderPersons(btn.dataset.category);
        });
    });

    renderPersons('chairmen');
</script>

</body>
</html>