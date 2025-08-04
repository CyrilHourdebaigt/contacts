<?php
require_once 'Command.php';

$command = new Command();

while (true) {
    $line = readline("Entrez votre commande : ");

    if ($line === "list") {
        $command->list();
    } elseif (preg_match('/^detail \d+$/', $line)) {
        $command->detail($line);
    } elseif (preg_match('/^create\s+.+/', $line)) {
        $command->create($line);
    } elseif (preg_match('/^delete \d+$/', $line)) {
        $command->delete($line);
    } elseif (preg_match('/^modify\s+\d+,\s*.+/', $line)) {
        $command->modify($line);
    } elseif ($line === "help") {
        $command->help();
    } elseif ($line === "quit") {
        echo "Fermeture du programme.\n";
        break;
    } else {
        echo "Commande inconnue. Essayez 'list', 'detail [ID]', 'create', 'delete [ID]' ou 'quit'.\n";
    }
}