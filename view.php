<?php

?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Лабораторна робота №12 - Ресторан</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <div class="content-wrapper">

        <h1>Ласкаво просимо до ресторану "<?php echo $restaurant->getName(); ?>"</h1>

        <h2>Журнал роботи</h2>
        <?php
      
        foreach ($logEntries as $entry) {
            echo $entry;
        }
        ?>

        <h2>Наш персонал</h2>
        <table>
            <thead>
                <tr>
                    <th>Ім'я</th>
                    <th>Посада</th>
                    <th>Зарплата (грн)</th>
                </tr>
            </thead>
            <tbody>
                <?php
                foreach ($restaurant->getStaff() as $employee) {
                    echo "<tr>";
                    echo "<td>" . $employee->getName() . "</td>";
                    echo "<td>" . $employee->getRoleInfo() . "</td>";
                    echo "<td>" . $employee->getSalary() . "</td>";
                    echo "</tr>";
                }
                ?>
            </tbody>
        </table>
        <h2>Наше меню</h2>
        <table>
            <thead>
                <tr>
                    <th>Страва (Категорія)</th>
                    <th>Ціна (грн)</th>
                </tr>
            </thead>
            <tbody>
                <?php
                foreach ($restaurant->getMenu() as $dish) {
                    echo "<tr>";
                    echo "<td>" . $dish->getDishInfo() . "</td>";
                    echo "<td>" . $dish->getPrice() . "</td>";
                    echo "</tr>";
                }
                ?>
            </tbody>
        </table>
        </div>

</body>
</html>