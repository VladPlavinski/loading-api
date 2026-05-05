<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

### Тестовая выгрузка на фреймворке Laravel

Вся выгрузка сделана в базу данных на MySQL на clever-cloud. Выгрузка производилась из хоста http://109.73.206.144 через обозначенные эндпоинты.
Были выгружены данные по 4 сущностям: 
 - Продажи (sales)
 - Заказы (orders)
 - Доходы (incomes)
 - Склады (stocks)

### Доступы к базе данных:
 - Хост: "gateway01.eu-central-1.prod.aws.tidbcloud.com"
 - Порт: "4000"
 - Имя БД: "laravel_db"
 - Имя пользователя: "mKVeDzJGJo15swY.root"
 - Пароль: "Yu2lrommGxc4XoLX"

### Таблицы в базе данных:
Данные были загружены в базу данных в таблицы, соответствующие названиям сущностей:
 - Продажи загружены в таблицу sales
 - Заказы загружены в таблицу orders
 - Доходы загружены в таблицу incomes
 - Склады загружены в таблицу stocks
