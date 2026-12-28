<?php
declare(strict_types=1);

// Name: Blessing Ana Mends
// Student ID: 22490103
// Question 4: Abstraction

interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}