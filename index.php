<!doctype html>
<html lang="ru">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/css/bootstrap.min.css" integrity="sha384-B0vP5xmATw1+K9KRQjQERJvTumQW0nPEzvF6L/Z6nronJ3oUOFUFpCjEUQouq2+l" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="shortcut icon" href="images/favicon.png" type="image/png">

    <title>Главная страница - Донецкий национальный университет</title>
</head>

<body>
    
    <? require_once 'modules/header.php'; ?>

    <div class="home_slider">
        <div class="container">
            <div class="row">
                <div class="col-md-9 h-100 home_slider_main">
                    <img class="item" src="http://donnu.ru/public/slides/nikonov.jpg" alt="1">
                    <img class="item" src="http://donnu.ru/public/slides/abituruent_2021.jpg" alt="2">
                    <img class="item" src="http://donnu.ru/public/slides/180719.jpg" alt="3">
                    <img class="item" src="http://donnu.ru/public/slides/russdonbass21.jpg" alt="4">
                </div>
                <div class="col-md-3">
                    <div class="home_slider_list">
                        <img class="item_list" src="http://donnu.ru/public/slides/nikonov.jpg" alt="1">
                        <img class="item_list" src="http://donnu.ru/public/slides/abituruent_2021.jpg" alt="2">
                        <img class="item_list" src="http://donnu.ru/public/slides/180719.jpg" alt="3">
                        <img class="item_list" src="http://donnu.ru/public/slides/russdonbass21.jpg" alt="4">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="home_about">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <div class="global_block home_rector">
                        <div class="row">
                            <div class="col-5 d-flex align-items-center align-content-center home_rector_photo"><img src="images/rector.png" alt=""></div>
                            <div class="col-7 home_rector_info">
                                <h5><b>Беспалова</b><br>Светлана Владимировна</h5>
                                <p><i>– ректор ДонНУ, доктор физико-математических наук, профессор, академик
                                        Международной славянской академии наук, образования, искусств и культуры.</i>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="global_block home_aboutUniversity d-flex align-items-center align-content-center">
                        <div class="row" style="width: calc( 100% + 30px );">
                            <div class="col-sm-6">
                                <a href="#" class="home_aboutUniversity_button"><i
                                        class="bi bi-person-fill"></i>Ректор</a>
                                <a href="#" class="home_aboutUniversity_button"><i
                                        class="bi bi-clock-history"></i>История</a>
                                <a href="#" class="home_aboutUniversity_button"><i
                                        class="bi bi-people-fill"></i>Руководство</a>
                            </div>
                            <div class="col-sm-6">
                                <a href="#" class="home_aboutUniversity_button"><i class="bi bi-book-fill"></i>Ученый
                                    совет</a>
                                <a href="#" class="home_aboutUniversity_button"><i
                                        class="bi bi-journal"></i>Вакансии</a>
                                <a href="#" class="home_aboutUniversity_button"><i
                                        class="bi bi-telephone-fill"></i>Контакты</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="home_big_menu">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <h5>Абитуриенту</h5>
                    <p>ДонНУ готовит специалистов, которые достигают значительных высот в выбранной ими сфере деятельности.
                    </p>
                </div>
                <div class="col-md-2">
                    <a href="#" class="home_big_menu_button"><i class="bi bi-file-arrow-down-fill"></i>Ход подачи
                        заявлений</a>
                </div>
                <div class="col-md-2">
                    <a href="#" class="home_big_menu_button"><i class="bi bi-file-earmark-pdf-fill"></i>Приказы о
                        зачислении</a>
                </div>
                <div class="col-md-2">
                    <a href="#" class="home_big_menu_button"><i class="bi bi-info-circle-fill"></i>Объявления</a>
                </div>
                <div class="col-md-2">
                    <a href="#" class="home_big_menu_button"><i class="bi bi-file-earmark-text-fill"></i>Правила
                        приема</a>
                </div>
            </div>
        </div>
    </div>

    <div class="home_big_menu">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <h5>Цифровой университет</h5>
                    <p>УПВЦ ДонНУ напоминает особенности технической поддержки облачных хранилищ преподавателей в период дистанционного обучения.</p>
                </div>
                <div class="col-md-2">
                    <a href="#" class="home_big_menu_button"><i class="bi bi-info-circle-fill"></i>Актуальная
                        информация</a>
                </div>
                <div class="col-md-2">
                    <a href="#" class="home_big_menu_button"><i class="bi bi-house-fill"></i>Дистанционный обучения</a>
                </div>
                <div class="col-md-2">
                    <a href="#" class="home_big_menu_button"><i class="bi bi-globe2"></i>Наука онлайн</a>
                </div>
                <div class="col-md-2">
                    <a href="#" class="home_big_menu_button"><i class="bi bi-three-dots"></i>Подробнее</a>
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <div class="global_block">
                    <h5>Факультеты и институты</h5>
                    <div class="row">
                        <div class="col-md-6">
                            <a href="#" class="home_facultet_list">
                                <img class="home_facultet_list_img" src="images/emblem-f.png" alt=""> Факультет математики и информационных технологий
                            </a>
                            <a href="#" class="home_facultet_list">
                                <img class="home_facultet_list_img" src="images/emblem-f.png" alt=""> Филологический факультет
                            </a>
                            <a href="#" class="home_facultet_list">
                                <img class="home_facultet_list_img" src="images/emblem-f.png" alt=""> Учетно-финансовый факультет
                            </a>
                            <a href="#" class="home_facultet_list">
                                <img class="home_facultet_list_img" src="images/emblem-f.png" alt=""> Исторический факультет
                            </a>
                            <a href="#" class="home_facultet_list">
                                <img class="home_facultet_list_img" src="images/emblem-f.png" alt=""> Экономический факультет
                            </a>
                            <a href="#" class="home_facultet_list">
                                <img class="home_facultet_list_img" src="images/emblem-f.png" alt=""> Биологический факультет
                            </a>
                            <a href="#" class="home_facultet_list">
                                <img class="home_facultet_list_img" src="images/emblem-f.png" alt=""> Международный факультет
                            </a>
                        </div>
                        <div class="col-md-6">
                            <a href="#" class="home_facultet_list">
                                <img class="home_facultet_list_img" src="images/emblem-f.png" alt=""> Физико-технический факультет
                            </a>
                            <a href="#" class="home_facultet_list">
                                <img class="home_facultet_list_img" src="images/emblem-f.png" alt=""> Юридический факультет
                            </a>
                            <a href="#" class="home_facultet_list">
                                <img class="home_facultet_list_img" src="images/emblem-f.png" alt=""> Химический факультет
                            </a>
                            <a href="#" class="home_facultet_list">
                                <img class="home_facultet_list_img" src="images/emblem-f.png" alt=""> Факультет иностранных языков
                            </a>
                            <a href="#" class="home_facultet_list">
                                <img class="home_facultet_list_img" src="images/emblem-f.png" alt=""> Факультет дополнительного и профессионального образования
                            </a>
                            <a href="#" class="home_facultet_list">
                                <img class="home_facultet_list_img" src="images/emblem-f.png" alt=""> Институт педагогики
                            </a>
                            <a href="#" class="home_facultet_list">
                                <img class="home_facultet_list_img" src="images/emblem-f.png" alt=""> Институт физической культуры и спорта
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="global_block">
                    <h5>Подразделения</h5>
                    <a href="#" class="home_podrazdeleniya_list">Международное сотрудничество</a>
                    <a href="#" class="home_podrazdeleniya_list">Научная библиотека</a>
                    <a href="#" class="home_podrazdeleniya_list">Учебно-практический вычислительный центр</a>
                    <a href="#" class="home_podrazdeleniya_list">Центр дистанционного обучения и web-технологий</a>
                    <a href="#" class="home_podrazdeleniya_list">Первичная профсоюзная организация работников</a>
                    <a href="#" class="home_podrazdeleniya_list">Отдел довузовской подготовки и приема студентов</a>
                    <a href="#" class="home_podrazdeleniya_list">Отдел мониторинга рынка труда и трудоустройства
                        выпускников</a>
                    <a href="#" class="home_podrazdeleniya_list">ГПОУ «Енакиевский техникум экономики и менеджмента»</a>

                    <a href="#" class="home_podrazdeleniya_list">ГПОУ «Горловский техникум»</a>
                    <a href="#" class="home_podrazdeleniya_list">Горловский учебно-консультационный центр</a>
                    <a href="#" class="home_podrazdeleniya_list">Енакиевский учебно-консультационный центр</a>
                    <a href="#" class="home_podrazdeleniya_list">Многопрофильный лицей-интернат</a>
                    <a href="#" class="home_podrazdeleniya_list">Научно-просветительский центр имени С.А. Есенина
                        (Есенинский центр)</a>
                    <a href="#" class="home_podrazdeleniya_list">Мультимедиацентр</a>
                    <a href="#" class="home_podrazdeleniya_list">Отдел по воспитательной и социальной работе</a>
                    <a href="#" class="home_podrazdeleniya_list">Телевидение ДонНУ</a>
                </div>
            </div>
            <div class="col-md-3">
                <div class="global_block">
                    <h5>Новости</h5>
                    <a class="home_news_block">
                        <div class="title">Заголовок для новости в несколько строк для наглядности</div>
                        <div class="date">28.01.2021 14:50</div>
                    </a>
                    <a class="home_news_block">
                        <div class="title">Заголовок для новости в несколько строк для наглядности</div>
                        <div class="date">28.01.2021 14:50</div>
                    </a>
                    <a class="home_news_block">
                        <div class="title">Заголовок для новости в несколько строк для наглядности</div>
                        <div class="date">28.01.2021 14:50</div>
                    </a>
                    <a class="home_news_block">
                        <div class="title">Заголовок для новости в несколько строк для наглядности</div>
                        <div class="date">28.01.2021 14:50</div>
                    </a>
                    <a class="home_news_block">
                        <div class="title">Заголовок для новости в несколько строк для наглядности</div>
                        <div class="date">28.01.2021 14:50</div>
                    </a>
                    <a class="home_news_block">
                        <div class="title">Заголовок для новости в несколько строк для наглядности</div>
                        <div class="date">28.01.2021 14:50</div>
                    </a>
                    <a class="home_news_block">
                        <div class="title">Заголовок для новости в несколько строк для наглядности</div>
                        <div class="date">28.01.2021 14:50</div>
                    </a>
                    <a class="home_news_block">
                        <div class="title">Заголовок для новости в несколько строк для наглядности</div>
                        <div class="date">28.01.2021 14:50</div>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="row">
            <div class="col-md-3">
                <div class="global_block">
                    <a href="#"><img class="home_partner_img" src="images/201409191654467441.png" alt=""></a>
                </div>
            </div>
            <div class="col-md-3">
                <div class="global_block">
                    <a href="#"><img class="home_partner_img" src="images/201409191654467441.png" alt=""></a>
                </div>
            </div>
            <div class="col-md-3">
                <div class="global_block">
                    <a href="#"><img class="home_partner_img" src="images/201409191654467441.png" alt=""></a>
                </div>
            </div>
            <div class="col-md-3">
                <div class="global_block">
                    <a href="#"><img class="home_partner_img" src="images/201409191654467441.png" alt=""></a>
                </div>
            </div>
        </div>
    </div>

    <? require_once 'modules/footer.php'; ?>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js" integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js" integrity="sha384-9/reFTGAW83EW2RDu2S0VKaIzap3H66lZH81PoYlFhbGU+6BZp6G7niu735Sk7lN" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.min.js" integrity="sha384-+YQ4JLhjyBLPDQt//I+STsc9iw4uQqACwlvpslubQzn4u2UU2UFM80nGisd026JF" crossorigin="anonymous"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>

    <script>
        var slider_list = document.querySelectorAll('.home_slider_list .item_list');
        var slider = document.querySelectorAll('.home_slider_main .item');
        var currentSlide = -1;
        //var slideInterval = addEventSliderList();
        var slideInterval = nextSlide();
        var slideInterval = setInterval(nextSlide, 3000);

        function heightSliderList() {
            $('.home_slider_list').height($('.home_slider_main').height());
            //$('.home_aboutUniversity').css('min-height', $('.home_rector').height());
            $('.home_aboutUniversity').height($('.home_rector').height());
        }

        function addEventSliderList() {
            var list = document.getElementsByClassName('item_list');
            for (var i = 0; i < list.length; i++) {
                list[i].addEventListener('click', function() {

                }, false);
            }
        }

        function nextSlide() {
            if (currentSlide != -1) {
                slider_list[currentSlide].className = 'item_list';
                slider[currentSlide].className = 'item';
            }
            currentSlide = (currentSlide + 1) % slider_list.length;
            slider_list[currentSlide].className = 'item_list showing';
            slider[currentSlide].className = 'item showing';

            heightSliderList();
        }

        $('.global_hello_block .lang').eq(0).addClass('active').fadeIn(1000);
        setInterval('blockAnimate();', 5000);

        function blockAnimate() {
            var length = $('.global_hello_block .lang').length - 1;
            $('.global_hello_block .lang').each(function(index) {
                if ($(this).hasClass('active') && index != length) {
                    $(this).removeClass('active').fadeOut(1000).next('.lang').addClass('active').fadeIn(1000);
                    return false;
                } else if (index == length) {
                    $(this).removeClass('active').fadeOut(1000);
                    $('.global_hello_block .lang').eq(0).addClass('active').fadeIn(1000);
                    return false;
                }
            });
        };
    </script>
</body>

</html>