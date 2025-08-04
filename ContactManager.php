<?php
require_once 'DBConnect.php';
require_once 'Contact.php';

class ContactManager {
    private $pdo;

    public function __construct() {
        $db = new DBConnect();
        $this->pdo = $db->getPDO();
    }

    public function findAll(): array {
        $stmt = $this->pdo->query("SELECT * FROM contact");
        $contactsData = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $contacts = [];
        foreach ($contactsData as $data) {
            $contacts[] = new Contact(
                $data['id'],
                $data['name'],
                $data['email'],
                $data['phone_number']
            );
        }

        return $contacts;
    }

    public function findById(int $id): ?Contact {
        $stmt = $this->pdo->prepare("SELECT * FROM contact WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);
    
        if ($data) {
            return new Contact($data['id'], $data['name'], $data['email'], $data['phone_number']);
        }
        return null;
    }

    public function createContact(string $name, string $email, string $phoneNumber): void {
        $stmt = $this->pdo->prepare("INSERT INTO contact (name, email, phone_number) VALUES (:name, :email, :phone)");
        $stmt->execute([
            'name' => $name,
            'email' => $email,
            'phone' => $phoneNumber
        ]);
    
        echo "Contact ajouté avec succès.\n";
    }
    
    public function deleteById(int $id): void {
        $stmt = $this->pdo->prepare("DELETE FROM contact WHERE id = :id");
        $stmt->execute(['id' => $id]);
    
        if ($stmt->rowCount() > 0) {
            echo "Contact ID $id supprimé avec succès.\n";
        } else {
            echo "Aucun contact trouvé avec l'ID $id.\n";
        }
    }

    public function updateContact(int $id, string $name, string $email, string $phone): void {
        $stmt = $this->pdo->prepare("
            UPDATE contact 
            SET name = :name, email = :email, phone_number = :phone 
            WHERE id = :id
        ");
    
        $stmt->execute([
            'name' => $name,
            'email' => $email,
            'phone' => $phone,
            'id' => $id
        ]);
    
        if ($stmt->rowCount() > 0) {
            echo "Contact ID $id mis à jour avec succès.\n";
        } else {
            echo "Aucun contact trouvé avec l'ID $id ou aucune modification détectée.\n";
        }
    }    
}