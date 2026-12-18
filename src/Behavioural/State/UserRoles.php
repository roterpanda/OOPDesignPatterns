<?php

declare(strict_types=1);

namespace roterpanda\Designpatterns\Behavioural\State;

enum UserRoles
{
    case Reader;
    case Editor;
    case Admin;
}