<?php

class AnnalynsInfiltration
{
    public function canFastAttack($is_knight_awake)
    {
        return $is_knight_awake ? false : true;
    }

    public function canSpy(
        $is_knight_awake,
        $is_archer_awake,
        $is_prisoner_awake
    ) {
        if ($is_knight_awake && $is_archer_awake && $is_prisoner_awake){
            return true;
        }

        if (!$is_knight_awake && !$is_archer_awake && $is_prisoner_awake){
            return true;
        }

        if (!$is_knight_awake && $is_archer_awake && !$is_prisoner_awake){
            return true;
        }

        if ($is_knight_awake && !$is_archer_awake && !$is_prisoner_awake){
            return true;
        }
        
        if (!$is_knight_awake && $is_archer_awake && $is_prisoner_awake){
            return true;
        }

        if ($is_knight_awake && !$is_archer_awake && !$is_prisoner_awake){
            return true;
        }

        if (!$is_knight_awake && !$is_archer_awake && $is_prisoner_awake){
            return true;
        }

        if (!$is_knight_awake && $is_archer_awake && !$is_prisoner_awake){
            return true;
        }

        if ($is_knight_awake && $is_archer_awake && !$is_prisoner_awake){
            return true;
        }

        if ($is_knight_awake && !$is_archer_awake && $is_prisoner_awake){
            return true;
        }
    }

    public function canSignal(
        $is_archer_awake,
        $is_prisoner_awake
    ) {
        if($is_prisoner_awake && !$is_archer_awake){
            return true;
        }
    }

    public function canLiberate(
        $is_knight_awake,
        $is_archer_awake,
        $is_prisoner_awake,
        $is_dog_present
    ) {
        $value = true;

        if($is_knight_awake || $is_archer_awake || !$is_prisoner_awake || $is_dog_present){
            $value = false;
        }
        if(!$is_archer_awake && $is_dog_present){
            $value = true;
        }

        return $value;
    }
}
