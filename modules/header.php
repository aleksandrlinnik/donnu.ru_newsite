<div class="top_panel">
        <div class="container">
            <div class="row">
                <div class="col-sm-10">
                    <div class="top_panel_menu">
                        <a href="dkls">
                            <i class="bi bi-bank"></i> Сведения об образовательной организации
                        </a>
                        <a href="dkls">
                            <i class="bi bi-newspaper"></i> Новости университета
                        </a>
                    </div>
                </div>
                <div class="col-sm-2 top_panel_funcion">
                    <a href=""><i class="bi bi-instagram"></i></a>
                    <div class="block"></div>
                    <a><i class="funcion bi bi-eye-fill"></i></a>
                    <a data-toggle="modal" data-target="#Login_panel"><i class="funcion bi bi-person-fill"></i></a>
                    <a data-toggle="modal" data-target="#Lang_panel"><i class="funcion bi bi-globe2"></i></a>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="login" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="staticBackdropLabel">Modal title</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    ...
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary">Understood</button>
                </div>
            </div>
        </div>
    </div>

    <div class="sticky-top menu_main">
        <div class="container">
            <nav class="navbar navbar-expand-lg navbar-light">
                <a class="navbar-brand" href="/">
                    <div class="menu_main_header">
                        <div class="menu_main_logo"></div>
                        <div class="menu_main_name">Донецкий<br>национальный<br>университет</div>
                    </div>
                </a>
                <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Переключатель навигации">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNavDropdown">
                    <ul class="navbar-nav">
                        <li class="nav-item">
                            <a class="nav-link" href="#">Школьнику</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">Послупление</a>
                        </li>
                        <li class="nav-item active">
                            <a class="nav-link" href="#">Образование</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">Наука</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">Госзакупки</a>
                        </li>
                        <li class="nav-item active">
                            <a class="nav-link" href="#">Подразделения</a>
                        </li>
                        <li class="nav-item active">
                            <a class="nav-link" href="#">Студгородок</a>
                        </li>
                    </ul>
                </div>
            </nav>
        </div>
    </div>

    <div class="modal fade" id="Login_panel" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Авторизация</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form>
                        <div class="form-group">
                            <label for="exampleInputEmail1">Адрес электронной почты</label>
                            <input type="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
                        </div>
                        <div class="form-group">
                            <label for="exampleInputPassword1">Пароль</label>
                            <input type="password" class="form-control" id="exampleInputPassword1">
                        </div>
                        <div class="form-group form-check">
                            <input type="checkbox" class="form-check-input" id="exampleCheck1">
                            <label class="form-check-label" for="exampleCheck1">Запомнить меня</label>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Закрыть</button>
                    <button type="submit" class="btn btn-primary">Авторизоваться</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="Lang_panel" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-body">
                    <img src="images/world.png" alt="" srcset="" style="width: 50%; margin: 0 auto; display: block;">
                    <div class="global_hello_block">
                        <h1 class="lang">Здравствуйте</h1>
                        <h1 class="lang">Hello</h1>
                        <h1 class="lang">Hola</h1>
                        <h1 class="lang">Прывитанне</h1>
                        <h1 class="lang">Здравейте</h1>
                        <h1 class="lang">Hallo</h1>
                        <h1 class="lang">Buon giorno</h1>
                        <h1 class="lang">Guten Tag</h1>
                        <h1 class="lang">Ola</h1>
                        <h1 class="lang">Buna</h1>
                        <h1 class="lang">Привіт</h1>
                        <h1 class="lang">Bonjour</h1>
                    </div>
                    <form style="width: 75%; margin: 0 auto;">
                        <div class="form-group">
                            <label for="exampleFormControlSelect1">Язык сайта</label>
                            <select class="form-control global_hello_select" id="exampleFormControlSelect1">
                                <option>Русский языу</option>
                                <option>Английский язык</option>
                                <option>Укрианский язык</option>
                          </select>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>