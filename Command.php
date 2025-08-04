<?php
require_once 'ContactManager.php';

class Command {
    private ContactManager $contactManager;

    public function __construct() {
        $this->contactManager = new ContactManager();
    }

    public function list(): void {
        $contacts = $this->contactManager->findAll();

        if (empty($contacts)) {
            echo "Aucun contact trouvé.\n";
        } else {
            echo "Liste des contacts :\n";
            foreach ($contacts as $contact) {
                echo $contact . "\n";
            }
        }
    }

    public function detail(string $input): void {
        if (preg_match('/^detail (\d+)$/', $input, $matches)) {
            $id = (int)$matches[1];
            $contact = $this->contactManager->findById($id);
    
            if ($contact) {
                echo "Détail du contact :\n" . $contact . "\n";
            } else {
                echo "Aucun contact trouvé avec l'ID $id.\n";
            }
        } else {
            echo "Format incorrect. Utilisez : detail [ID]\n";
        }
    }
    
    public function create(string $input): void {
        if (preg_match('/^create\s+([^,]+),\s*([^,]+),\s*(.+)$/', $input, $matches)) {
            $name = trim($matches[1]);
            $email = trim($matches[2]);
            $phone = trim($matches[3]);
    
            $this->contactManager->createContact($name, $email, $phone);
        } else {
            echo "Format incorrect. Utilisez : create Nom, email, numéro\n";
        }
    }

    public function delete(string $input): void {
        if (preg_match('/^delete (\d+)$/', $input, $matches)) {
            $id = (int)$matches[1];
            $this->contactManager->deleteById($id);
        } else {
            echo "Format incorrect. Utilisez : delete [ID]\n";
        }
    }

    public function help(): void {
        echo "Liste des commandes disponibles :\n";
        echo "  list                  → Affiche tous les contacts\n";
        echo "  detail [ID]           → Affiche les détails d’un contact par son ID\n";
        echo "  create nom, email, numéro → Crée un nouveau contact\n";
        echo "  delete [ID]           → Supprime un contact par son ID\n";
        echo "  modify [ID], nom, email, numéro → Modifie un contact par son ID\n";
        echo "  help                  → Affiche cette aide\n";
        echo "  quit                  → Quitte le programme\n";
    }

    public function modify(string $input): void {
        if (preg_match('/^modify\s+(\d+),\s*([^,]+),\s*([^,]+),\s*(.+)$/', $input, $matches)) {
            $id = (int)$matches[1];
            $name = trim($matches[2]);
            $email = trim($matches[3]);
            $phone = trim($matches[4]);
    
            $this->contactManager->updateContact($id, $name, $email, $phone);
        } else {
            echo "Format incorrect. Utilisez : modify ID, nom, email, numéro\n";
        }
    }    
}