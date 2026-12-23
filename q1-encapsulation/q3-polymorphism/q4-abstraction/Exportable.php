<?php
declare(strict_types=1);

// Name: Opoku Evans
// Student ID: 22460082
// Question: 4
interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}