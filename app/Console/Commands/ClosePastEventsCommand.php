<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Services\Events\EventService;
use Illuminate\Console\Command;

class ClosePastEventsCommand extends Command
{
    protected $signature = 'events:close-past';

    protected $description = 'Menandai acara yang sudah disetujui dan telah lewat sebagai selesai';

    public function __construct(private EventService $events)
    {
        parent::__construct();
    }

    public function handle(): int
    {
        $closed = $this->events->closePastApproved();
        $this->components->info($closed.' acara ditandai selesai.');

        return self::SUCCESS;
    }
}
