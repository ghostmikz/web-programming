<?php

namespace App\Data;

/**
 * Part 1: students kept in a plain PHP array (no database).
 * Names and details below are sample data, replace with real ones if needed.
 */
class Students
{
    public static function all(): array
    {
        return [
            [
                'code' => 'B160910006',
                'last_name' => 'Бат',
                'first_name' => 'Анхаа',
                'age' => 20,
                'gender' => 'Эрэгтэй',
                'phone' => '99112233',
                'address' => 'Улаанбаатар',
            ],
            [
                'code' => 'B160910023',
                'last_name' => 'Доржийн',
                'first_name' => 'Сарангэрэл',
                'age' => 21,
                'gender' => 'Эмэгтэй',
                'phone' => '88112233',
                'address' => 'Дархан',
            ],
            [
                'code' => 'B160910033',
                'last_name' => 'Мөнх',
                'first_name' => 'Болд',
                'age' => 20,
                'gender' => 'Эрэгтэй',
                'phone' => '95112233',
                'address' => 'Эрдэнэт',
            ],
            [
                'code' => 'B160930001',
                'last_name' => 'Ганболд',
                'first_name' => 'John',
                'age' => 20,
                'gender' => 'Эрэгтэй',
                'phone' => '96112233',
                'address' => 'Улаанбаатар',
            ],
        ];
    }

    public static function find(string $code): ?array
    {
        foreach (self::all() as $student) {
            if (strcasecmp($student['code'], $code) === 0) {
                return $student;
            }
        }

        return null;
    }
}
