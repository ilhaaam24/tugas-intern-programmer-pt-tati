<?php

function helloworld(int $n): string
{
    $result = [];

    for ($i = 1; $i <= $n; $i++) {

        if ($i % 20 === 0) {
            $result[] = 'helloworld';
        } elseif ($i % 4 === 0) {
            $result[] = 'hello';
        } elseif ($i % 5 === 0) {
            $result[] = 'world';
        } else {
            $result[] = $i;
        }
    }

    return implode(' ', $result);
}
echo helloworld(10);