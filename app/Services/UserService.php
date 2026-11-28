<?php

namespace App\Services;

use App\Http\Controllers\staffPlanningController;
use App\Models\User;

class UserService
{
    public function runData()
    {
        $controller = new staffPlanningController();
        $controller->write_Master_data_to_sheet();
    }
}
