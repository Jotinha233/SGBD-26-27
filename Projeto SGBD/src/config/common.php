<?php

$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
    ? 'https'
    : 'http';

$host = $_SERVER['HTTP_HOST'];
$uri = $_SERVER['REQUEST_URI'];

$current_link = $protocol . '://' . $host . $uri;
$current_page = $_SERVER["REQUEST_URI"];


function get_enum_values($connection, $table, $column)
{
    $query = " SHOW COLUMNS FROM $table LIKE '$column' ";
    $result = mysqli_query($connection, $query);
    $row = mysqli_fetch_array($result, MYSQLI_NUM);
    #extract the values
    #the values are enclosed in single quotes
    #and separated by commas
    $regex = "/'(.*?)'/";
    preg_match_all($regex, $row[1], $enum_array);
    $enum_fields = $enum_array[1];
    return ($enum_fields);
}

return [
    "current_page" => $current_page,
    "current_link" => $current_link,
    "get_enum_values" => "get_enum_values"
];
