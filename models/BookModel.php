<?php
class BookModel {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    /**
     * Получить все книги
     * @return array
     */
    public function getAllBooks() {
        try {
            $query = "SELECT id, title, author, year, genre FROM books ORDER BY id DESC";
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch(PDOException $e) {
            error_log("Ошибка получения книг: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Получить книгу по ID
     * @param int $id
     * @return array|false
     */
    public function getBookById($id) {
        try {
            $query = "SELECT id, title, author, year, genre FROM books WHERE id = :id LIMIT 1";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                return $stmt->fetch(PDO::FETCH_ASSOC);
            }
            return false;
        } catch(PDOException $e) {
            error_log("Ошибка получения книги: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Создать новую книгу
     * @param array $data
     * @return int|false ID созданной книги или false при ошибке
     */
    public function createBook($data) {
        try {
            $query = "INSERT INTO books (title, author, year, genre) VALUES (:title, :author, :year, :genre)";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':title', $data['title']);
            $stmt->bindParam(':author', $data['author']);
            $stmt->bindParam(':year', $data['year'], PDO::PARAM_INT);
            $stmt->bindParam(':genre', $data['genre']);

            if ($stmt->execute()) {
                return $this->conn->lastInsertId();
            }
            return false;
        } catch(PDOException $e) {
            error_log("Ошибка создания книги: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Обновить книгу
     * @param int $id
     * @param array $data
     * @return bool
     */
    public function updateBook($id, $data) {
        try {
            $query = "UPDATE books SET title = :title, author = :author, year = :year, genre = :genre WHERE id = :id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->bindParam(':title', $data['title']);
            $stmt->bindParam(':author', $data['author']);
            $stmt->bindParam(':year', $data['year'], PDO::PARAM_INT);
            $stmt->bindParam(':genre', $data['genre']);

            return $stmt->execute();
        } catch(PDOException $e) {
            error_log("Ошибка обновления книги: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Удалить книгу
     * @param int $id
     * @return bool
     */
    public function deleteBook($id) {
        try {
            $query = "DELETE FROM books WHERE id = :id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            return $stmt->execute();
        } catch(PDOException $e) {
            error_log("Ошибка удаления книги: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Валидация данных книги
     * @param array $data
     * @return array Массив ошибок (пустой, если валидация прошла)
     */
    public function validateBookData($data) {
        $errors = [];

        if (empty($data['title']) || strlen(trim($data['title'])) == 0) {
            $errors[] = "Поле 'title' обязательно для заполнения";
        }

        if (empty($data['author']) || strlen(trim($data['author'])) == 0) {
            $errors[] = "Поле 'author' обязательно для заполнения";
        }

        if (!isset($data['year']) || !is_numeric($data['year'])) {
            $errors[] = "Поле 'year' должно быть числом";
        } else {
            $year = (int)$data['year'];
            if ($year < 0 || $year > date('Y') + 1) {
                $errors[] = "Поле 'year' должно быть корректным годом";
            }
        }

        if (empty($data['genre']) || strlen(trim($data['genre'])) == 0) {
            $errors[] = "Поле 'genre' обязательно для заполнения";
        }

        return $errors;
    }
}
?>

