<?php

namespace App;

enum RoleEnum: string
{
    case ADMIN = 'admin';
    case EMPLOYEE = 'employee';
    case VENDOR = 'vendor';
    case AGENT = 'agent';
    case USER = 'user';
}
