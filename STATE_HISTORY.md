# История учебных состояний

Ветка `feature/12-lab-states` содержит 12 последовательных состояний проекта.

| Состояние | Тег | Контрольная точка | Результат |
|---|---|---|---|
| Lab01 | `lab01` | `checkpoint-lab01` | Репозиторий со статическим сайтом |
| Lab02 | `lab02` | `checkpoint-lab02` | Инструкция развёртывания в VM |
| Lab03 | `lab03` | `checkpoint-lab03` | Первый образ nginx |
| Lab04 | `lab04` | `checkpoint-lab04` | Скрипт запуска контейнера nginx |
| Lab05 | `lab05` | `checkpoint-lab05` | Backend-образ с `pdo_mysql` |
| Lab06 | `lab06` | `checkpoint-lab06` | Динамический сайт из PHP-массива |
| Lab07 | `lab07` | `checkpoint-lab07` | Compose с MariaDB и томом |
| Lab08 | `lab08` | `checkpoint-lab08` | Параметризация, healthcheck, сети |
| Lab09 | `lab09` | `checkpoint-lab09` | CI и smoke-тесты |
| Lab10 | `lab10` | `checkpoint-lab10` | Оптимизированный backend-образ |
| Lab11 | `lab11` | `checkpoint-lab11` | Compose secrets |
| Lab12 | `lab12` | — | Production-конфигурация и релиз |

## Важно при слиянии

Ветка содержит последовательную историю от начального коммита. Слияние нужно выполнять **merge commit**, а не squash: иначе история 12 состояний и теги `lab01`–`lab12` потеряют связь с `main`.

После слияния тег `v1.0.0` следует перенести на итоговый коммит состояния Lab12 и заново опубликовать релизные образы.
