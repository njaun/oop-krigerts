<?php

require_once __DIR__ . '/../student/Book.php';

test('Book class exists', function () {
    expect(class_exists('Book'))->toBeTrue();
});

test('Public fields get their values through constructor', function () {
    $book = new Book("Harry Potter", "J.K. Rowling", 1997);

    expect($book->title)->toBe("Harry Potter");
    expect($book->author)->toBe("J.K. Rowling");
});

test('Method printInfo() is created and prints formatted book details', function () {
    $book = new Book("Harry Potter", "J.K. Rowling", 1997);

    ob_start();
    $book->printInfo();
    $output = ob_get_clean();

    expect($output)->toBe("Harry Potter by J.K. Rowling (1997)");
});
