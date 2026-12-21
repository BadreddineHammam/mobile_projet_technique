<?php

abstract class check
{
    protected function check(string $name) :void
    {
        if(mb_strlen($name) > 4)
        {
            throw new InvalidArgumentException("this name is over 4 character");
        }
    }
}
?>