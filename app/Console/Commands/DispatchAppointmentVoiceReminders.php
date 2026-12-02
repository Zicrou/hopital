<?php

namespace App\Console\Commands;

use App\Jobs\SendAppointmentVoiceReminder;
use App\Models\Appointment;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Throwable;

#[Signature('app:dispatch-appointment-voice-reminders')]
#[Description('Queue consented voice reminders for appointments within the next 24 hours')]
class DispatchAppointmentVoiceReminders extends Command
{
    public function handle(): int
    {
        $dispatched = 0;

        Appointment::query()
            ->where('status', 'scheduled')
            ->where('voice_reminder_consent', true)
            ->where('reminder_status', 'pending')
            ->where('scheduled_at', '>', now())
            ->where('scheduled_at', '<=', now()->addDay())
            ->orderBy('id')
            ->chunkById(100, function ($appointments) use (&$dispatched): void {
                foreach ($appointments as $appointment) {
                    $claimed = Appointment::query()
                        ->whereKey($appointment->id)
                        ->where('status', 'scheduled')
                        ->where('voice_reminder_consent', true)
                        ->where('reminder_status', 'pending')
                        ->update(['reminder_status' => 'queued']);

                    if (! $claimed) {
                        continue;
                    }

                    try {
                        dispatch(new SendAppointmentVoiceReminder($appointment->id));
                        $dispatched++;
                    } catch (Throwable $exception) {
                        Appointment::query()
                            ->whereKey($appointment->id)
                            ->where('reminder_status', 'queued')
                            ->update(['reminder_status' => 'pending']);

                        throw $exception;
                    }
                }
            });

        $this->info("{$dispatched} rappel(s) vocal(aux) mis en file.");

        return self::SUCCESS;
    }
}
