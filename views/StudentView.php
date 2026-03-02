<?php

class StudentView
{
    public static function list($students)
    {
        echo <<<HTML
            <h1>Tantárgyak</h1>

            <p><a href="index.php?view=add-student">Új diák hozzáadása</a></p>

            <table border="1" cellpadding="5">
                <tr>
                    <th>ID</th>
                    <th>Név</th>
                    <th>Szül</th>
                    <th>Osztály</th>
                    <th>Műveletek</th>
                </tr>
        HTML;

        foreach ($students as $s) {
            $id = $s['id'];
            $name = htmlspecialchars($s['name'], ENT_QUOTES, 'UTF-8');
            $birth_date = htmlspecialchars($s['birth_date'], ENT_QUOTES, 'UTF-8');
            $class_id = htmlspecialchars($s['class_id'], ENT_QUOTES, 'UTF-8');
            echo <<<HTML
                <tr>
                    <td>{$id}</td>
                    <td>{$name}</td>
                    <td>{$birth_date}</td>
                    <td>{$class_id}</td>
                    <td>
                        <a href="index.php?view=edit-students&id={$id}">Módosítás</a> |
                        <a href="index.php?view=students&delete={$id}"
                           onclick="return confirm('Biztos törlöd?')">Törlés</a>
                    </td>
                </tr>
            HTML;
        }

        echo "</table>";
    }

    public static function addForm($classes)
{
    echo <<<HTML
        <h1>Új diák hozzáadása</h1>

        <form method="post" action="index.php?view=students">
            <label>Diák neve:</label><br>
            <input type="text" name="name" required><br><br>

            <label>Születési dátum:</label><br>
            <input type="date" name="birth_date" required><br><br>

            <label>Osztály:</label><br>
            <select name="class_id" required>
                <option value="">-- Válassz osztályt --</option>
HTML;

    foreach ($classes as $class) {
        $id = htmlspecialchars($class['id'], ENT_QUOTES, 'UTF-8');
        $name = htmlspecialchars($class['grade'] . $class['letter'], ENT_QUOTES, 'UTF-8');
        echo "<option value='{$id}'>{$name}</option>";
    }

    echo <<<HTML
            </select><br><br>

            <button type="submit" name="add-student">Hozzáadás</button>
            <a href="index.php?view=students">Mégse</a>
        </form>
    HTML;
}

    public static function editForm($student)
    {
        $id = $student['id'];
        $name = htmlspecialchars($student['name'], ENT_QUOTES, 'UTF-8');
        $birth_date = htmlspecialchars($s['birth_date'], ENT_QUOTES, 'UTF-8');
        $class_id = htmlspecialchars($s['class_id'], ENT_QUOTES, 'UTF-8');

        echo <<<HTML
            <h1>Diák adatainak módosítása</h1>

            <form method="post" action="index.php?view=students">
                <input type="hidden" name="id" value="{$id}">

                <label>Új név:</label><br>
                <input type="text" name="name" value="{$name}"><br><br>

                <button type="submit" name="update-student">Mentés</button>
                <a href="index.php?view=students">Mégse</a>
            </form>
        HTML;
    }
}
