<?php
const MAX_LENGTH_NUMBER = 3;
function validateCheck($secretNumberUser) {
    if (!$secretNumberUser) return "Number is missing,";

    if (strlen($secretNumberUser) > MAX_LENGTH_NUMBER) {
        return "Number is to long (max. " . MAX_LENGTH_NUMBER . " numbers)!";
    }
}
