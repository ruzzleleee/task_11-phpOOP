<?php
class Book {
    public $title;
    public $author;
    public $year;
    public $isAvailable;

    public function __construct($title, $author, $year, $isAvailable) {
        $this->title = $title;
        $this->author = $author;
        $this->year = $year;
        $this->isAvailable = $isAvailable;
    }

    public function borrowBook() {
        if ($this->isAvailable) {
            $this->isAvailable = false;
            echo "'{$this->title}' has been borrowed.<br>";
        } else {
            echo "Sorry, '{$this->title}' is currently unavailable.<br>";
        }
    }

    public function returnBook() {
        if (!$this->isAvailable) {
            $this->isAvailable = true;
            echo "'{$this->title}' has been returned.<br>";
        } else {
            echo "'{$this->title}' was not borrowed.<br>";
        }
    }

    public function displayInfo() {
        echo "Title: {$this->title}<br>";
        echo "Author: {$this->author}<br>";
        echo "Year: {$this->year}<br>";
        echo "Availability: " . ($this->isAvailable ? "Yes" : "No") . "<br>";
    }
}

echo "<h1>Book Information</h1><br>";

echo "<h2>Book 1</h2>";

$book1 = new Book("The Great Gatsby", "F. Scott Fitzgerald", 1925, true);
echo $book1->displayInfo() . "<br>";
echo $book1->borrowBook() . "<br>";
echo $book1->displayInfo() . "<br>";
echo $book1->returnBook() . "<br>";
echo $book1->displayInfo() . "<br>";

echo "<h2>Book 2</h2>";

$book2 = new Book("To Kill a Mockingbird", "Harper Lee", 1960, true);
echo $book2->displayInfo() . "<br>";
echo $book2->borrowBook() . "<br>";
echo $book2->displayInfo() . "<br>";
echo $book2->returnBook() . "<br>";
echo $book2->displayInfo() . "<br>";

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book</title>
</head>
<body>
    
</body>
</html>