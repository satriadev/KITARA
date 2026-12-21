<?php

declare(strict_types=1);

namespace App\Services\Events;

use App\Enums\EventStatus;
use App\Models\Event;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

final class EvidenceStorageService
{
    public function store(UploadedFile $file): string
    {
        $path = $file->store('', 'verification');

        if (! is_string($path)) {
            throw new \RuntimeException('Bukti pendukung gagal disimpan.');
        }

        return $path;
    }

    public function replace(Event $event, UploadedFile $file): string
    {
        $path = $this->store($file);
        $this->deletePath($event->evidence_path);

        return $path;
    }

    public function deletePath(?string $path): void
    {
        if (is_string($path) && $path !== '') {
            Storage::disk('verification')->delete($path);
        }
    }

    public function delete(Event $event): void
    {
        if (! $this->isFinalDecision($event->status)) {
            return;
        }

        $path = $event->evidence_path;

        if (is_string($path) && $path !== '') {
            $this->deletePath($path);
            $event->update(['evidence_path' => null]);
        }
    }

    private function isFinalDecision(EventStatus $status): bool
    {
        return $status === EventStatus::Approved || $status === EventStatus::Rejected;
    }
}
