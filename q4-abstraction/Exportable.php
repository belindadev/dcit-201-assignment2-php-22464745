<?php
declare(strict_types=1);

// Name: Belinda Avorgbedor
// Student ID: 22464745
// Question: 4 (Abstraction)

interface Exportable
{
    public function export(array $rows): string;
    public function getFileExtension(): string;
}
