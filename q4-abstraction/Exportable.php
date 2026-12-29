<?php

// Name: Obey Kian Billma
// Student ID: 22465364
// Question: 4 

interface Exportable {
    public function export(array $rows): string;
    public function getFileExtension(): string;
}