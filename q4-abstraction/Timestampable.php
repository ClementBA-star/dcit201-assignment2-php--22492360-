// Name : Asare Boamah Clement
// Student ID: 22492360
// Question 4 - Abstraction

<?php

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on " . $date;
    }
}
