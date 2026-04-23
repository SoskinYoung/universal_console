<?php
header('Content-Type: application/json');

if (isset($_GET['race'])) {
    $race = $_GET['race'];
    $data = json_decode(file_get_contents('data.json'), true);

    if (isset($data[$race])) {
        echo json_encode($data[$race]);
    } else {
        echo json_encode(['error' => 'Rasa nenalezena']);
    }
}
?>