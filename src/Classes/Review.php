<?php

namespace App\Classes;

use InvalidArgumentException;


class Review
{
    private string $author;
    private string $comment;
    private int $rating;
    private string $date;

    public function __construct(string $author, string $comment, int $rating)
    {
        $this->author = $author;
        $this->comment = $comment;
        $this->rating = $rating;
        $this->date = date('y-m-d'); // Automatically sets to current date/time
        $this->setRating($rating);
    }

    public function setRating(int $rating): void
    {
        if ($rating < 1 || $rating > 5) {
            throw new InvalidArgumentException("Rating must be between 1 and 5.");
        }

        $this->rating = $rating;
    }
    public function getAuthor(): string
    {
        return $this->author;
    }
    public function getComment(): string
    {
        return $this->comment;
    }
    public function getRating(): int
    {
        return $this->rating;
    }
    public function getDate(): string
    {
        return $this->date;
    }
}
