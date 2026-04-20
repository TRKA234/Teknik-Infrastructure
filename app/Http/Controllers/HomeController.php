<?php

namespace App\Http\Controllers;

use App\Enums\RepairStatus;
use App\Models\BreakdownLog;
use App\Models\Entity;

class HomeController extends Controller
{
    public function index()
    {
        $entities = Entity::with('infrastructures')->get();

        $breakdowns = BreakdownLog::with('infrastructure.entity')
            ->where('repair_status', '!=', RepairStatus::Resolved->value)
            ->latest()
            ->get();

        $activeBreakdowns = $breakdowns->keyBy('infrastructure_id');

        return view('welcome', compact('entities', 'breakdowns', 'activeBreakdowns'));
    }
}
