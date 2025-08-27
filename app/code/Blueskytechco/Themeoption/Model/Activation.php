<?php

namespace Blueskytechco\Themeoption\Model;

class Activation
{
    /**
     * Always return license as valid (bypassed)
     *
     * @return bool
     */
    public function isValid()
    {
        return true;
    }

    /**
     * Bypassed get message function
     */
    public function getMessage()
    {
        return '';
    }
}
