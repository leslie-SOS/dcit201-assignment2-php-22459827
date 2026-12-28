<?php
// Agyekum Leslie  Student ID: 22459827  Question 4

declare(strict_types=1);

interface Exportable
{
    public function export(array $rows): string;
    public function getFileExtension(): string;
}
