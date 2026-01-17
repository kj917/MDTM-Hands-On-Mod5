<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>PHP Built-in Functions</title>
    <style>
    body {
        font-family: Arial, sans-serif;
        background: white;
        padding: 20px;
    }

    h2 {
        margin-top: 30px;
        color: grey;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        background: white;
    }

    th, td {
        border: 1px solid black;
        padding: 10px;
        text-align: left;
    }

    th {
        background: grey;
    }
</style>

</head>
<body>

<?php
$school = "HOLY ANGEL UNIVERSITY";
$name = "Cabrera Kurt John";
$sample = "   PHP IS FUN AND EZ BOI   ";
?>

<h2>Changing the Case of Characters</h2>
<table>
    <tr>
        <th>Function</th>
        <th>Output</th>
    </tr>
    <tr>
        <td>Lowercase</td>
        <td><?= strtolower($school); ?></td>
    </tr>
    <tr>
        <td>Uppercase</td>
        <td><?= strtoupper($school); ?></td>
    </tr>
    <tr>
        <td>Capitalize</td>
        <td><?= ucwords(strtolower($school)); ?></td>
    </tr>
</table>

<h2>Counting Characters and Words</h2>
<table>
    <tr>
        <th>Function</th>
        <th>Output</th>
    </tr>
    <tr>
        <td>Number of Characters</td>
        <td><?= strlen($name); ?></td>
    </tr>
    <tr>
        <td>Number of Words</td>
        <td><?= str_word_count($name); ?></td>
    </tr>
</table>

<h2>Removing and Replacing Characters</h2>
<table>
    <tr>
        <th>Function</th>
        <th>Output</th>
    </tr>
    <tr>
        <td>Remove whitespaces from left</td>
        <td><?= ltrim($sample); ?></td>
    </tr>
    <tr>
        <td>Remove whitespaces from right</td>
        <td><?= rtrim($sample); ?></td>
    </tr>
    <tr>
        <td>Remove whitespace from left and right</td>
        <td><?= trim($sample); ?></td>
    </tr>
    <tr>
        <td>String replace</td>
        <td><?= str_replace("PHP", "HTML", $sample); ?></td>
    </tr>
    <tr>
        <td>String replace</td>
        <td><?= str_replace("Functions", "Methods", $sample); ?></td>
    </tr>
    <tr>
        <td>String repeat</td>
        <td><?= str_repeat("HAU ", 3); ?></td>
    </tr>
</table>

<h2>Other Built-in Functions</h2>
<table>
    <tr>
        <th>Function</th>
        <th>Output</th>
    </tr>
    <tr>
        <td>Reverse string</td>
        <td><?= strrev($name); ?></td>
    </tr>
    <tr>
        <td>Substring</td>
        <td><?= substr($school, 0, 10); ?></td>
    </tr>
    <tr>
        <td>Find position</td>
        <td><?= strpos($school, "ANGEL"); ?></td>
    </tr>
    <tr>
        <td>String length</td>
        <td><?= strlen($school); ?></td>
    </tr>
    <tr>
        <td>Shuffle string</td>
        <td><?= str_shuffle("PROGRAMMING"); ?></td>
    </tr>
    <tr>
        <td>Convert to HTML entities</td>
        <td><?= htmlentities("<b>PHP</b>"); ?></td>
    </tr>
    <tr>
        <td>First character uppercase</td>
        <td><?= ucfirst("php"); ?></td>
    </tr>
    <tr>
        <td>Compare strings</td>
        <td><?= strcmp("PHP", "php"); ?></td>
    </tr>
    <tr>
        <td>Replace substring</td>
        <td><?= substr_replace($school, "COLLEGE", 5, 5); ?></td>
    </tr>
</table>

</body>
</html>