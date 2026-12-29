// Name : Asare Boamah Clement
// Student ID: 22492360
// Question 4 - Abstraction

<?php

interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}
