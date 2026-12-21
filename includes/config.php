<?php

declare(strict_types=1);

const FACULTY_NAME = 'Dr. Asha Rao';
const FACULTY_DESIGNATION = 'Associate Professor';
const FACULTY_DEPARTMENT = 'Department of Computer Science & Engineering';
const FACULTY_INSTITUTION = 'Demo University of Technology';

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

