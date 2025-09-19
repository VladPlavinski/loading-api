<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

### Тестовая выгрузка на фреймворке Laravel

_В вопросах от чат-бота в третьем вопросе я промахнулся мимо верного ответа, и ответил "1405" вместо "1115"_

Вся выгрузка сделана в базу данных на MySQL на clever-cloud. Выгрузка производилась из хоста http://109.73.206.144 через обозначенные эндпоинты.
Были выгружены данные по 4 сущностям: 
 - Продажи (sales)
 - Заказы (orders)
 - Доходы (incomes)
 - Склады (stocks)

### Доступы к базе данных:
 - Хост: "brgifzxdlxbpco1sxbh1-mysql.services.clever-cloud.com"
 - Порт: "3306"
 - Имя БД: "brgifzxdlxbpco1sxbh1"
 - Имя пользователя: "ugmdthl1ctiripci"
 - Пароль: "LkeSwGdLW1mQgjM9XGds"

### Таблицы в базе данных:
Данные были загружены в базу данных в таблицы, соответствующие названиям сущностей:
 - Продажи загружены в таблицу sales
 - Заказы загружены в таблицу orders
 - Доходы загружены в таблицу incomes
 - Склады загружены в таблицу stocks
