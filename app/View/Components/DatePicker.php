<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Carbon\Carbon;

class DatePicker extends Component
{
    public ?string $name;
    public ?string $id;
    public ?string $value;
    public string $label;

    /**
     * @param string      $name  Name for the hidden form input (what gets submitted).
     * @param string|null $id    Optional custom id, falls back to $name.
     * @param string|null $value Initial value, any string Carbon can parse (e.g. "2023-09-05").
     * @param string      $label Label shown above the trigger (e.g. "Tanggal Mulai").
     */
    public function __construct(
        string $name,
        ?string $id = null,
        ?string $value = null,
        string $label = 'Tanggal'
    ) {
        $this->name = $name;
        $this->id = $id ?? $name;
        $this->label = $label;

        // Normalize to Y-m-d so the JS side can parse it reliably.
        $this->value = $value ? Carbon::parse($value)->format('Y-m-d') : null;
    }

    public function render()
    {
        return view('components.date-picker');
    }
}
