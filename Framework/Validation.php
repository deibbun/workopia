<?php

namespace Framework;

class Validation
{
    /**
     * Validates the given data against the specified rules.
     * 
     * @param string $value
     * @param int $min
     * @param int $max
     * @return bool
     */
    public static function string($value, $min = 1, $max = INF)
    {
        if(is_string($value)){

            $value = trim($value);
            $length = strlen($value);
            return $length >= $min && $length <= $max;

        }

        return false;
    }

    /**
     * Validate email address format.
     * 
     * @param string $value
     * @return mixed
     */
    public static function email($value){

        $value = trim($value);
        return filter_var($value, FILTER_VALIDATE_EMAIL);

    }

    /**
     * Validate matched values
     * 
     * @param string $value1
     * @param string $value2
     * @return bool
     */
    public static function match($value1, $value2){

        $value1 = trim($value1);
        $value2 = trim($value2);
        return $value1 === $value2;
    }

    /**
     * Validate password
     * 
     * @param string $password
     * @param string $password_confirmation
     * @param int $min
     * @param int $max
     * @return bool
     */
    public static function password($password, $password_confirmation, $min = 8, $max = 25){

        if(Validation::string($password, $min, $max)){

            return Validation::match($password, $password_confirmation);

        }

        return false;

    }
}
