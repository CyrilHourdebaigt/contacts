<?php
require_once 'ContactManager.php';

$contactManager = new ContactManager();
$contacts = $contactManager->findAll();

echo "Liste des contacts sous forme d'objets :\n";
foreach ($contacts as $contact) {
    echo $contact . "\n";
}

var_dump($contacts);